<?php $cur = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/'); $flash = flash();
$newCount = (int)db_val("SELECT COUNT(*) FROM enquiries WHERE status = 'new'"); ?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<title>FDGLM Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="icon" href="/assets/img/favicon.svg"><link rel="stylesheet" href="/assets/css/style.css?v=3"><link rel="stylesheet" href="/assets/css/admin.css?v=3">
</head><body class="admin">
<aside class="a-side">
  <a href="/admin" class="logo logo-light"><span class="logo-mark">FD</span><span class="logo-text"><strong>FDGLM</strong><small>Admin Panel</small></span></a>
  <nav>
    <a href="/admin" class="<?= $cur === '/admin' ? 'active' : '' ?>">📊 Dashboard</a>
    <a href="/admin/cars" class="<?= str_starts_with($cur, '/admin/cars') ? 'active' : '' ?>">🚗 Cars</a>
    <a href="/admin/cars/new">➕ Add Car</a>
    <a href="/admin/enquiries" class="<?= str_starts_with($cur, '/admin/enquiries') ? 'active' : '' ?>">✉️ Enquiries <?php if ($newCount): ?><b class="pill"><?= $newCount ?></b><?php endif; ?></a>
    <a href="/admin/settings" class="<?= $cur === '/admin/settings' ? 'active' : '' ?>">⚙️ Settings</a>
    <a href="/" target="_blank">🌐 View Website</a>
    <a href="/admin/logout">🚪 Logout</a>
  </nav>
</aside>
<div class="a-main">
  <?php if ($flash): ?><div class="alert alert-<?= e($flash[1]) ?>"><?= e($flash[0]) ?></div><?php endif; ?>
  <?= $content ?>
</div>
</body></html>
