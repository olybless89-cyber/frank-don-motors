<?php
declare(strict_types=1);
/** @var string $path @var string $method */

$sub = substr($path, strlen('/admin')) ?: '/';

if ($sub === '/login') {
    if ($method === 'POST') {
        check_csrf();
        $_SESSION['tries'] = ($_SESSION['tries'] ?? 0) + 1;
        if ($_SESSION['tries'] > 8) { sleep(2); }
        $a = db_one('SELECT * FROM admins WHERE email = ?', [strtolower(post('email'))]);
        if ($a && password_verify(post('password'), $a['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int)$a['id']; $_SESSION['admin_email'] = $a['email']; $_SESSION['tries'] = 0;
            redirect('/admin');
        }
        flash('Invalid email or password.', 'err');
        redirect('/admin/login');
    }
    view('admin/login', [], false);
    return;
}
if ($sub === '/logout') { session_destroy(); redirect('/admin/login'); }

require_admin();
if ($method === 'POST') check_csrf();

switch (true) {
    case $sub === '/':
        $stats = [
            'cars' => (int)db_val("SELECT COUNT(*) FROM cars WHERE status <> 'hidden'"),
            'available' => (int)db_val("SELECT COUNT(*) FROM cars WHERE status = 'available'"),
            'sold' => (int)db_val("SELECT COUNT(*) FROM cars WHERE status = 'sold'"),
            'new' => (int)db_val("SELECT COUNT(*) FROM enquiries WHERE status = 'new'"),
            'value' => (int)db_val("SELECT COALESCE(SUM(price),0) FROM cars WHERE status = 'available'"),
        ];
        $recent = db_all('SELECT e.*, c.title AS car_title FROM enquiries e LEFT JOIN cars c ON c.id = e.car_id ORDER BY e.id DESC LIMIT 6');
        $popular = db_all("SELECT id, title, views, price FROM cars WHERE status <> 'hidden' ORDER BY views DESC LIMIT 5");
        view('admin/dashboard', compact('stats', 'recent', 'popular'));
        break;

    case $sub === '/cars':
        $cars = attach_cover(db_all('SELECT * FROM cars ORDER BY id DESC'));
        view('admin/cars', compact('cars'));
        break;

    case $sub === '/cars/new' || (bool)preg_match('#^/cars/(\d+)/edit$#', $sub, $m):
        $id = isset($m[1]) ? (int)$m[1] : 0;
        $car = $id ? db_one('SELECT * FROM cars WHERE id = ?', [$id]) : null;
        if ($id && !$car) redirect('/admin/cars');
        if ($method === 'POST') {
            $data = [
                'title' => post('title'), 'brand' => post('brand'), 'year' => (int)post('year') ?: null, 'price' => (int)preg_replace('/\D/', '', post('price')),
                'condition' => post('condition'), 'category' => post('category'), 'fuel' => post('fuel'), 'transmission' => post('transmission'),
                'mileage' => post('mileage'), 'engine' => post('engine'), 'color' => post('color'), 'location' => post('location'),
                'description' => post('description'), 'badge' => post('badge'), 'featured' => post('featured') ? 1 : 0, 'status' => post('status', 'available'),
            ];
            if ($data['title'] === '' || $data['brand'] === '') { flash('Title and brand are required.', 'err'); redirect($_SERVER['REQUEST_URI']); }
            $slug = slugify($data['title']);
            $base = $slug; $n = 2;
            while (db_val('SELECT id FROM cars WHERE slug = ? AND id <> ?', [$slug, $id])) $slug = $base . '-' . $n++;
            $data['slug'] = $slug;
            if ($id) db_update('cars', $data, $id); else $id = db_insert('cars', $data);

            // uploads (stored in the database so they survive redeploys)
            $files = $_FILES['images'] ?? null; $added = 0; $errors = 0;
            if ($files && is_array($files['tmp_name'])) {
                $sort = (int)db_val('SELECT COALESCE(MAX(sort), -1) FROM car_images WHERE car_id = ?', [$id]);
                foreach ($files['tmp_name'] as $i => $tmp) {
                    if (($files['error'][$i] ?? 4) === 4) continue;
                    if ($files['error'][$i] !== 0 || !is_uploaded_file($tmp)) { $errors++; continue; }
                    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
                    if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true) || filesize($tmp) > 8 * 1024 * 1024) { $errors++; continue; }
                    if (s3_configured()) {
                        try { [$url] = gallery_store_image($tmp, $mime, 1800); db_insert('car_images', ['car_id' => $id, 'src' => $url, 'sort' => ++$sort]); }
                        catch (Throwable $e) { $errors++; continue; }
                    } else {
                        [$bin, $mime] = shrink_image($tmp, $mime);
                        $mid = media_store($mime, $bin);
                        db_insert('car_images', ['car_id' => $id, 'media_id' => $mid, 'sort' => ++$sort]);
                    }
                    $added++;
                }
            }
            foreach (array_filter(array_map('trim', explode("\n", post('image_urls')))) as $u) {
                if (filter_var($u, FILTER_VALIDATE_URL)) db_insert('car_images', ['car_id' => $id, 'src' => $u, 'sort' => 999]);
            }
            flash('Car saved' . ($added ? " with $added new photo(s)" : '') . ($errors ? ". $errors file(s) skipped (JPG/PNG/WebP up to 8MB only)." : '.'));
            redirect("/admin/cars/$id/edit");
        }
        $images = $id ? car_images($id) : [];
        view('admin/car_form', compact('car', 'images'));
        break;

    case (bool)preg_match('#^/cars/(\d+)/delete$#', $sub, $m) && $method === 'POST':
        $mids = array_filter(array_column(db_all('SELECT media_id FROM car_images WHERE car_id = ?', [(int)$m[1]]), 'media_id'));
        db_exec('DELETE FROM car_images WHERE car_id = ?', [(int)$m[1]]);
        db_exec('DELETE FROM cars WHERE id = ?', [(int)$m[1]]);
        foreach ($mids as $mid) db_exec('DELETE FROM media WHERE id = ?', [$mid]);
        flash('Car deleted.');
        redirect('/admin/cars');

    case (bool)preg_match('#^/images/(\d+)/(delete|cover)$#', $sub, $m) && $method === 'POST':
        $img = db_one('SELECT * FROM car_images WHERE id = ?', [(int)$m[1]]);
        if ($img) {
            if ($m[2] === 'delete') {
                db_exec('DELETE FROM car_images WHERE id = ?', [$img['id']]);
                if ($img['media_id']) db_exec('DELETE FROM media WHERE id = ?', [$img['media_id']]);
            } else {
                db_exec('UPDATE car_images SET sort = sort + 1 WHERE car_id = ?', [$img['car_id']]);
                db_exec('UPDATE car_images SET sort = 0 WHERE id = ?', [$img['id']]);
            }
        }
        redirect('/admin/cars/' . ($img['car_id'] ?? 0) . '/edit#photos');

    case $sub === '/enquiries':
        $type = $_GET['type'] ?? '';
        $rows = $type ? db_all('SELECT e.*, c.title AS car_title, c.slug FROM enquiries e LEFT JOIN cars c ON c.id = e.car_id WHERE e.type = ? ORDER BY e.id DESC', [$type])
                      : db_all('SELECT e.*, c.title AS car_title, c.slug FROM enquiries e LEFT JOIN cars c ON c.id = e.car_id ORDER BY e.id DESC');
        view('admin/enquiries', compact('rows', 'type'));
        break;

    case (bool)preg_match('#^/enquiries/(\d+)/(status|delete)$#', $sub, $m) && $method === 'POST':
        if ($m[2] === 'delete') db_exec('DELETE FROM enquiries WHERE id = ?', [(int)$m[1]]);
        else db_exec('UPDATE enquiries SET status = ? WHERE id = ?', [in_array(post('status'), ['new', 'contacted', 'closed'], true) ? post('status') : 'new', (int)$m[1]]);
        redirect('/admin/enquiries' . (post('type') ? '?type=' . urlencode(post('type')) : ''));

    case $sub === '/gallery':
        $items = gallery_items(null, 500);
        $cars = db_all("SELECT id, title FROM cars WHERE status <> 'hidden' ORDER BY title");
        $used = (int)db_val('SELECT COALESCE(SUM(size_bytes),0) FROM gallery');
        view('admin/gallery', compact('items', 'cars', 'used'));
        break;

    case $sub === '/gallery/upload' && $method === 'POST':
        header('Content-Type: application/json');
        @set_time_limit(900);
        $meta = ['title' => post('title'), 'caption' => post('caption'), 'car_id' => post('car_id'), 'featured' => post('featured')];
        try {
            if (empty($_FILES['file'])) throw new RuntimeException('No file received. It may be larger than the 200 MB limit.');
            $id = gallery_add_upload($_FILES['file'], $meta);
            echo json_encode(['ok' => true, 'id' => $id]);
        } catch (Throwable $e) {
            http_response_code(422); echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
        }
        exit;

    case $sub === '/gallery/link' && $method === 'POST':
        $info = gallery_parse_link(post('link'));
        if (!$info) { flash('That link isn\'t a YouTube, TikTok, Instagram or Facebook video link.', 'err'); redirect('/admin/gallery'); }
        db_insert('gallery', ['kind' => 'embed', 'url' => post('link'), 'embed_url' => $info['embed'], 'provider' => $info['provider'],
            'poster_url' => $info['poster'], 'title' => mb_substr(post('title'), 0, 160), 'caption' => mb_substr(post('caption'), 0, 600),
            'car_id' => (int)post('car_id') ?: null, 'featured' => post('featured') ? 1 : 0, 'sort' => time()]);
        flash(ucfirst($info['provider']) . ' video added to the gallery.');
        redirect('/admin/gallery');

    case (bool)preg_match('#^/gallery/(\d+)/(update|delete|top)$#', $sub, $m) && $method === 'POST':
        $gid = (int)$m[1];
        if ($m[2] === 'delete') { gallery_delete($gid); flash('Removed from the gallery.'); }
        elseif ($m[2] === 'top') { db_exec('UPDATE gallery SET sort = ? WHERE id = ?', [time(), $gid]); flash('Moved to the top.'); }
        else {
            db_update('gallery', ['title' => mb_substr(post('title'), 0, 160), 'caption' => mb_substr(post('caption'), 0, 600),
                'car_id' => (int)post('car_id') ?: null, 'featured' => post('featured') ? 1 : 0], $gid);
            flash('Gallery item saved.');
        }
        redirect('/admin/gallery#g' . $gid);

    case $sub === '/storage-check':
        [$ok, $msg] = s3_selftest();
        flash(($ok ? 'Storage check passed. ' : 'Storage check failed. ') . $msg, $ok ? 'ok' : 'err');
        redirect('/admin/gallery');

    case $sub === '/marketing':
        view('admin/marketing');
        break;

    case $sub === '/settings':
        $keys = ['phone', 'phone2', 'whatsapp', 'email', 'email2', 'address', 'showroom', 'hours_weekday', 'hours_saturday', 'hours_sunday', 'instagram', 'facebook', 'twitter', 'tiktok'];
        if ($method === 'POST') {
            foreach ($keys as $k) {
                db_exec('DELETE FROM settings WHERE skey = ?', [$k]);
                db_exec('INSERT INTO settings (skey, svalue) VALUES (?, ?)', [$k, post($k)]);
            }
            if (post('new_password') !== '') {
                if (strlen(post('new_password')) < 8) { flash('Password must be at least 8 characters.', 'err'); redirect('/admin/settings'); }
                db_exec('UPDATE admins SET password_hash = ? WHERE id = ?', [password_hash(post('new_password'), PASSWORD_DEFAULT), $_SESSION['admin_id']]);
            }
            flash('Settings saved.');
            redirect('/admin/settings');
        }
        view('admin/settings', compact('keys'));
        break;

    default:
        http_response_code(404); echo 'Not found';
}

/** Resize large uploads to max 1600px wide to keep the database lean. */
function shrink_image(string $tmp, string $mime): array {
    $bin = file_get_contents($tmp);
    if (!function_exists('imagecreatefromstring')) return [$bin, $mime];
    $im = @imagecreatefromstring($bin);
    if (!$im) return [$bin, $mime];
    $w = imagesx($im); $h = imagesy($im);
    if ($w <= 1600 && strlen($bin) < 600 * 1024) { imagedestroy($im); return [$bin, $mime]; }
    $nw = min($w, 1600); $nh = (int)round($h * $nw / $w);
    $out = imagecreatetruecolor($nw, $nh);
    imagecopyresampled($out, $im, 0, 0, 0, 0, $nw, $nh, $w, $h);
    ob_start();
    if (function_exists('imagewebp')) { imagewebp($out, null, 82); $mime = 'image/webp'; } else { imagejpeg($out, null, 82); $mime = 'image/jpeg'; }
    $bin = ob_get_clean();
    imagedestroy($im); imagedestroy($out);
    return [$bin, $mime];
}
