<?php
/**
 * Minimal S3-compatible client (AWS Signature V4) for Neon Object Storage.
 * Env: S3_ENDPOINT, S3_REGION, S3_BUCKET, S3_ACCESS_KEY, S3_SECRET_KEY, optional S3_PUBLIC_URL.
 */
declare(strict_types=1);

function s3_cfg(): ?array {
    static $c = false;
    if ($c !== false) return $c;
    $e = rtrim((string)getenv('S3_ENDPOINT'), '/');
    $c = ($e && getenv('S3_BUCKET') && getenv('S3_ACCESS_KEY') && getenv('S3_SECRET_KEY')) ? [
        'endpoint' => $e, 'region' => getenv('S3_REGION') ?: 'eu-central-1', 'bucket' => getenv('S3_BUCKET'),
        'key' => getenv('S3_ACCESS_KEY'), 'secret' => getenv('S3_SECRET_KEY'),
        'public' => rtrim((string)(getenv('S3_PUBLIC_URL') ?: $e . '/' . getenv('S3_BUCKET')), '/'),
    ] : null;
    return $c;
}
function s3_configured(): bool { return s3_cfg() !== null; }

function s3_path(string $key): string {
    return '/' . s3_cfg()['bucket'] . '/' . implode('/', array_map('rawurlencode', explode('/', $key)));
}
function s3_public_url(string $key): string {
    return s3_cfg()['public'] . '/' . implode('/', array_map('rawurlencode', explode('/', $key)));
}

/** Signs and performs one request. Returns [httpStatus, body]. */
function s3_request(string $method, string $key, ?string $file = null, string $mime = 'application/octet-stream', array $extra = []): array {
    $c = s3_cfg();
    if (!$c) return [0, 'storage not configured'];
    $host = parse_url($c['endpoint'], PHP_URL_HOST);
    $path = s3_path($key);
    $amz = gmdate('Ymd\THis\Z'); $date = substr($amz, 0, 8);
    $payload = $file !== null ? hash_file('sha256', $file) : hash('sha256', '');
    $headers = ['host' => $host, 'x-amz-content-sha256' => $payload, 'x-amz-date' => $amz];
    ksort($headers);
    $canonHeaders = ''; foreach ($headers as $k => $v) $canonHeaders .= $k . ':' . trim($v) . "\n";
    $signed = implode(';', array_keys($headers));
    $canonical = "$method\n$path\n\n$canonHeaders\n$signed\n$payload";
    $scope = "$date/{$c['region']}/s3/aws4_request";
    $toSign = "AWS4-HMAC-SHA256\n$amz\n$scope\n" . hash('sha256', $canonical);
    $k = hash_hmac('sha256', $date, 'AWS4' . $c['secret'], true);
    $k = hash_hmac('sha256', $c['region'], $k, true);
    $k = hash_hmac('sha256', 's3', $k, true);
    $k = hash_hmac('sha256', 'aws4_request', $k, true);
    $sig = hash_hmac('sha256', $toSign, $k);
    $auth = "AWS4-HMAC-SHA256 Credential={$c['key']}/$scope, SignedHeaders=$signed, Signature=$sig";

    $h = ["Authorization: $auth", "x-amz-content-sha256: $payload", "x-amz-date: $amz"];
    $ch = curl_init($c['endpoint'] . $path);
    $fh = null;
    if ($method === 'PUT' && $file !== null) {
        $fh = fopen($file, 'rb');
        curl_setopt_array($ch, [CURLOPT_UPLOAD => true, CURLOPT_INFILE => $fh, CURLOPT_INFILESIZE => filesize($file)]);
        $h[] = "Content-Type: $mime";
        $h[] = 'Cache-Control: ' . ($extra['cache'] ?? 'public, max-age=31536000, immutable');
        $h[] = 'Expect:';
    } else {
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    }
    curl_setopt_array($ch, [CURLOPT_HTTPHEADER => $h, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 900, CURLOPT_CONNECTTIMEOUT => 20]);
    $body = (string)curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($code === 0) $body = curl_error($ch);
    curl_close($ch);
    if ($fh) fclose($fh);
    return [$code, $body];
}

/** Upload a local file; retries once on throttling. Returns the public URL or throws. */
function s3_put_file(string $key, string $file, string $mime): string {
    for ($try = 0; $try < 3; $try++) {
        [$code, $body] = s3_request('PUT', $key, $file, $mime);
        if ($code >= 200 && $code < 300) return s3_public_url($key);
        if ($code !== 503 && $code !== 0) break;
        sleep(1 + $try);
    }
    throw new RuntimeException("Storage upload failed ($code): " . mb_substr(strip_tags($body), 0, 200));
}
function s3_delete(string $key): bool { [$code] = s3_request('DELETE', $key); return $code >= 200 && $code < 300 || $code === 404; }

/** Write, read back over the public URL, and delete a tiny file. Used by the admin "Storage check". */
function s3_selftest(): array {
    if (!s3_configured()) return [false, 'Storage is not configured (S3_* environment variables missing).'];
    $tmp = tempnam(sys_get_temp_dir(), 'fd'); file_put_contents($tmp, 'fdglm-ok-' . time());
    $key = 'healthcheck/' . bin2hex(random_bytes(6)) . '.txt';
    try { $url = s3_put_file($key, $tmp, 'text/plain'); } catch (Throwable $e) { @unlink($tmp); return [false, $e->getMessage()]; }
    $read = @file_get_contents($url, false, stream_context_create(['http' => ['timeout' => 15]]));
    $ok = $read === file_get_contents($tmp);
    s3_delete($key); @unlink($tmp);
    return [$ok, $ok ? 'Upload, public read and delete all worked.' : 'Upload worked but the file could not be read back from ' . $url];
}

/* ---------- Storage used by the site: object storage when configured, otherwise the server's own disk ---------- */

function local_media_dir(): string { return getenv('MEDIA_DIR') ?: PUB . '/uploads'; }

/** Save a file under $key and return its public URL. */
function store_put(string $key, string $file, string $mime): string {
    if (s3_configured()) return s3_put_file($key, $file, $mime);
    $dest = local_media_dir() . '/' . $key;
    if (!is_dir(dirname($dest)) && !@mkdir(dirname($dest), 0755, true)) throw new RuntimeException('The uploads folder is not writable. Set public/uploads to permission 755.');
    if (!(is_uploaded_file($file) ? move_uploaded_file($file, $dest) : copy($file, $dest))) throw new RuntimeException('Could not save the file on the server. Check free disk space.');
    @chmod($dest, 0644);
    return '/uploads/' . $key;
}
function store_delete(?string $key): void {
    if (!$key) return;
    if (s3_configured()) { s3_delete($key); return; }
    if (!str_contains($key, '..')) @unlink(local_media_dir() . '/' . $key);
}
function store_label(): string { return s3_configured() ? 'object storage' : 'the server disk (public/uploads)'; }

function store_selftest(): array {
    if (s3_configured()) return s3_selftest();
    $f = tempnam(sys_get_temp_dir(), 'st'); file_put_contents($f, 'fdglm-ok');
    try {
        $url = store_put('gallery/.selftest.txt', $f, 'text/plain');
        $ok = @file_get_contents(local_media_dir() . '/gallery/.selftest.txt') === 'fdglm-ok';
        store_delete('gallery/.selftest.txt');
        $limit = ini_get('upload_max_filesize') . ' per file, ' . ini_get('post_max_size') . ' per request';
        $free = @disk_free_space(local_media_dir());
        return [$ok, ($ok ? 'Uploads are saved on the server.' : 'Could not read the test file back.') . " Upload limit: $limit." . ($free ? ' Free space: ' . round($free / 1073741824, 1) . ' GB.' : '')];
    } catch (Throwable $e) { return [false, $e->getMessage()]; } finally { @unlink($f); }
}
