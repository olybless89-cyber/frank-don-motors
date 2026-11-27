<?php $flash = flash(); ?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<title>Admin Login | FDGLM</title>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@100..125,400..900&display=swap" rel="stylesheet">
<link rel="icon" href="/assets/img/favicon.svg?v=3"><link rel="stylesheet" href="/assets/css/style.css?v=10"><link rel="stylesheet" href="/assets/css/admin.css?v=10">
</head><body class="login-page">
<form method="post" class="login-card form">
  <a href="/" class="logo"><img src="/assets/img/fdglm-logo-horizontal.svg?v=3" alt="Fran Don Global Links Motors Ltd" style="height:48px;width:auto"></a>
  <?php if ($flash): ?><div class="alert alert-<?= e($flash[1]) ?>"><?= e($flash[0]) ?></div><?php endif; ?>
  <?= csrf_field() ?>
  <label>Email<input name="email" type="email" required autofocus></label>
  <label>Password<input name="password" type="password" required></label>
  <button class="btn btn-gold btn-block">Sign In</button>
</form>
</body></html>
