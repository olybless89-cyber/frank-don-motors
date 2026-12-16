<?php
declare(strict_types=1);

define('ROOT', dirname(__DIR__));
define('PUB', ROOT . '/public');
define('VIEWS', ROOT . '/views');

// cPanel hosting: settings live in config.php (written by the installer) instead of environment variables.
if (is_file(ROOT . '/config.php')) {
    foreach ((array)require ROOT . '/config.php' as $k => $v) if ($v !== null && $v !== '' && getenv($k) === false) putenv("$k=$v");
}

ini_set('display_errors', getenv('APP_DEBUG') ? '1' : '0');
error_reporting(E_ALL);
date_default_timezone_set('Africa/Lagos');

if (session_status() !== PHP_SESSION_ACTIVE) {
    $secure = (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') || !empty($_SERVER['HTTPS']);
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => $secure]);
    session_name('fdglm');
    session_start();
}

require __DIR__ . '/db.php';
require __DIR__ . '/icons.php';
require __DIR__ . '/gallery.php';

const CATEGORIES = ['Sedan' => 'Sedans', 'SUV' => 'SUVs', 'Luxury' => 'Luxury', 'Commercial' => 'Commercial'];
const CONDITIONS = ['Foreign-Used', 'Brand New', 'Nigerian-Used'];

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function naira($n): string { return '₦' . number_format((float)$n); }
function setting(string $k, string $d = ''): string { static $s; $s ??= load_settings(); return $s[$k] ?? $d; }
function base_url(): string {
    $proto = $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? (!empty($_SERVER['HTTPS']) ? 'https' : 'http');
    return $proto . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
}
function redirect(string $to): never { header('Location: ' . $to); exit; }
function csrf(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); }
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . csrf() . '">'; }
function check_csrf(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['_csrf'] ?? '')) { http_response_code(419); exit('Session expired. Go back and try again.'); }
}
function flash(?string $msg = null, string $type = 'ok') {
    if ($msg !== null) { $_SESSION['flash'] = [$msg, $type]; return null; }
    $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
}
function wa_link(string $text = ''): string {
    $n = preg_replace('/\D/', '', setting('whatsapp'));
    return 'https://wa.me/' . $n . ($text ? '?text=' . rawurlencode($text) : '');
}
function tel(string $p): string { return 'tel:' . preg_replace('/[^\d+]/', '', $p); }
function slugify(string $s): string { return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($s)), '-'); }
function img_src(array $img): string { return $img['media_id'] ? '/media/' . $img['media_id'] : $img['src']; }
function post(string $k, string $d = ''): string { return trim((string)($_POST[$k] ?? $d)); }
function view(string $name, array $data = [], bool $layout = true): void {
    extract($data);
    ob_start(); require VIEWS . "/$name.php"; $content = ob_get_clean();
    if ($layout) require VIEWS . (str_starts_with($name, 'admin/') ? '/admin/layout.php' : '/layout.php');
    else echo $content;
}
function is_admin(): bool { return !empty($_SESSION['admin_id']); }
function require_admin(): void { if (!is_admin()) redirect('/admin/login'); }

/* ---------- car queries ---------- */
function car_images(int $carId): array {
    return db_all('SELECT * FROM car_images WHERE car_id = ? ORDER BY sort, id', [$carId]);
}
function attach_cover(array $cars): array {
    if (!$cars) return $cars;
    $ids = array_column($cars, 'id');
    $in = implode(',', array_fill(0, count($ids), '?'));
    $imgs = db_all("SELECT * FROM car_images WHERE car_id IN ($in) ORDER BY sort, id", $ids);
    $by = [];
    foreach ($imgs as $i) { $by[$i['car_id']][] = $i; }
    foreach ($cars as &$c) { $c['images'] = $by[$c['id']] ?? []; $c['cover'] = $c['images'] ? img_src($c['images'][0]) : '/assets/img/placeholder.svg'; }
    return $cars;
}
function search_cars(array $f, int $limit = 12, int $offset = 0, ?int &$total = null): array {
    $w = ["status <> 'hidden'"]; $p = [];
    if (!empty($f['q'])) { $w[] = '(LOWER(title) LIKE ? OR LOWER(brand) LIKE ? OR LOWER(description) LIKE ?)'; $q = '%' . strtolower($f['q']) . '%'; array_push($p, $q, $q, $q); }
    if (!empty($f['category'])) { $w[] = 'category = ?'; $p[] = $f['category']; }
    if (!empty($f['brand'])) { $w[] = 'brand = ?'; $p[] = $f['brand']; }
    if (!empty($f['condition'])) { $w[] = '"condition" = ?'; $p[] = $f['condition']; }
    if (!empty($f['min'])) { $w[] = 'price >= ?'; $p[] = (int)$f['min']; }
    if (!empty($f['max'])) { $w[] = 'price <= ?'; $p[] = (int)$f['max']; }
    if (!empty($f['year_from'])) { $w[] = 'year >= ?'; $p[] = (int)$f['year_from']; }
    $where = implode(' AND ', $w);
    $order = match ($f['sort'] ?? '') {
        'price_asc' => 'price ASC', 'price_desc' => 'price DESC', 'year_desc' => 'year DESC, id DESC', 'year_asc' => 'year ASC',
        default => "CASE WHEN status = 'sold' THEN 1 ELSE 0 END, featured DESC, id DESC",
    };
    $total = (int)db_val("SELECT COUNT(*) FROM cars WHERE $where", $p);
    return attach_cover(db_all("SELECT * FROM cars WHERE $where ORDER BY $order LIMIT $limit OFFSET $offset", $p));
}
function brands(): array { return array_column(db_all("SELECT DISTINCT brand FROM cars WHERE status <> 'hidden' ORDER BY brand"), 'brand'); }


/** Social profiles that have a link set in Admin › Settings, in display order. */
function social_links(): array {
    $out = [];
    foreach (['tiktok' => 'TikTok', 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'twitter' => 'X'] as $k => $label)
        if (($u = setting($k)) !== '') $out[$k] = ['label' => $label, 'url' => $u];
    return $out;
}
function social_icon(string $k, int $s = 18): string {
    $p = [
        'tiktok' => '<path fill="currentColor" d="M16.6 5.82A4.28 4.28 0 0 1 15.54 3h-3.09v12.4a2.59 2.59 0 1 1-2.59-2.59c.27 0 .53.04.77.12V9.77a5.7 5.7 0 0 0-.77-.05 5.69 5.69 0 1 0 5.69 5.69V9.01a7.35 7.35 0 0 0 4.3 1.38V7.3a4.3 4.3 0 0 1-3.25-1.48Z"/>',
        'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4.2" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.4" cy="6.6" r="1.3" fill="currentColor"/>',
        'facebook' => '<path fill="currentColor" d="M13.5 21v-7.6h2.6l.4-3h-3V8.5c0-.87.25-1.46 1.5-1.46h1.6V4.36A21 21 0 0 0 14.27 4.2c-2.3 0-3.87 1.4-3.87 3.98v2.22H7.8v3h2.6V21h3.1Z"/>',
        'twitter' => '<path fill="currentColor" d="M17.75 3h3.07l-6.7 7.66L22 21h-6.17l-4.83-6.32L5.47 21H2.4l7.17-8.2L2 3h6.33l4.37 5.77L17.75 3Zm-1.08 16.2h1.7L7.4 4.73H5.58l11.09 14.47Z"/>',
    ][$k] ?? '';
    return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . $p . '</svg>';
}


/** What Google Maps should look up for the showroom: the exact place name or coordinates if set, otherwise the address. */
function map_query(): string { return setting('map_query') !== '' ? setting('map_query') : setting('address'); }
function map_embed_url(): string { return 'https://www.google.com/maps?q=' . urlencode(map_query()) . '&z=15&output=embed'; }
function map_directions_url(): string { return 'https://www.google.com/maps/dir/?api=1&destination=' . urlencode(map_query()); }
