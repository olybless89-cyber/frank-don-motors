<?php $cur = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/'); $flash = flash();
$newCount = (int)db_val("SELECT COUNT(*) FROM enquiries WHERE status = 'new'"); ?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<title>FDGLM Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@100..125,400..900&display=swap" rel="stylesheet">
<link rel="icon" href="/assets/img/favicon-64.png?v=6"><link rel="stylesheet" href="/assets/css/style.css?v=21"><link rel="stylesheet" href="/assets/css/admin.css?v=21">
</head><body class="admin">
<aside class="a-side">
  <a href="/admin" class="logo"><img src="/assets/img/fdglm-logo-header.png?v=6" alt="Fran Don Global Links Motors Ltd" style="height:96px;width:auto"></a>
  <nav>
    <a href="/admin" class="<?= $cur === '/admin' ? 'active' : '' ?>"><?= icon('eye',18) ?>Dashboard</a>
    <a href="/admin/cars" class="<?= str_starts_with($cur, '/admin/cars') ? 'active' : '' ?>"><?= icon('car',18) ?>Cars</a>
    <a href="/admin/cars/new"><?= icon('tag',18) ?>Add a car</a>
    <a href="/admin/enquiries" class="<?= str_starts_with($cur, '/admin/enquiries') ? 'active' : '' ?>"><?= icon('chat',18) ?>Enquiries <?php if ($newCount): ?><b class="pill"><?= $newCount ?></b><?php endif; ?></a>
    <a href="/admin/gallery" class="<?= str_starts_with($cur, '/admin/gallery') ? 'active' : '' ?>"><?= icon('camera',18) ?>Gallery</a>
    <a href="/admin/marketing" class="<?= $cur === '/admin/marketing' ? 'active' : '' ?>"><?= icon('award',18) ?>Marketing graphics</a>
    <a href="/admin/settings" class="<?= $cur === '/admin/settings' ? 'active' : '' ?>"><?= icon('gear',18) ?>Settings</a>
    <a href="/" target="_blank"><?= icon('expand',18) ?>View website</a>
    <a href="/admin/logout"><?= icon('close',18) ?>Log out</a>
  </nav>
</aside>
<div class="a-main">
  <?php if ($flash): ?><div class="alert alert-<?= e($flash[1]) ?>"><?= e($flash[0]) ?></div><?php endif; ?>
  <?= $content ?>
</div>
</body></html>
