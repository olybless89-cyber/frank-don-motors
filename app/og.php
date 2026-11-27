<?php
/** Open Graph share images (1200x630), drawn with GD and cached on disk. */
declare(strict_types=1);

const OG_W = 1200, OG_H = 630;

function og_font(string $n): string { return ROOT . "/app/fonts/$n.ttf"; }
function og_cache_dir(): string {
    $d = (getenv('DATA_DIR') ?: ROOT . '/data') . '/og';
    if (!is_dir($d)) @mkdir($d, 0775, true);
    return $d;
}
function og_col($im, string $hex, int $alpha = 0) {
    [$r, $g, $b] = sscanf(ltrim($hex, '#'), '%02x%02x%02x');
    return imagecolorallocatealpha($im, $r, $g, $b, $alpha);
}

/** Load an image from a site path, /media/ID, or remote URL. */
function og_load(string $src) {
    $bin = null;
    if (preg_match('#^/media/(\d+)$#', $src, $m)) { $r = media_get((int)$m[1]); $bin = $r['data'] ?? null; }
    elseif (str_starts_with($src, '/')) { $f = PUB . $src; if (is_file($f)) $bin = file_get_contents($f); }
    elseif (preg_match('#^https?://#', $src)) {
        $bin = @file_get_contents($src, false, stream_context_create(['http' => ['timeout' => 8, 'user_agent' => 'FDGLM-OG']]));
    }
    return $bin ? @imagecreatefromstring($bin) : null;
}

/** Fill the canvas with the image, cropped like CSS background-size: cover. */
function og_cover($dst, $src, float $focusY = .55): void {
    $sw = imagesx($src); $sh = imagesy($src);
    $scale = max(OG_W / $sw, OG_H / $sh);
    $cw = (int)(OG_W / $scale); $ch = (int)(OG_H / $scale);
    $sx = (int)(($sw - $cw) / 2); $sy = (int)max(0, min($sh - $ch, ($sh - $ch) * $focusY));
    imagecopyresampled($dst, $src, 0, 0, $sx, $sy, OG_W, OG_H, $cw, $ch);
}

/** Vertical or horizontal alpha gradient of one colour. $a0/$a1 = GD alpha (0 opaque … 127 clear). */
function og_gradient($im, string $hex, int $a0, int $a1, bool $horizontal = false, int $from = 0, ?int $to = null): void {
    $to ??= $horizontal ? OG_W : OG_H;
    for ($i = $from; $i < $to; $i++) {
        $t = ($i - $from) / max(1, $to - $from - 1);
        $t = $t * $t * (3 - 2 * $t);
        $c = og_col($im, $hex, (int)round($a0 + ($a1 - $a0) * $t));
        $horizontal ? imagefilledrectangle($im, $i, 0, $i, OG_H - 1, $c) : imagefilledrectangle($im, 0, $i, OG_W - 1, $i, $c);
    }
}

function og_text($im, string $txt, float $size, string $font, string $hex, int $x, int $baseline, float $tracking = 0): int {
    $c = og_col($im, $hex);
    if (!$tracking) { $b = imagettftext($im, $size, 0, $x, $baseline, $c, og_font($font), $txt); return $b[2]; }
    foreach (mb_str_split($txt) as $ch) { $b = imagettftext($im, $size, 0, $x, $baseline, $c, og_font($font), $ch); $x = $b[2] + (int)($tracking * $size); }
    return $x;
}
function og_width(string $txt, float $size, string $font): int { $b = imagettfbbox($size, 0, og_font($font), $txt); return $b[2] - $b[0]; }

/** Word-wrap to max width, at most $lines lines (ellipsis on overflow). */
function og_wrap(string $txt, float $size, string $font, int $max, int $lines = 2): array {
    $out = []; $cur = '';
    foreach (preg_split('/\s+/', trim($txt)) as $w) {
        $try = $cur === '' ? $w : "$cur $w";
        if (og_width($try, $size, $font) <= $max) { $cur = $try; continue; }
        if ($cur !== '') $out[] = $cur;
        $cur = $w;
        if (count($out) === $lines) break;
    }
    if (count($out) < $lines && $cur !== '') $out[] = $cur;
    if (count($out) === $lines && implode(' ', $out) !== trim($txt)) {
        $last = $out[$lines - 1];
        while ($last !== '' && og_width($last . '…', $size, $font) > $max) $last = mb_substr($last, 0, -1);
        $out[$lines - 1] = rtrim($last) . '…';
    }
    return $out;
}

function og_rounded($im, int $x1, int $y1, int $x2, int $y2, int $r, $c): void {
    imagefilledrectangle($im, $x1 + $r, $y1, $x2 - $r, $y2, $c);
    imagefilledrectangle($im, $x1, $y1 + $r, $x2, $y2 - $r, $c);
    foreach ([[$x1 + $r, $y1 + $r], [$x2 - $r, $y1 + $r], [$x1 + $r, $y2 - $r], [$x2 - $r, $y2 - $r]] as [$cx, $cy]) imagefilledellipse($im, $cx, $cy, $r * 2, $r * 2, $c);
}

/** Price "number plate": ink border, green strip, white face. Returns right edge. */
function og_plate($im, string $price, int $x, int $y, float $size = 34): int {
    $w = og_width($price, $size, 'archivo-wide-800'); $h = (int)($size * 2.0); $strip = 14; $pad = 22;
    og_rounded($im, $x, $y, $x + $strip + $pad * 2 + $w + 6, $y + $h, 12, og_col($im, '#14181D'));
    og_rounded($im, $x + 4, $y + 4, $x + $strip + $pad * 2 + $w + 2, $y + $h - 4, 9, og_col($im, '#FFFFFF'));
    imagefilledrectangle($im, $x + 4, $y + 10, $x + 4 + $strip, $y + $h - 10, og_col($im, '#0E4A38'));
    imagefilledrectangle($im, $x + 10, $y + 4, $x + 4 + $strip, $y + $h - 4, og_col($im, '#0E4A38'));
    og_text($im, $price, $size, 'archivo-wide-800', '#14181D', $x + $strip + $pad + 4, $y + (int)($h / 2 + $size * .36));
    return $x + $strip + $pad * 2 + $w + 6;
}

function og_logo($im, int $x, int $y, int $w = 300): void {
    $f = PUB . '/assets/img/og-logo-white.png';
    if (!is_file($f) || !($l = @imagecreatefrompng($f))) return;
    $h = (int)(imagesy($l) * $w / imagesx($l));
    imagealphablending($im, true);
    imagecopyresampled($im, $l, $x, $y, 0, 0, $w, $h, imagesx($l), imagesy($l));
}

function og_canvas() {
    $im = imagecreatetruecolor(OG_W, OG_H);
    imagealphablending($im, true);
    imagefill($im, 0, 0, og_col($im, '#0A3829'));
    return $im;
}

function og_output($im, string $cache): never {
    ob_start(); imagejpeg($im, null, 86); $jpg = ob_get_clean(); imagedestroy($im);
    @file_put_contents($cache, $jpg);
    og_send($jpg);
}
function og_send(string $jpg): never {
    header('Content-Type: image/jpeg');
    header('Cache-Control: public, max-age=86400');
    header('Content-Length: ' . strlen($jpg));
    echo $jpg; exit;
}

/** Site-wide share image: showroom photo, brand gradient, logo and headline. */
function og_default(): never {
    $cache = og_cache_dir() . '/default-v8.jpg';
    if (is_file($cache)) og_send(file_get_contents($cache));
    $im = og_canvas();
    if ($bg = og_load(setting('hero'))) { og_cover($im, $bg, .6); imagedestroy($bg); }
    imagefilledrectangle($im, 0, 0, 599, OG_H - 1, og_col($im, '#0A3829', 12));
    og_gradient($im, '#0A3829', 12, 127, true, 600, OG_W);
    og_gradient($im, '#0A3829', 127, 40, false, 380, OG_H);
    og_logo($im, 72, 64, 340);
    $y = 300;
    foreach (['Trusted cars.', 'Honest deals.', 'Across Nigeria.'] as $line) { og_text($im, $line, 56, 'archivo-wide-900', '#FFFFFF', 70, $y); $y += 74; }
    imagefilledrectangle($im, 72, 532, 132, 537, og_col($im, '#F2A900'));
    og_text($im, 'Foreign-used and brand new cars in Lekki, Lagos', 21, 'archivo-600', '#FFFFFF', 72, 575);
    og_output($im, $cache);
}

/** Per-car share image: car photo, name, plate-style price, key specs. */
function og_car(array $car): never {
    $key = md5($car['id'] . '|' . $car['title'] . '|' . $car['price'] . '|' . $car['status'] . '|' . ($car['_cover'] ?? '') . '|v8');
    $cache = og_cache_dir() . "/car-{$car['id']}-$key.jpg";
    if (is_file($cache)) og_send(file_get_contents($cache));
    $im = og_canvas();
    if (!empty($car['_cover']) && ($bg = og_load($car['_cover']))) { og_cover($im, $bg, .55); imagedestroy($bg); }
    og_gradient($im, '#0A1410', 127, 10, false, 250, OG_H);
    og_gradient($im, '#0A1410', 28, 127, false, 0, 210);
    og_logo($im, 56, 40, 270);
    $tag = $car['status'] === 'sold' ? 'SOLD' : ($car['status'] === 'reserved' ? 'RESERVED' : ($car['badge'] ?: $car['condition']));
    if ($tag) {
        $tw = og_width($tag, 17, 'archivo-wide-800');
        og_rounded($im, OG_W - 56 - $tw - 36, 52, OG_W - 56, 96, 8, og_col($im, $car['badge'] && $car['status'] === 'available' ? '#F2A900' : '#FFFFFF'));
        og_text($im, $tag, 17, 'archivo-wide-800', '#14181D', OG_W - 56 - $tw - 18, 81);
    }
    $lines = og_wrap($car['title'], 40, 'archivo-wide-800', 1080, 2);
    $y = OG_H - 70 - 90 - (count($lines) - 1) * 54;
    foreach ($lines as $l) { og_text($im, $l, 40, 'archivo-wide-800', '#FFFFFF', 58, $y); $y += 54; }
    $right = og_plate($im, naira($car['price']), 58, OG_H - 70 - 58, 30);
    $specs = implode('     ', array_filter([(string)$car['year'], $car['mileage'], $car['transmission']]));
    og_text($im, $specs, 20, 'archivo-600', '#FFFFFF', $right + 30, OG_H - 70 - 58 + 40);
    og_output($im, $cache);
}
