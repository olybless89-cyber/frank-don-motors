<?php
declare(strict_types=1);
require dirname(__DIR__) . '/app/bootstrap.php';

set_exception_handler(function (Throwable $e) {
    error_log('FDGLM error: ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    if (!headers_sent()) { http_response_code(500); header('Content-Type: text/html; charset=utf-8'); }
    echo '<!doctype html><meta name="viewport" content="width=device-width,initial-scale=1"><title>We will be right back</title>'
       . '<body style="margin:0;min-height:100vh;display:grid;place-items:center;background:#000;color:#ddd;font-family:system-ui;text-align:center;padding:2rem">'
       . '<div><h1 style="color:#F2B53A">We will be right back</h1><p>The site is having a brief problem. Please try again in a minute, or chat with us on WhatsApp.</p>'
       . (getenv('APP_DEBUG') ? '<pre style="text-align:left;white-space:pre-wrap;color:#f88">' . htmlspecialchars($e->getMessage()) . '</pre>' : '') . '</div></body>';
});

$path = rtrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/') ?: '/';
$method = $_SERVER['REQUEST_METHOD'];

// Built-in server: serve static files directly
if (PHP_SAPI === 'cli-server' && $path !== '/' && is_file(__DIR__ . $path)) return false;

require_once ROOT . '/app/install.php';
if (install_needed()) {
    if ($path === '/install') install_run();
    if (!str_starts_with($path, '/assets/')) redirect('/install');
}

if (str_starts_with($path, '/admin')) { require ROOT . '/app/admin.php'; exit; }

switch (true) {
    case $path === '/':
        $featured = attach_cover(db_all("SELECT * FROM cars WHERE status <> 'hidden' ORDER BY CASE WHEN status = 'sold' THEN 1 ELSE 0 END, featured DESC, id DESC LIMIT 8"));
        $stockCount = (int)db_val("SELECT COUNT(*) FROM cars WHERE status = 'available'");
        $counts = []; $cats = [];
        foreach (db_all("SELECT category, COUNT(*) AS n, MIN(price) AS from_price FROM cars WHERE status = 'available' GROUP BY category") as $r) {
            $counts[$r['category']] = (int)$r['n'];
            $cats[$r['category']] = ['n' => (int)$r['n'], 'from' => (int)$r['from_price'], 'img' => null];
        }
        // hero photo per body type: the most valuable available car in that category
        foreach (array_keys($cats) as $c) {
            $top = db_one("SELECT id FROM cars WHERE status = 'available' AND category = ? ORDER BY featured DESC, price DESC LIMIT 1", [$c]);
            if ($top && ($imgs = car_images((int)$top['id']))) $cats[$c]['img'] = img_src($imgs[0]);
            $cats[$c]['cars'] = db_all("SELECT title, slug, price, year FROM cars WHERE status = 'available' AND category = ? ORDER BY featured DESC, price DESC LIMIT 3", [$c]);
        }
        $testimonials = db_all('SELECT * FROM testimonials ORDER BY sort, id');
        $galleryHome = gallery_items(null, 8);
        view('home', compact('featured', 'counts', 'cats', 'testimonials', 'stockCount', 'galleryHome') + ['brands' => brands()]);
        break;

    case $path === '/cars':
        $f = array_intersect_key($_GET, array_flip(['q', 'category', 'brand', 'condition', 'min', 'max', 'sort', 'year_from']));
        $f = array_map(fn($v) => is_string($v) ? trim($v) : '', $f);
        $page = max(1, (int)($_GET['page'] ?? 1)); $per = 12; $total = 0;
        $cars = search_cars($f, $per, ($page - 1) * $per, $total);
        view('cars', compact('cars', 'f', 'page', 'per', 'total') + ['brands' => brands()]);
        break;

    case (bool)preg_match('#^/cars/([a-z0-9-]+)$#', $path, $m):
        $car = db_one("SELECT * FROM cars WHERE (slug = ? OR id = ?) AND status <> 'hidden'", [$m[1], ctype_digit($m[1]) ? (int)$m[1] : 0]);
        if (!$car) { http_response_code(404); view('404'); break; }
        db_exec('UPDATE cars SET views = views + 1 WHERE id = ?', [$car['id']]);
        $images = car_images((int)$car['id']);
        $similar = attach_cover(db_all("SELECT * FROM cars WHERE id <> ? AND status <> 'hidden' AND (category = ? OR brand = ?) ORDER BY featured DESC, id DESC LIMIT 4",
            [$car['id'], $car['category'], $car['brand']]));
        $carMedia = gallery_items(null, 24, (int)$car['id']);
        view('car', compact('car', 'images', 'similar', 'carMedia'));
        break;

    case $path === '/enquire' && $method === 'POST':
        check_csrf();
        if (post('website') !== '') redirect('/'); // honeypot
        $type = in_array(post('type'), ['car', 'inspection', 'contact', 'sell'], true) ? post('type') : 'contact';
        $name = post('name'); $phone = post('phone'); $back = post('back', '/');
        if ($name === '' || $phone === '') { flash('Please enter your name and phone number.', 'err'); redirect($back); }
        $msg = post('message');
        if ($type === 'sell') {
            $msg = "Vehicle: " . post('vehicle') . "\nYear: " . post('year') . "\nMileage: " . post('mileage') . "\nAsking price: " . post('asking') . "\nInterested in swap: " . (post('swap') ? 'Yes' : 'No') . "\n\n" . $msg;
        }
        db_insert('enquiries', [
            'type' => $type, 'car_id' => (int)post('car_id') ?: null, 'name' => mb_substr($name, 0, 160), 'email' => mb_substr(post('email'), 0, 190),
            'phone' => mb_substr($phone, 0, 60), 'subject' => mb_substr(post('subject', ucfirst($type) . ' enquiry'), 0, 200), 'message' => mb_substr($msg, 0, 5000),
            'preferred_date' => mb_substr(trim(post('date') . ' ' . post('time')), 0, 40),
        ]);
        // Send the visitor straight to WhatsApp with everything they typed, ready to send.
        $car = (int)post('car_id') ? db_one('SELECT title, slug, price FROM cars WHERE id = ?', [(int)post('car_id')]) : null;
        $lines = match ($type) {
            'inspection' => ['Hello FDGLM, I would like to book an inspection.'],
            'sell' => ['Hello FDGLM, I would like to sell or swap my car.'],
            default => ['Hello FDGLM, ' . (post('subject') !== '' ? 'regarding: ' . post('subject') . '.' : 'I have an enquiry.')],
        };
        if ($car) $lines[] = 'Car: ' . $car['title'] . ' (' . naira($car['price']) . ')';
        $lines[] = 'Name: ' . $name;
        $lines[] = 'Phone: ' . $phone;
        if (post('email') !== '') $lines[] = 'Email: ' . post('email');
        if ($type === 'inspection') {
            $d = post('date'); $ts = $d !== '' ? strtotime($d) : false;
            $lines[] = 'Preferred time: ' . trim(($ts ? date('l, j F Y', $ts) : 'Any day') . ', ' . post('time', 'Morning'), ', ');
        }
        if ($msg !== '') $lines[] = $type === 'inspection' ? (post('car_id') ? 'Questions: ' : 'Cars to see: ') . $msg : "\n" . $msg;
        if ($car) $lines[] = base_url() . '/cars/' . $car['slug'];
        redirect(wa_link(implode("\n", $lines)));

    case $path === '/gallery':
        $type = in_array($_GET['type'] ?? '', ['photo', 'video'], true) ? $_GET['type'] : '';
        $items = gallery_items($type ?: null, 300);
        $counts = ['' => (int)db_val('SELECT COUNT(*) FROM gallery'), 'photo' => (int)db_val("SELECT COUNT(*) FROM gallery WHERE kind = 'image'"),
            'video' => (int)db_val("SELECT COUNT(*) FROM gallery WHERE kind IN ('video','embed')")];
        view('gallery', compact('items', 'type', 'counts'));
        break;

    case $path === '/saved':
        view('saved'); break;

    case $path === '/saved/list':
        $ids = array_filter(array_map('intval', explode(',', $_GET['ids'] ?? '')));
        $cars = $ids ? attach_cover(db_all('SELECT * FROM cars WHERE id IN (' . implode(',', array_fill(0, count($ids), '?')) . ')', $ids)) : [];
        foreach ($cars as $car) { include VIEWS . '/partials/card.php'; }
        if (!$cars) echo '';
        break;

    case (bool)preg_match('#^/media/(\d+)$#', $path, $m):
        $r = media_get((int)$m[1]);
        if (!$r) { http_response_code(404); exit; }
        header('Content-Type: ' . $r['mime']);
        header('Cache-Control: public, max-age=31536000, immutable');
        echo $r['data'];
        break;

    case $path === '/about': view('about'); break;
    case $path === '/contact': view('contact'); break;
    case $path === '/sell': view('sell'); break;
    case $path === '/privacy': view('legal', ['kind' => 'privacy']); break;
    case $path === '/terms': view('legal', ['kind' => 'terms']); break;

    case $path === '/sitemap.xml':
        header('Content-Type: application/xml');
        $b = base_url();
        echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach (['/', '/cars', '/gallery', '/about', '/contact', '/sell'] as $u) echo "<url><loc>$b$u</loc></url>";
        foreach (db_all("SELECT slug FROM cars WHERE status <> 'hidden'") as $c) echo '<url><loc>' . $b . '/cars/' . e($c['slug']) . '</loc></url>';
        echo '</urlset>';
        break;

    case $path === '/robots.txt':
        header('Content-Type: text/plain');
        echo "User-agent: *\nDisallow: /admin\nSitemap: " . base_url() . "/sitemap.xml\n";
        break;

    case $path === '/og/default.jpg':
        require ROOT . '/app/og.php'; og_default();

    case (bool)preg_match('#^/og/car/(\d+)\.jpg$#', $path, $m):
        require ROOT . '/app/og.php';
        $car = db_one('SELECT * FROM cars WHERE id = ?', [(int)$m[1]]);
        if (!$car) { http_response_code(404); exit; }
        $imgs = car_images((int)$car['id']);
        $car['_cover'] = $imgs ? img_src($imgs[0]) : '';
        og_car($car);

    case (bool)preg_match('#^/promo/new-month-(post|square|story)\.png$#', $path, $m):
        require ROOT . '/app/promo.php';
        $when = isset($_GET['month']) && preg_match('/^\d{4}-\d{2}$/', $_GET['month']) ? strtotime($_GET['month'] . '-01') : null;
        promo_new_month($m[1], $when ?: null);

    case (bool)preg_match('#^/promo/seasons-greetings-(post|square|story)\.png$#', $path, $m):
        require ROOT . '/app/promo.php';
        promo_christmas($m[1]);

    case $path === '/healthz': echo 'ok'; break;

    default:
        http_response_code(404); view('404');
}
