<?php
/** Gallery: photos and videos (server disk or object storage), plus YouTube/TikTok/Instagram/Facebook links. */
declare(strict_types=1);
require_once __DIR__ . '/storage.php';

const GALLERY_MAX_VIDEO = 200 * 1024 * 1024;  // 200 MB
const GALLERY_MAX_IMAGE = 15 * 1024 * 1024;   // 15 MB
const GALLERY_VIDEO_TYPES = ['video/mp4' => 'mp4', 'video/quicktime' => 'mov', 'video/webm' => 'webm', 'video/x-m4v' => 'm4v', 'video/3gpp' => '3gp'];
const GALLERY_IMAGE_TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/heic' => 'heic', 'image/heif' => 'heic'];

function purchase_text(array $car): string {
    return "Hello FDGLM, I want to buy the {$car['title']} listed at " . naira($car['price']) . ". Please share the next steps.\n" . base_url() . '/cars/' . $car['slug'];
}
function purchase_link(array $car): string { return wa_link(purchase_text($car)); }

function gallery_items(?string $type = null, int $limit = 200, ?int $carId = null): array {
    $w = []; $p = [];
    if ($type === 'photo') $w[] = "g.kind = 'image'";
    if ($type === 'video') $w[] = "g.kind IN ('video','embed')";
    if ($carId) { $w[] = 'g.car_id = ?'; $p[] = $carId; }
    $where = $w ? 'WHERE ' . implode(' AND ', $w) : '';
    return db_all("SELECT g.*, c.title AS car_title, c.slug AS car_slug, c.price AS car_price, c.status AS car_status
        FROM gallery g LEFT JOIN cars c ON c.id = g.car_id $where ORDER BY g.featured DESC, g.sort DESC, g.id DESC LIMIT $limit", $p);
}

function gallery_key(string $ext): string { return 'gallery/' . date('Y/m/') . bin2hex(random_bytes(8)) . '.' . $ext; }

function ffmpeg_bin(string $name): ?string {
    if (!function_exists('shell_exec') || in_array('shell_exec', array_map('trim', explode(',', (string)ini_get('disable_functions'))), true)) return null;
    foreach (["/usr/bin/$name", "/usr/local/bin/$name"] as $b) if (is_executable($b)) return $b;
    return null;
}

/** Store a resized image; returns [url, key] (object storage) or [url, null] (database fallback). */
function gallery_store_image(string $tmp, string $mime, int $max = 2000): array {
    $bin = file_get_contents($tmp);
    $im = @imagecreatefromstring($bin);
    if ($im) {
        $w = imagesx($im); $h = imagesy($im);
        if ($w > $max) { $nh = (int)round($h * $max / $w); $o = imagecreatetruecolor($max, $nh); imagecopyresampled($o, $im, 0, 0, 0, 0, $max, $nh, $w, $h); imagedestroy($im); $im = $o; }
        ob_start(); imagejpeg($im, null, 85); $bin = ob_get_clean(); imagedestroy($im); $mime = 'image/jpeg';
    }
    $f = tempnam(sys_get_temp_dir(), 'gi'); file_put_contents($f, $bin);
    $key = gallery_key($mime === 'image/jpeg' ? 'jpg' : (GALLERY_IMAGE_TYPES[$mime] ?? 'jpg'));
    try { return [store_put($key, $f, $mime), $key]; } finally { @unlink($f); }
}

/** Handle one uploaded file. Returns the new gallery row id or throws with a friendly message. */
function gallery_add_upload(array $file, array $meta): int {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        $why = [UPLOAD_ERR_INI_SIZE => 'it is larger than the upload limit', UPLOAD_ERR_FORM_SIZE => 'it is too large', UPLOAD_ERR_PARTIAL => 'the upload was interrupted'][$file['error'] ?? 0] ?? 'the upload failed';
        throw new RuntimeException("Couldn't upload {$file['name']}: $why.");
    }
    $tmp = $file['tmp_name'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp) ?: '';
    $size = filesize($tmp);
    $row = ['title' => mb_substr($meta['title'] ?? '', 0, 160), 'caption' => mb_substr($meta['caption'] ?? '', 0, 600),
        'car_id' => !empty($meta['car_id']) ? (int)$meta['car_id'] : null, 'featured' => !empty($meta['featured']) ? 1 : 0,
        'sort' => time(), 'size_bytes' => $size, 'mime' => $mime];

    if (isset(GALLERY_IMAGE_TYPES[$mime])) {
        if ($size > GALLERY_MAX_IMAGE) throw new RuntimeException("{$file['name']} is over 15 MB. Please use a smaller photo.");
        [$url, $key] = gallery_store_image($tmp, $mime);
        return db_insert('gallery', $row + ['kind' => 'image', 'url' => $url, 'storage_key' => $key, 'poster_url' => $url]);
    }
    if (isset(GALLERY_VIDEO_TYPES[$mime]) || str_starts_with($mime, 'video/')) {
        if ($size > GALLERY_MAX_VIDEO) throw new RuntimeException("{$file['name']} is over 200 MB. Trim it or export at 1080p, then upload again.");
        $ext = GALLERY_VIDEO_TYPES[$mime] ?? 'mp4';
        $duration = null; $posterUrl = null; $posterKey = null; $w = null; $h = null;
        if ($probe = ffmpeg_bin('ffprobe')) {
            $j = json_decode((string)shell_exec(escapeshellarg($probe) . ' -v quiet -print_format json -show_format -show_streams ' . escapeshellarg($tmp)), true);
            $duration = isset($j['format']['duration']) ? (int)round((float)$j['format']['duration']) : null;
            foreach ($j['streams'] ?? [] as $s) if (($s['codec_type'] ?? '') === 'video') { $w = $s['width'] ?? null; $h = $s['height'] ?? null; break; }
        }
        if ($ff = ffmpeg_bin('ffmpeg')) {
            $jpg = tempnam(sys_get_temp_dir(), 'pv') . '.jpg';
            $at = $duration && $duration > 3 ? 1.5 : 0.2;
            shell_exec(escapeshellarg($ff) . " -y -ss $at -i " . escapeshellarg($tmp) . ' -frames:v 1 -vf "scale=1280:-2" -q:v 4 ' . escapeshellarg($jpg) . ' 2>/dev/null');
            if (is_file($jpg) && filesize($jpg) > 500) {
                $posterKey = gallery_key('jpg');
                try { $posterUrl = store_put($posterKey, $jpg, 'image/jpeg'); } catch (Throwable) { $posterKey = null; }
            }
            @unlink($jpg);
        }
        // No ffmpeg on the server (usual on cPanel): use the frame and length the admin's browser captured.
        if (!$posterUrl && !empty($meta['poster']['tmp_name']) && is_uploaded_file($meta['poster']['tmp_name'])) {
            try { [$posterUrl, $posterKey] = gallery_store_image($meta['poster']['tmp_name'], 'image/jpeg', 1280); } catch (Throwable) {}
        }
        $duration ??= ($meta['duration'] ?? 0) > 0 ? (int)round((float)$meta['duration']) : null;
        $w ??= (int)($meta['width'] ?? 0) ?: null; $h ??= (int)($meta['height'] ?? 0) ?: null;
        $key = gallery_key($ext);
        $url = store_put($key, $tmp, $mime === 'video/quicktime' ? 'video/mp4' : $mime);
        return db_insert('gallery', $row + ['kind' => 'video', 'url' => $url, 'storage_key' => $key, 'poster_url' => $posterUrl,
            'poster_key' => $posterKey, 'duration' => $duration, 'width' => $w, 'height' => $h]);
    }
    throw new RuntimeException("{$file['name']} isn't a supported photo or video (use JPG, PNG, WebP, MP4, MOV or WebM).");
}

/** Turn a YouTube / TikTok / Instagram / Facebook link into an embeddable item. */
function gallery_parse_link(string $url): ?array {
    $url = trim($url);
    if (preg_match('~(?:youtube\.com/(?:watch\?v=|shorts/|embed/|live/)|youtu\.be/)([\w-]{11})~', $url, $m))
        return ['provider' => 'youtube', 'embed' => "https://www.youtube.com/embed/{$m[1]}?autoplay=1&rel=0", 'poster' => "https://img.youtube.com/vi/{$m[1]}/hqdefault.jpg"];
    if (preg_match('~tiktok\.com/.*/video/(\d+)~', $url, $m))
        return ['provider' => 'tiktok', 'embed' => "https://www.tiktok.com/embed/v2/{$m[1]}", 'poster' => null];
    if (preg_match('~instagram\.com/(?:p|reel|reels|tv)/([\w-]+)~', $url, $m))
        return ['provider' => 'instagram', 'embed' => "https://www.instagram.com/p/{$m[1]}/embed", 'poster' => null];
    if (preg_match('~facebook\.com/.+/videos/|fb\.watch/~', $url))
        return ['provider' => 'facebook', 'embed' => 'https://www.facebook.com/plugins/video.php?href=' . rawurlencode($url) . '&show_text=false', 'poster' => null];
    return null;
}

function gallery_delete(int $id): void {
    $g = db_one('SELECT * FROM gallery WHERE id = ?', [$id]);
    if (!$g) return;
    foreach (['storage_key', 'poster_key'] as $k) if (!empty($g[$k])) store_delete($g[$k]);
    if (preg_match('#^/media/(\d+)$#', (string)$g['url'], $m)) db_exec('DELETE FROM media WHERE id = ?', [(int)$m[1]]);
    db_exec('DELETE FROM gallery WHERE id = ?', [$id]);
}

function fmt_duration(?int $s): string { return $s ? sprintf('%d:%02d', intdiv($s, 60), $s % 60) : ''; }
function fmt_bytes(int $b): string { return $b >= 1048576 ? round($b / 1048576, 1) . ' MB' : round($b / 1024) . ' KB'; }

function gallery_item_json(array $g): array {
    $car = $g['car_id'] ? ['title' => $g['car_title'], 'slug' => $g['car_slug'], 'price' => naira($g['car_price']),
        'buy' => wa_link("Hello FDGLM, I want to buy the {$g['car_title']} listed at " . naira($g['car_price']) . ". Please share the next steps.\n" . base_url() . '/cars/' . $g['car_slug'])] : null;
    return ['id' => (int)$g['id'], 'kind' => $g['kind'], 'url' => $g['url'], 'poster' => $g['poster_url'], 'embed' => $g['embed_url'],
        'title' => $g['title'], 'caption' => $g['caption'], 'car' => $car];
}
