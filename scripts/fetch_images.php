<?php
// Downloads the original listing photos into public/uploads/seed at build time.
// Never fails the build: any photo that can't be fetched falls back to its remote URL.
define('ROOT', dirname(__DIR__));
define('PUB', ROOT . '/public');
require ROOT . '/app/db.php'; // for seed_filename()
$data = require ROOT . '/app/seed.php';

$dir = PUB . '/uploads/seed';
if (!is_dir($dir)) mkdir($dir, 0775, true);
$urls = [$data['hero']];
foreach ($data['cars'] as $c) foreach ($c['images'] as $u) $urls[] = $u;

$ctx = stream_context_create(['http' => ['timeout' => 30, 'user_agent' => 'Mozilla/5.0 FDGLM-build', 'follow_location' => 1]]);
$ok = 0;
foreach ($urls as $u) {
    $dest = $dir . '/' . seed_filename($u);
    if (is_file($dest) && filesize($dest) > 1000) { $ok++; continue; }
    $bin = @file_get_contents($u, false, $ctx);
    if ($bin !== false && strlen($bin) > 1000) { file_put_contents($dest, $bin); $ok++; echo "✓ $u\n"; }
    else echo "✗ $u (will use remote URL)\n";
}
echo "Fetched $ok/" . count($urls) . " images\n";
