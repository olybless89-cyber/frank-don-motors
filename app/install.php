<?php
/** One-time cPanel installer: connects the database, writes config.php, loads the starting stock and creates the admin login. */
declare(strict_types=1);

function install_needed(): bool {
    return !is_file(ROOT . '/config.php') && !getenv('DATABASE_URL') && PHP_SAPI !== 'cli-server' && !is_file(ROOT . '/data/fdglm.sqlite');
}

function install_checks(): array {
    $w = fn($d) => (is_dir($d) || @mkdir($d, 0755, true)) && is_writable($d);
    return [
        ['PHP 8.1 or newer', version_compare(PHP_VERSION, '8.1', '>='), 'You have PHP ' . PHP_VERSION . '. In cPanel › Select PHP Version (or MultiPHP Manager) choose 8.1 or newer.'],
        ['MySQL support (pdo_mysql)', extension_loaded('pdo_mysql'), 'Enable the pdo_mysql extension in cPanel › Select PHP Version › Extensions.'],
        ['Image support (GD)', extension_loaded('gd'), 'Enable the gd extension in cPanel › Select PHP Version › Extensions.'],
        ['File type detection (fileinfo)', extension_loaded('fileinfo'), 'Enable the fileinfo extension in cPanel › Select PHP Version › Extensions.'],
        ['Site folder is writable', is_writable(ROOT), 'Set the site folder permission to 755.'],
        ['Uploads folder is writable', $w(PUB . '/uploads'), 'Set public/uploads permission to 755.'],
    ];
}

function install_fetch_seed_images(int $budget = 60): void {
    $data = require ROOT . '/app/seed.php';
    $dir = PUB . '/uploads/seed';
    if (!is_dir($dir)) @mkdir($dir, 0755, true);
    $urls = [$data['hero']];
    foreach ($data['cars'] as $c) foreach ($c['images'] as $u) $urls[] = $u;
    $ctx = stream_context_create(['http' => ['timeout' => 15, 'user_agent' => 'Mozilla/5.0 FDGLM-install', 'follow_location' => 1]]);
    $until = time() + $budget;
    foreach ($urls as $u) {
        if (time() > $until) break;
        $dest = $dir . '/' . seed_filename($u);
        if (is_file($dest) && filesize($dest) > 1000) continue;
        $bin = @file_get_contents($u, false, $ctx);
        if ($bin !== false && strlen($bin) > 1000) @file_put_contents($dest, $bin);
    }
}

function install_run(): void {
    @set_time_limit(300);
    $err = null;
    $v = ['host' => 'localhost', 'name' => '', 'user' => '', 'pass' => '', 'email' => 'admin@fdglm.com', 'engine' => 'mysql'];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        check_csrf();
        foreach ($v as $k => $_) $v[$k] = trim((string)($_POST[$k] ?? $v[$k]));
        $v['pass'] = (string)($_POST['pass'] ?? '');
        $adminPass = (string)($_POST['admin_pass'] ?? '');
        try {
            if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Enter a valid admin email.');
            if (strlen($adminPass) < 8) throw new RuntimeException('The admin password must be at least 8 characters.');
            if ($v['engine'] === 'sqlite') {
                $cfg = ['DATA_DIR' => ROOT . '/data'];
            } else {
                if ($v['name'] === '' || $v['user'] === '') throw new RuntimeException('Enter the database name and database user from cPanel › MySQL Databases.');
                try {
                    new PDO("mysql:host={$v['host']};dbname={$v['name']};charset=utf8mb4", $v['user'], $v['pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 10]);
                } catch (PDOException $e) {
                    throw new RuntimeException("Couldn't connect to the database. Check the name, user and password, and that the user is added to the database with ALL PRIVILEGES. (" . $e->getMessage() . ')');
                }
                $cfg = ['DATABASE_URL' => 'mysql://' . rawurlencode($v['user']) . ':' . rawurlencode($v['pass']) . '@' . $v['host'] . '/' . rawurlencode($v['name'])];
            }
            install_fetch_seed_images();
            foreach ($cfg as $k => $val) putenv("$k=$val");
            putenv('ADMIN_EMAIL=' . strtolower($v['email']));
            putenv('ADMIN_PASSWORD=' . $adminPass);
            db(); // creates the tables, loads the cars and creates the admin
            $php = "<?php\n// Written by the installer on " . date('Y-m-d H:i') . ". Keep this file private.\nreturn " . var_export($cfg, true) . ";\n";
            if (@file_put_contents(ROOT . '/config.php', $php) === false) throw new RuntimeException('Could not write config.php. Set the site folder permission to 755 and try again.');
            @chmod(ROOT . '/config.php', 0640);
            putenv('ADMIN_PASSWORD');
            flash('Setup complete. Sign in with the admin email and password you just chose.');
            redirect('/admin/login');
        } catch (Throwable $e) { $err = $e->getMessage(); }
    }
    $checks = install_checks();
    $blocked = (bool)array_filter($checks, fn($c) => !$c[1] && !str_starts_with($c[0], 'MySQL'));
    header('Content-Type: text/html; charset=utf-8');
    ?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex"><title>Set up FDGLM website</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#000;color:#e8e4da;font:16px/1.55 system-ui,-apple-system,Segoe UI,sans-serif;padding:32px 16px}
main{max-width:620px;margin:0 auto}img{display:block;height:84px;margin:0 auto 18px}h1{font-size:26px;margin:0 0 6px;color:#f2c14e;text-align:center}
p.lead{text-align:center;color:#a9a397;margin:0 0 26px}section{background:#111;border:1px solid #2b261b;border-radius:14px;padding:22px;margin-bottom:18px}
h2{font-size:17px;margin:0 0 14px;color:#f2c14e}label{display:block;font-size:14px;color:#c9c3b6;margin:0 0 12px}
input,select{display:block;width:100%;margin-top:5px;padding:11px 12px;border-radius:9px;border:1px solid #3a3326;background:#0a0a0a;color:#fff;font-size:16px}
input:focus,select:focus{outline:2px solid #d4a531;border-color:transparent}.two{display:grid;grid-template-columns:1fr 1fr;gap:12px}
@media(max-width:560px){.two{grid-template-columns:1fr}}ul{list-style:none;margin:0;padding:0}li{padding:7px 0;border-bottom:1px solid #1f1b13;font-size:15px}
li:last-child{border:0}.ok{color:#7bd389}.bad{color:#ff8a7a}li small{display:block;color:#a9a397}.err{background:#2a0f0c;border:1px solid #7a2a20;color:#ffb3a8;padding:12px 14px;border-radius:10px;margin-bottom:18px}
button{width:100%;padding:14px;border:0;border-radius:10px;background:linear-gradient(#f2c14e,#c8951f);color:#111;font-weight:700;font-size:17px;cursor:pointer}
button:disabled{opacity:.5;cursor:not-allowed}.hint{font-size:13px;color:#8f897c;margin-top:-4px}#mysql[hidden]{display:none}
</style></head><body><main>
<img src="/assets/img/fdglm-logo-header.png?v=6" alt="Fran Don Global Links Motors Ltd">
<h1>Set up the website</h1><p class="lead">This runs once. It connects the database, loads the cars and creates your admin login.</p>
<?php if ($err): ?><div class="err"><?= e($err) ?></div><?php endif; ?>
<section><h2>Server check</h2><ul>
<?php foreach ($checks as [$label, $ok, $fix]): ?><li class="<?= $ok ? 'ok' : 'bad' ?>"><?= $ok ? '✓' : '✗' ?> <?= e($label) ?><?php if (!$ok): ?><small><?= e($fix) ?></small><?php endif; ?></li><?php endforeach; ?>
</ul></section>
<form method="post"><?= csrf_field() ?>
<section><h2>Database</h2>
<label>Database type<select name="engine" id="engine">
<option value="mysql" <?= $v['engine'] === 'mysql' ? 'selected' : '' ?>>MySQL (recommended)</option>
<option value="sqlite" <?= $v['engine'] === 'sqlite' ? 'selected' : '' ?>>Built-in file database (no setup needed)</option></select></label>
<div id="mysql">
<p class="hint">Create these in cPanel › MySQL Database Wizard, and give the user ALL PRIVILEGES.</p>
<div class="two"><label>Database name<input name="name" value="<?= e($v['name']) ?>" placeholder="cpaneluser_fdglm" autocomplete="off"></label>
<label>Database user<input name="user" value="<?= e($v['user']) ?>" placeholder="cpaneluser_fdglm" autocomplete="off"></label></div>
<div class="two"><label>Database password<input name="pass" type="password" autocomplete="new-password"></label>
<label>Database host<input name="host" value="<?= e($v['host']) ?>"></label></div>
</div></section>
<section><h2>Admin login</h2>
<div class="two"><label>Admin email<input name="email" type="email" value="<?= e($v['email']) ?>" required></label>
<label>Admin password<input name="admin_pass" type="password" minlength="8" autocomplete="new-password" required></label></div>
<p class="hint">At least 8 characters. You can change it later in Admin › Settings.</p></section>
<button <?= $blocked ? 'disabled' : '' ?>>Install website</button>
</form>
<script>const s=document.getElementById('engine'),m=document.getElementById('mysql');const t=()=>m.hidden=s.value!=='mysql';s.onchange=t;t();</script>
</main></body></html><?php
    exit;
}
