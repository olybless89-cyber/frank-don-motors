<?php
$title = $title ?? 'Fran Don Global Links Motors Ltd | Foreign-used and brand new cars in Lagos';
$desc = $desc ?? "Fran Don Global Links Motors Ltd (FDGLM) sells inspected foreign-used (Tokunbo) and brand new Toyota, Lexus, Mercedes-Benz, Land Rover and Ford vehicles from our Lekki showroom, with delivery across Nigeria.";
$ogImage = $ogImage ?? base_url() . '/og/default.jpg';
$ogAlt = $ogAlt ?? 'Fran Don Global Links Motors Ltd: trusted cars, honest deals, across Nigeria';
$cur = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') ?: '/';
$isHome = $cur === '/';
$nav = ['/cars' => 'Cars for sale', '/sell' => 'Sell or swap', '/about' => 'About', '/contact' => 'Contact'];
$flash = flash();
$bodyClass = trim(($isHome ? 'is-home ' : '') . ($bodyClass ?? ''));
$org = ['@context' => 'https://schema.org', '@type' => 'AutoDealer', 'name' => 'Fran Don Global Links Motors Ltd', 'alternateName' => 'FDGLM',
  'url' => base_url(), 'telephone' => setting('phone'), 'email' => setting('email'), 'image' => base_url() . '/og/default.jpg', 'logo' => base_url() . '/assets/img/fdglm-logo-horizontal-on-white.png',
  'address' => ['@type' => 'PostalAddress', 'streetAddress' => setting('address'), 'addressLocality' => 'Lagos', 'addressCountry' => 'NG'],
  'openingHours' => ['Mo-Fr 08:00-18:00', 'Sa 09:00-17:00']];
?><!doctype html>
<html lang="en-NG">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<link rel="canonical" href="<?= e(base_url() . $cur) ?>">
<meta property="og:type" content="<?= e($ogType ?? 'website') ?>">
<meta property="og:site_name" content="Fran Don Global Links Motors Ltd">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:url" content="<?= e(base_url() . ($_SERVER['REQUEST_URI'] ?? '/')) ?>">
<meta property="og:locale" content="en_NG">
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta property="og:image:secure_url" content="<?= e($ogImage) ?>">
<meta property="og:image:type" content="image/jpeg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="<?= e($ogAlt) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($title) ?>">
<meta name="twitter:description" content="<?= e($desc) ?>">
<meta name="twitter:image" content="<?= e($ogImage) ?>">
<meta name="twitter:image:alt" content="<?= e($ogAlt) ?>">
<meta name="theme-color" content="#0E4A38">
<link rel="icon" href="/assets/img/favicon.svg?v=2" type="image/svg+xml">
<link rel="apple-touch-icon" href="/assets/img/apple-touch-icon.png?v=2">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@100..125,400..900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/style.css?v=13">
<script type="application/ld+json"><?= json_encode($org, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?= $head ?? '' ?>
</head>
<body class="<?= e($bodyClass) ?>">
<a href="#main" class="sr">Skip to content</a>
<header class="header" id="top" data-header>
  <div class="wrap header-in">
    <a href="/" class="logo" aria-label="Fran Don Global Links Motors Ltd, home">
      <img class="logo-img logo-on-light" src="/assets/img/fdglm-logo-horizontal.svg?v=2" alt="Fran Don Global Links Motors Ltd" width="200" height="40">
      <img class="logo-img logo-on-dark" src="/assets/img/fdglm-logo-horizontal-white.svg?v=2" alt="" width="200" height="40" aria-hidden="true">
    </a>
    <nav class="nav" id="nav" aria-label="Main">
      <?php foreach ($nav as $href => $label): ?>
        <a href="<?= $href ?>" class="<?= str_starts_with($cur, $href) ? 'active' : '' ?>"><?= $label ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="header-actions">
      <a class="header-call" href="<?= e(tel(setting('phone'))) ?>"><?= icon('phone', 17) ?><?= e(setting('phone')) ?></a>
      <a href="/saved" class="icon-btn" aria-label="Saved cars"><?= icon('heart', 19) ?><span class="saved-count" data-saved-count></span></a>
      <button class="menu-btn" aria-label="Open menu" aria-controls="nav" onclick="document.body.classList.toggle('nav-open')"><?= icon('menu', 20) ?></button>
    </div>
  </div>
</header>

<main id="main">
<?php if ($flash): ?>
  <div class="wrap"><div class="alert alert-<?= e($flash[1]) ?>" id="sent" role="status"><?= icon($flash[1] === 'ok' ? 'check' : 'close', 18) ?><?= e($flash[0]) ?></div></div>
<?php endif; ?>
<?= $content ?>
</main>

<footer class="footer">
  <div class="wrap footer-top">
    <div>
      <a href="/" class="logo"><img class="logo-img footer-logo" src="/assets/img/fdglm-logo-horizontal-white.svg?v=2" alt="Fran Don Global Links Motors Ltd" width="260" height="52" loading="lazy"></a>
      <p>Inspected foreign-used and brand new vehicles, sold with clear paperwork from our Lekki showroom and delivered anywhere in Nigeria.</p>
      <div class="socials">
        <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 16) ?>WhatsApp</a>
        <?php foreach (['instagram' => 'Instagram', 'facebook' => 'Facebook', 'twitter' => 'X', 'tiktok' => 'TikTok'] as $k => $l): if (setting($k)): ?>
          <a href="<?= e(setting($k)) ?>" target="_blank" rel="noopener"><?= $l ?></a>
        <?php endif; endforeach; ?>
      </div>
    </div>
    <div>
      <h4>Shop</h4>
      <a href="/cars">All cars</a><a href="/cars?category=SUV">SUVs</a><a href="/cars?category=Sedan">Sedans</a><a href="/cars?category=Luxury">Luxury</a><a href="/cars?category=Commercial">Pickups and commercial</a><a href="/saved">Saved cars</a>
    </div>
    <div>
      <h4>Company</h4>
      <a href="/about">About us</a><a href="/sell">Sell or swap your car</a><a href="/contact#inspection">Book an inspection</a><a href="/contact">Contact</a>
    </div>
    <div>
      <h4>Showroom</h4>
      <p><?= icon('pin', 17) ?><span><?= e(setting('address')) ?></span></p>
      <p><?= icon('phone', 17) ?><a href="<?= e(tel(setting('phone'))) ?>"><?= e(setting('phone')) ?></a></p>
      <p><?= icon('mail', 17) ?><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></p>
      <p><?= icon('clock', 17) ?><span>Mon to Fri 8am to 6pm, Sat 9am to 5pm</span></p>
    </div>
  </div>
  <div class="wrap footer-bottom">
    <span>© <?= date('Y') ?> Fran Don Global Links Motors Ltd. All rights reserved.</span>
    <nav><a href="/privacy">Privacy policy</a><a href="/terms">Terms of service</a></nav>
    <span class="dwo">Powered by <a href="https://digitalweboracleict.com" target="_blank" rel="noopener">DWO</a></span>
  </div>
</footer>

<a class="wa-float" href="<?= e(wa_link('Hello! I am interested in your cars at FDGLM.')) ?>" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp"><?= icon('whatsapp', 30) ?></a>

<nav class="mobile-tabs" aria-label="Quick links">
  <a href="/cars"><?= icon('car', 22) ?><span>Cars</span></a>
  <a href="/saved"><?= icon('heart', 22) ?><span>Saved</span></a>
  <a href="/contact"><?= icon('chat', 22) ?><span>Enquire</span></a>
  <a href="<?= e(tel(setting('phone'))) ?>"><?= icon('phone', 22) ?><span>Call</span></a>
</nav>

<script src="/assets/js/app.js?v=10"></script>
</body>
</html>
