<?php
/**
 * Monthly social graphics: "Happy New Month" with the official logo and cars in stock.
 * Formats: post (1080x1350), square (1080x1080), story (1080x1920). Drawn with GD, cached per month + stock.
 */
declare(strict_types=1);
require_once ROOT . '/app/og.php';

const PROMO_FORMATS = ['post' => [1080, 1350], 'square' => [1080, 1080], 'story' => [1080, 1920]];
const GOLD = '#F2B53A', GOLD_HI = '#FFD866', GOLD_DEEP = '#C98A0C', CHROME = '#E4E6EA';

function promo_text_c($im, string $t, float $size, string $font, string $hex, int $cx, int $base, float $tracking = 0): void {
    $w = og_width($t, $size, $font) + (int)($tracking * $size * (mb_strlen($t) - 1));
    og_text($im, $t, $size, $font, $hex, (int)($cx - $w / 2), $base, $tracking);
}

/** Gold text with a vertical highlight gradient (drawn through a mask). */
function promo_gold_text($im, string $t, float $size, string $font, int $cx, int $base): void {
    $box = imagettfbbox($size, 0, og_font($font), $t);
    $w = $box[2] - $box[0] + 20; $h = (int)($size * 1.4);
    $mask = imagecreatetruecolor($w, $h);
    imagefill($mask, 0, 0, imagecolorallocate($mask, 0, 0, 0));
    imagettftext($mask, $size, 0, 10 - $box[0], (int)($size * 1.1), imagecolorallocate($mask, 255, 255, 255), og_font($font), $t);
    $x0 = (int)($cx - $w / 2); $y0 = $base - (int)($size * 1.1);
    $stops = [[0, [255, 236, 150]], [.45, [242, 181, 58]], [.75, [201, 138, 12]], [1, [255, 214, 102]]];
    for ($y = 0; $y < $h; $y++) {
        $t01 = $y / max(1, $h - 1); $c = $stops[0][1];
        for ($i = 0; $i < count($stops) - 1; $i++) if ($t01 >= $stops[$i][0] && $t01 <= $stops[$i + 1][0]) {
            $k = ($t01 - $stops[$i][0]) / max(1e-6, $stops[$i + 1][0] - $stops[$i][0]);
            $c = array_map(fn($a, $b) => (int)($a + ($b - $a) * $k), $stops[$i][1], $stops[$i + 1][1]);
        }
        for ($x = 0; $x < $w; $x++) {
            $a = imagecolorat($mask, $x, $y) & 0xFF;
            if ($a < 8) continue;
            imagesetpixel($im, $x0 + $x, $y0 + $y, imagecolorallocatealpha($im, $c[0], $c[1], $c[2], 127 - intdiv($a * 127, 255)));
        }
    }
    imagedestroy($mask);
}

/** Copy an image into a rectangle, cropped to cover, with rounded corners on a black page. */
function promo_photo($im, $src, int $x, int $y, int $w, int $h, int $r = 18): void {
    $sw = imagesx($src); $sh = imagesy($src);
    $s = max($w / $sw, $h / $sh); $cw = (int)($w / $s); $ch = (int)($h / $s);
    imagecopyresampled($im, $src, $x, $y, (int)(($sw - $cw) / 2), (int)(($sh - $ch) * .55), $w, $h, $cw, $ch);
    $bg = imagecolorallocate($im, 10, 10, 10);
    for ($i = 0; $i < $r; $i++) for ($j = 0; $j < $r; $j++) {
        if (($r - $i - .5) ** 2 + ($r - $j - .5) ** 2 <= $r * $r) continue;
        foreach ([[$x + $i, $y + $j], [$x + $w - 1 - $i, $y + $j], [$x + $i, $y + $h - 1 - $j], [$x + $w - 1 - $i, $y + $h - 1 - $j]] as [$px, $py]) imagesetpixel($im, $px, $py, $bg);
    }
}

function promo_sparkle($im, int $cx, int $cy, int $r, int $alpha = 0): void {
    $c = og_col($im, GOLD_HI, $alpha); $q = max(2, (int)($r * .22));
    imagefilledpolygon($im, [$cx, $cy - $r, $cx + $q, $cy - $q, $cx + $r, $cy, $cx + $q, $cy + $q, $cx, $cy + $r, $cx - $q, $cy + $q, $cx - $r, $cy, $cx - $q, $cy - $q], $c);
}

function promo_glow($im, int $cx, int $cy, int $rx, int $ry): void {
    for ($i = 30; $i >= 1; $i--) {
        $k = $i / 30;
        imagefilledellipse($im, $cx, $cy, (int)($rx * $k * 2), (int)($ry * $k * 2), og_col($im, '#B57A08', 126 - (int)(5 * (1 - $k))));
    }
}

function promo_cars(int $n): array {
    $cars = attach_cover(db_all("SELECT * FROM cars WHERE status = 'available' ORDER BY featured DESC, price DESC LIMIT 12"));
    $cars = array_values(array_filter($cars, fn($c) => !empty($c['images'])));
    // spread across body types first, then fill
    $pick = []; $seen = [];
    foreach ($cars as $c) if (!isset($seen[$c['category']]) && count($pick) < $n) { $pick[] = $c; $seen[$c['category']] = 1; }
    foreach ($cars as $c) if (count($pick) < $n && !in_array($c, $pick, true)) $pick[] = $c;
    return $pick;
}

function promo_card($im, array $car, int $x, int $y, int $w, int $h, float $scale = 1.0): void {
    $infoH = (int)(104 * $scale); $photoH = $h - $infoH;
    og_rounded($im, $x, $y, $x + $w, $y + $h, (int)(18 * $scale), og_col($im, '#141414'));
    if ($src = og_load($car['cover'])) { promo_photo($im, $src, $x, $y, $w, $photoH, (int)(18 * $scale)); imagedestroy($src); }
    imagefilledrectangle($im, $x, $y + $photoH, $x + $w, $y + $photoH + 2, og_col($im, GOLD));
    if ($car['badge']) {
        $bs = 13 * $scale; $bw = og_width(strtoupper($car['badge']), $bs, 'archivo-wide-800');
        og_rounded($im, $x + 14, $y + 14, $x + 14 + $bw + 24, $y + 14 + (int)($bs * 2.3), 6, og_col($im, GOLD));
        og_text($im, strtoupper($car['badge']), $bs, 'archivo-wide-800', '#000000', $x + 26, $y + 14 + (int)($bs * 1.6));
    }
    $pad = (int)(18 * $scale); $ts = 16.5 * $scale;
    $title = og_wrap($car['title'], $ts, 'archivo-wide-800', $w - $pad * 2, 1)[0] ?? $car['title'];
    og_text($im, $title, $ts, 'archivo-wide-800', '#FFFFFF', $x + $pad, $y + $photoH + (int)(38 * $scale));
    $ps = 22 * $scale;
    og_text($im, naira($car['price']), $ps, 'archivo-wide-900', GOLD, $x + $pad, $y + $h - (int)(22 * $scale));
    $meta = (string)$car['year'];
    $ms = 14 * $scale; $mw = og_width($meta, $ms, 'archivo-600');
    og_text($im, $meta, $ms, 'archivo-600', '#9EA3AA', $x + $w - $pad - $mw, $y + $h - (int)(25 * $scale));
}

function promo_new_month(string $format, ?int $ts = null): never {
    [$W, $H] = PROMO_FORMATS[$format] ?? PROMO_FORMATS['post'];
    $ts ??= time();
    $month = date('F', $ts); $year = date('Y', $ts);
    $nCars = $format === 'square' ? 3 : 4;
    $cars = promo_cars($nCars);
    $key = md5($format . $month . $year . json_encode(array_map(fn($c) => [$c['id'], $c['price'], $c['cover']], $cars)) . setting('phone') . setting('phone2') . 'v5');
    $cache = og_cache_dir() . "/promo-$format-$key.png";
    if (is_file($cache)) promo_send(file_get_contents($cache), $format, $month);

    $im = imagecreatetruecolor($W, $H);
    imagealphablending($im, true);
    imagefill($im, 0, 0, og_col($im, '#000000'));
    $cx = intdiv($W, 2); $m = 60;

    // layout per format
    $L = match ($format) {
        'square' => ['logo' => 150, 'top' => 40, 'happy' => 30, 'month' => 92, 'tag' => 21, 'gap' => 18],
        'story'  => ['logo' => 260, 'top' => 150, 'happy' => 44, 'month' => 132, 'tag' => 28, 'gap' => 34],
        default  => ['logo' => 190, 'top' => 50, 'happy' => 36, 'month' => 112, 'tag' => 24, 'gap' => 24],
    };

    // official logo, unaltered (black background matches the page)
    $logo = @imagecreatefrompng(PUB . '/assets/img/fdglm-logo-header.png');
    $y = $L['top'];
    if ($logo) {
        $lh = $L['logo']; $lw = (int)(imagesx($logo) * $lh / imagesy($logo));
        imagecopyresampled($im, $logo, $cx - intdiv($lw, 2), $y, 0, 0, $lw, $lh, imagesx($logo), imagesy($logo));
        $y += $lh;
    }

    // headline with glow and sparkles
    $y += $L['gap'] + (int)($L['happy'] * 1.2);
    promo_glow($im, $cx, $y + (int)($L['month'] * .55), (int)($W * .42), (int)($L['month'] * 1.1));
    promo_text_c($im, 'HAPPY NEW MONTH', $L['happy'], 'archivo-wide-800', CHROME, $cx, $y, .12);
    $msize = $L['month'];
    while ($msize > 40 && og_width(strtoupper($month), $msize, 'archivo-wide-900') > $W - 2 * $m - 70) $msize -= 2;
    $L['month'] = $msize;
    $y += (int)($L['month'] * 1.12);
    promo_gold_text($im, strtoupper($month), $L['month'], 'archivo-wide-900', $cx, $y);
    $mw = og_width(strtoupper($month), $L['month'], 'archivo-wide-900');
    promo_sparkle($im, $cx + intdiv($mw, 2) + 26, $y - (int)($L['month'] * .85), (int)($L['month'] * .22));
    promo_sparkle($im, $cx - intdiv($mw, 2) - 22, $y - (int)($L['month'] * .25), (int)($L['month'] * .12), 30);
    promo_sparkle($im, $cx + intdiv($mw, 2) + 6, $y - (int)($L['month'] * .1), (int)($L['month'] * .08), 50);
    $y += $L['gap'] + (int)($L['tag'] * 1.3);
    $tag = $month === 'December' ? 'Drive into the festive season in style.' : 'Start the month in the car you deserve.';
    promo_text_c($im, $tag, $L['tag'], 'archivo-600', '#D7D9DD', $cx, $y);

    // cars
    $y += (int)($L['gap'] * 1.6);
    $footerH = $format === 'story' ? 330 : ($format === 'square' ? 150 : 175);
    $avail = $H - $footerH - $y;
    if ($format === 'square') {
        $gap = 20; $w = intdiv($W - 2 * $m - 2 * $gap, 3); $h = min($avail, 330);
        foreach ($cars as $i => $c) promo_card($im, $c, $m + $i * ($w + $gap), $y, $w, $h, .82);
        $y += $h;
    } else {
        $gap = 24; $w = intdiv($W - 2 * $m - $gap, 2); $h = intdiv($avail - $gap, 2);
        foreach ($cars as $i => $c) promo_card($im, $c, $m + ($i % 2) * ($w + $gap), $y + intdiv($i, 2) * ($h + $gap), $w, $h, $format === 'story' ? 1.12 : 1.0);
        $y += 2 * $h + $gap;
    }

    // footer: gold rule, contacts, site
    $y += $format === 'story' ? 70 : 42;
    $rule = og_col($im, GOLD);
    imagefilledrectangle($im, $cx - 380, $y, $cx - 30, $y + 1, $rule);
    imagefilledrectangle($im, $cx + 30, $y, $cx + 380, $y + 1, $rule);
    promo_sparkle($im, $cx, $y, 12);
    $fs = $format === 'story' ? 30 : ($format === 'square' ? 22 : 25);
    $y += (int)($fs * 2.2);
    $phones = implode('  |  ', array_filter([setting('phone'), setting('phone2')]));
    $line = 'WhatsApp / Call:  ' . $phones; $lfs = $fs;
    while ($lfs > 14 && og_width($line, $lfs, 'archivo-600') > $W - 2 * $m) $lfs -= 1;
    promo_text_c($im, $line, $lfs, 'archivo-600', '#FFFFFF', $cx, $y);
    $y += (int)($fs * 1.7);
    $site = preg_replace('#^https?://#', '', base_url());
    promo_text_c($im, $site, $fs * .82, 'archivo-wide-800', GOLD, $cx, $y);
    if ($format === 'story') { $y += 70; promo_text_c($im, 'Inspected cars  |  Clear papers  |  Nationwide delivery', 24, 'archivo-600', '#9EA3AA', $cx, $y); }

    ob_start(); imagepng($im, null, 6); $png = ob_get_clean(); imagedestroy($im);
    @file_put_contents($cache, $png);
    promo_send($png, $format, $month);
}

function promo_send(string $png, string $format, string $month): never {
    header('Content-Type: image/png');
    header('Cache-Control: public, max-age=3600');
    if (!empty($_GET['download'])) header('Content-Disposition: attachment; filename="FDGLM-Happy-New-Month-' . $month . '-' . $format . '.png"');
    echo $png; exit;
}

/* ===================== Season's greetings (Christmas + New Year) ===================== */

function promo_bauble($im, int $x, int $topY, int $len, int $r, string $hex): void {
    $line = og_col($im, GOLD, 40);
    imagefilledrectangle($im, $x, $topY, $x + 1, $topY + $len, $line);
    $cy = $topY + $len + $r;
    imagefilledrectangle($im, $x - (int)($r * .28), $topY + $len - 2, $x + (int)($r * .28), $topY + $len + (int)($r * .25), og_col($im, '#C98A0C'));
    imagefilledellipse($im, $x, $cy, $r * 2, $r * 2, og_col($im, $hex));
    imagefilledellipse($im, $x + (int)($r * .1), $cy + (int)($r * .1), (int)($r * 1.6), (int)($r * 1.6), og_col($im, '#000000', 105));
    imagefilledellipse($im, $x - (int)($r * .35), $cy - (int)($r * .35), (int)($r * .45), (int)($r * .3), og_col($im, '#FFF6D0', 40));
    imagearc($im, $x, $cy, (int)($r * 1.4), (int)($r * .55), 0, 180, og_col($im, '#FFE9A0', 60));
}

function promo_snow($im, int $W, int $H, int $n, int $seed): void {
    mt_srand($seed);
    for ($i = 0; $i < $n; $i++) {
        $x = mt_rand(0, $W); $y = mt_rand(0, $H); $r = mt_rand(1, 3);
        imagefilledellipse($im, $x, $y, $r * 2, $r * 2, og_col($im, mt_rand(0, 3) ? '#FFFFFF' : GOLD_HI, mt_rand(70, 112)));
    }
    mt_srand();
}

function promo_christmas(string $format): never {
    [$W, $H] = PROMO_FORMATS[$format] ?? PROMO_FORMATS['post'];
    $year = (int)date('Y') + ((int)date('n') >= 11 ? 1 : 0);
    $hero = promo_cars(1)[0] ?? null;
    $key = md5('xmas' . $format . $year . ($hero['id'] ?? '') . ($hero['cover'] ?? '') . setting('phone') . setting('phone2') . 'v3');
    $cache = og_cache_dir() . "/xmas-$format-$key.png";
    if (is_file($cache)) promo_send_named(file_get_contents($cache), "FDGLM-Seasons-Greetings-$format");

    $im = imagecreatetruecolor($W, $H);
    imagealphablending($im, true);
    imagefill($im, 0, 0, og_col($im, '#000000'));
    $cx = intdiv($W, 2); $m = 60;
    $S = match ($format) { 'square' => .8, 'story' => 1.15, default => 1.0 };

    // hero car photo, faded into black, in the lower part of the page
    $photoTop = (int)($H * ($format === 'square' ? .52 : ($format === 'story' ? .50 : .52)));
    $photoBottom = $H - (int)(($format === 'story' ? 300 : 190) * min(1, $S));
    if ($hero && ($src = og_load($hero['cover']))) {
        $pw = $W; $ph = $photoBottom - $photoTop;
        $sw = imagesx($src); $sh = imagesy($src); $s = max($pw / $sw, $ph / $sh);
        $cw = (int)($pw / $s); $ch = (int)($ph / $s);
        imagecopyresampled($im, $src, 0, $photoTop, (int)(($sw - $cw) / 2), (int)(($sh - $ch) * .5), $pw, $ph, $cw, $ch);
        imagedestroy($src);
        // fade top and bottom edges into black, darken overall a touch
        for ($i = 0; $i < 180; $i++) { $a = (int)(127 * $i / 180); imagefilledrectangle($im, 0, $photoTop + $i, $W, $photoTop + $i, og_col($im, '#000000', $a)); }
        for ($i = 0; $i < 160; $i++) { $a = (int)(127 * $i / 160); imagefilledrectangle($im, 0, $photoBottom - $i, $W, $photoBottom - $i, og_col($im, '#000000', $a)); }
        imagefilledrectangle($im, 0, $photoTop, $W, $photoBottom, og_col($im, '#000000', 95));
    }

    // warm glow + snow + hanging baubles
    promo_glow($im, $cx, (int)($H * .30), (int)($W * .48), (int)($H * .2));
    promo_snow($im, $W, $H, (int)(140 * $S), 2026);
    $b = (int)(26 * $S);
    promo_bauble($im, 70, 0, (int)(110 * $S), $b, GOLD);
    promo_bauble($im, 150, 0, (int)(60 * $S), (int)($b * .7), '#E4E6EA');
    promo_bauble($im, 225, 0, (int)(150 * $S), (int)($b * .85), '#C98A0C');
    promo_bauble($im, $W - 70, 0, (int)(130 * $S), $b, GOLD);
    promo_bauble($im, $W - 150, 0, (int)(70 * $S), (int)($b * .75), '#C98A0C');
    promo_bauble($im, $W - 225, 0, (int)(40 * $S), (int)($b * .6), '#E4E6EA');

    // logo
    $y = (int)(($format === 'story' ? 170 : 46) * 1);
    if ($logo = @imagecreatefrompng(PUB . '/assets/img/fdglm-logo-header.png')) {
        $lh = (int)(165 * $S); $lw = (int)(imagesx($logo) * $lh / imagesy($logo));
        imagecopyresampled($im, $logo, $cx - intdiv($lw, 2), $y, 0, 0, $lw, $lh, imagesx($logo), imagesy($logo));
        $y += $lh;
    }

    // greetings
    $y += (int)(58 * $S);
    promo_text_c($im, "SEASON'S GREETINGS", 24 * $S, 'archivo-wide-800', CHROME, $cx, $y, .25);
    $ms = 128 * $S;
    while ($ms > 40 && og_width('Merry Christmas', $ms, 'great-vibes') > $W - 2 * $m - 40) $ms -= 2;
    $y += (int)($ms * 1.12);
    promo_gold_text($im, 'Merry Christmas', $ms, 'great-vibes', $cx, $y);
    $mw = og_width('Merry Christmas', $ms, 'great-vibes');
    promo_sparkle($im, $cx + intdiv($mw, 2) + 10, $y - (int)($ms * .7), (int)($ms * .16));
    promo_sparkle($im, $cx - intdiv($mw, 2) - 6, $y - (int)($ms * .15), (int)($ms * .09), 30);
    $y += (int)(86 * $S);
    promo_text_c($im, '& A PROSPEROUS NEW YEAR', 30 * $S, 'archivo-wide-800', '#FFFFFF', $cx, $y, .06);
    $y += (int)(104 * $S);
    promo_gold_text($im, (string)$year, 92 * $S, 'archivo-wide-900', $cx, $y);
    $y += (int)(56 * $S);
    promo_text_c($im, 'Wishing you and your family joy, safe journeys and', 22 * $S, 'archivo-600', '#D7D9DD', $cx, $y);
    $y += (int)(32 * $S);
    promo_text_c($im, 'a prosperous New Year, in advance.', 22 * $S, 'archivo-600', '#D7D9DD', $cx, $y);

    // gift line over the car photo
    if ($hero) {
        $gy = $photoBottom - (int)(70 * $S);
        promo_text_c($im, 'Treat yourself this season', 40 * $S, 'great-vibes', GOLD_HI, $cx, $gy - (int)(56 * $S));
        $line = $hero['title'] . '   ' . naira($hero['price']);
        $fs = 22 * $S; while ($fs > 12 && og_width($line, $fs, 'archivo-wide-800') > $W - 2 * $m) $fs -= 1;
        promo_text_c($im, $line, $fs, 'archivo-wide-800', '#FFFFFF', $cx, $gy);
    }

    // footer
    $y = $photoBottom + (int)(($format === 'story' ? 80 : 46) * min(1.2, $S));
    imagefilledrectangle($im, $cx - 380, $y, $cx - 30, $y + 1, og_col($im, GOLD));
    imagefilledrectangle($im, $cx + 30, $y, $cx + 380, $y + 1, og_col($im, GOLD));
    promo_sparkle($im, $cx, $y, 12);
    $fs = $format === 'story' ? 30 : ($format === 'square' ? 21 : 25);
    $y += (int)($fs * 2.2);
    $line = 'From all of us at Fran Don Global Links Motors Ltd';
    $lfs = $fs * .9; while ($lfs > 12 && og_width($line, $lfs, 'archivo-600') > $W - 2 * $m) $lfs -= 1;
    promo_text_c($im, $line, $lfs, 'archivo-600', '#BFC3C9', $cx, $y);
    $y += (int)($fs * 1.7);
    $line = 'WhatsApp / Call:  ' . implode('  |  ', array_filter([setting('phone'), setting('phone2')]));
    $lfs = $fs; while ($lfs > 12 && og_width($line, $lfs, 'archivo-600') > $W - 2 * $m) $lfs -= 1;
    promo_text_c($im, $line, $lfs, 'archivo-600', '#FFFFFF', $cx, $y);
    $y += (int)($fs * 1.6);
    promo_text_c($im, preg_replace('#^https?://#', '', base_url()), $fs * .8, 'archivo-wide-800', GOLD, $cx, $y);

    ob_start(); imagepng($im, null, 6); $png = ob_get_clean(); imagedestroy($im);
    @file_put_contents($cache, $png);
    promo_send_named($png, "FDGLM-Seasons-Greetings-$format");
}

function promo_send_named(string $png, string $name): never {
    header('Content-Type: image/png');
    header('Cache-Control: public, max-age=3600');
    if (!empty($_GET['download'])) header('Content-Disposition: attachment; filename="' . $name . '.png"');
    echo $png; exit;
}
