<?php
$title = $title ?? 'FDGLM - Fran Don Global Links Motors Ltd | Premium Car Sales in Nigeria';
$desc = $desc ?? "Nigeria's trusted car dealership. Foreign-used (Tokunbo) and brand new Toyota, Lexus, Mercedes-Benz, Land Rover, Ford and more at competitive prices.";
$ogImage = $ogImage ?? (str_starts_with(setting('hero'), 'http') ? setting('hero') : base_url() . setting('hero'));
$cur = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') ?: '/';
$nav = ['/' => 'Home', '/cars' => 'Browse Cars', '/sell' => 'Sell / Swap', '/about' => 'About', '/contact' => 'Contact'];
$flash = flash();
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<meta name="keywords" content="cars for sale Nigeria, foreign used cars, tokunbo cars, car dealership Lagos, buy cars Nigeria, FDGLM">
<link rel="canonical" href="<?= e(base_url() . $cur) ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Fran Don Global Links Motors Ltd">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:site" content="@FDGLM">
<meta name="theme-color" content="#0b0f17">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/style.css?v=3">
<?= $head ?? '' ?>
</head>
<body>
<div class="topbar">
  <div class="wrap topbar-in">
    <span>📍 <?= e(setting('address')) ?></span>
    <span class="hide-sm">🕗 Mon – Sat, 8AM – 6PM</span>
    <a href="<?= e(tel(setting('phone'))) ?>">📞 <?= e(setting('phone')) ?></a>
  </div>
</div>
<header class="header" id="top">
  <div class="wrap header-in">
    <a href="/" class="logo" aria-label="FDGLM home">
      <span class="logo-mark">FD</span>
      <span class="logo-text"><strong>FDGLM</strong><small>Fran Don Global Links Motors Ltd</small></span>
    </a>
    <nav class="nav" id="nav">
      <?php foreach ($nav as $href => $label): ?>
        <a href="<?= $href ?>" class="<?= ($cur === $href || ($href !== '/' && str_starts_with($cur, $href))) ? 'active' : '' ?>"><?= $label ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="header-actions">
      <a href="/saved" class="icon-btn" title="Saved cars" aria-label="Saved cars">♡<span class="saved-count" data-saved-count></span></a>
      <a href="<?= e(wa_link('Hello! I am interested in your cars at FDGLM.')) ?>" target="_blank" rel="noopener" class="btn btn-gold btn-sm hide-sm">WhatsApp Us</a>
      <button class="menu-btn" aria-label="Menu" onclick="document.body.classList.toggle('nav-open')">☰</button>
    </div>
  </div>
</header>

<?php if ($flash): ?>
  <div class="wrap"><div class="alert alert-<?= e($flash[1]) ?>" id="sent"><?= e($flash[0]) ?></div></div>
<?php endif; ?>

<main><?= $content ?></main>

<footer class="footer">
  <div class="wrap footer-grid">
    <div>
      <a href="/" class="logo logo-light"><span class="logo-mark">FD</span><span class="logo-text"><strong>FDGLM</strong><small>Fran Don Global Links Motors Ltd</small></span></a>
      <p class="muted">Fran Don Global Links Motors Ltd — your trusted partner for quality foreign-used and brand new vehicles in Nigeria.</p>
      <div class="socials">
        <?php foreach (['instagram' => 'IG', 'facebook' => 'FB', 'twitter' => 'X', 'tiktok' => 'TT'] as $k => $l): if (setting($k)): ?>
          <a href="<?= e(setting($k)) ?>" target="_blank" rel="noopener"><?= $l ?></a>
        <?php endif; endforeach; ?>
        <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener">WA</a>
      </div>
    </div>
    <div>
      <h4>Quick Links</h4>
      <a href="/cars">Browse Cars</a><a href="/saved">Saved Cars</a><a href="/sell">Sell or Swap Your Car</a><a href="/about">About Us</a><a href="/contact">Contact Us</a>
    </div>
    <div>
      <h4>Categories</h4>
      <a href="/cars?category=Sedan">Sedans</a><a href="/cars?category=SUV">SUVs</a><a href="/cars?category=Luxury">Luxury Cars</a>
      <a href="/cars?category=Commercial">Commercial</a><a href="/cars?condition=Foreign-Used">Foreign-Used</a><a href="/cars?condition=Brand+New">Brand New</a>
    </div>
    <div>
      <h4>Contact Us</h4>
      <p>📍 <?= e(setting('address')) ?></p>
      <p>📞 <a href="<?= e(tel(setting('phone'))) ?>"><?= e(setting('phone')) ?></a></p>
      <p>✉️ <a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></p>
      <p>🕗 Mon - Sat: 8AM - 6PM</p>
    </div>
  </div>
  <div class="wrap footer-bottom">
    <span>© <?= date('Y') ?> Fran Don Global Links Motors Ltd. All rights reserved.</span>
    <span><a href="/privacy">Privacy Policy</a> · <a href="/terms">Terms of Service</a></span>
    <span>Powered by <a href="https://digitalweboracleict.com" target="_blank" rel="noopener">DWO</a></span>
  </div>
</footer>

<a class="wa-float" href="<?= e(wa_link('Hello! I am interested in your cars at FDGLM.')) ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
  <svg viewBox="0 0 32 32" width="28" height="28" fill="#fff"><path d="M16 3C9 3 3.3 8.6 3.3 15.6c0 2.2.6 4.4 1.7 6.3L3 29l7.3-1.9c1.8 1 3.8 1.5 5.8 1.5 7 0 12.7-5.6 12.7-12.6S23 3 16 3zm0 23.1c-1.9 0-3.7-.5-5.3-1.5l-.4-.2-4.3 1.1 1.2-4.2-.3-.4c-1.1-1.7-1.6-3.6-1.6-5.5 0-5.8 4.8-10.5 10.7-10.5s10.6 4.7 10.6 10.5-4.7 10.7-10.6 10.7zm5.8-7.9c-.3-.2-1.9-.9-2.2-1s-.5-.2-.7.2-.8 1-1 1.2-.4.2-.7.1c-.3-.2-1.3-.5-2.5-1.5-.9-.8-1.6-1.9-1.7-2.2s0-.5.1-.6l.5-.6c.2-.2.2-.3.3-.6.1-.2 0-.4 0-.6l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4s-1.2 1.1-1.2 2.7 1.2 3.1 1.4 3.4c.2.2 2.4 3.6 5.7 5 .8.3 1.4.5 1.9.7.8.2 1.5.2 2.1.1.6-.1 1.9-.8 2.2-1.5s.3-1.4.2-1.5c-.1-.2-.3-.3-.6-.4z"/></svg>
</a>

<nav class="mobile-tabs">
  <a href="/cars">🚗<span>Cars</span></a>
  <a href="/saved">♡<span>Saved</span></a>
  <a href="/contact">✉️<span>Enquiries</span></a>
  <a href="<?= e(tel(setting('phone'))) ?>">📞<span>Call</span></a>
</nav>

<script src="/assets/js/app.js?v=3"></script>
</body>
</html>
