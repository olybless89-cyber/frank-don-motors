<?php
$title = $title ?? 'Fran Don Global Links Motors Ltd | Foreign-used and brand new cars in Abuja';
$desc = $desc ?? "Fran Don Global Links Motors Ltd (FDGLM) sells inspected foreign-used (Tokunbo) and brand new Toyota, Lexus, Mercedes-Benz, Land Rover and Ford vehicles from our Abuja showroom, with delivery across Nigeria.";
$ogImage = base_url() . '/assets/img/og-fdglm.jpg?v=2';
$ogAlt = 'Fran Don Global Links Motors Ltd (FDGLM) logo';
$cur = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') ?: '/';
$isHome = $cur === '/';
$nav = ['/cars' => 'Cars for sale', '/gallery' => 'Gallery', '/sell' => 'Sell or swap', '/about' => 'About', '/contact' => 'Contact'];
$flash = flash();
$bodyClass = trim(($isHome ? 'is-home ' : '') . ($bodyClass ?? ''));
$org = ['@context' => 'https://schema.org', '@type' => 'AutoDealer', 'name' => 'Fran Don Global Links Motors Ltd', 'alternateName' => 'FDGLM',
  'url' => base_url(), 'telephone' => setting('phone'), 'email' => setting('email'), 'image' => base_url() . '/assets/img/og-fdglm.png', 'logo' => base_url() . '/assets/img/og-fdglm.png',
  'address' => ['@type' => 'PostalAddress', 'streetAddress' => setting('address'), 'addressLocality' => 'Abuja', 'addressRegion' => 'FCT', 'addressCountry' => 'NG'],
  'geo' => ['@type' => 'GeoCoordinates', 'latitude' => 9.0329695, 'longitude' => 7.4919634], 'hasMap' => map_directions_url(),
  'openingHours' => ['Mo-Fr 08:00-18:00', 'Sa 09:00-17:00'], 'sameAs' => array_values(array_column(social_links(), 'url'))];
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
<meta property="og:image:height" content="1200">
<meta property="og:image:alt" content="<?= e($ogAlt) ?>">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="<?= e($title) ?>">
<meta name="twitter:description" content="<?= e($desc) ?>">
<meta name="twitter:image" content="<?= e($ogImage) ?>">
<meta name="twitter:image:alt" content="<?= e($ogAlt) ?>">
<meta name="theme-color" content="#000000">
<link rel="icon" href="/assets/img/favicon-64.png?v=6" type="image/png">
<link rel="apple-touch-icon" href="/assets/img/apple-touch-icon.png?v=6">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@100..125,400..900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/style.css?v=27">
<script type="application/ld+json"><?= json_encode($org, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?= $head ?? '' ?>
</head>
<body class="<?= e($bodyClass) ?>">
<a href="#main" class="sr">Skip to content</a>
<?php $socials = social_links(); if ($socials): ?>
<div class="topbar">
  <div class="wrap topbar-in">
    <p class="topbar-note"><?= icon('pin', 15) ?><?= e(setting('showroom')) ?><span class="topbar-sep" aria-hidden="true"></span><?= icon('clock', 15) ?><?= e(str_replace(['Monday - Friday: ', 'Saturday: '], ['Mon–Fri ', 'Sat '], setting('hours_weekday'))) ?></p>
    <nav class="topbar-social" aria-label="Follow us on social media">
      <span>Follow us</span>
      <?php foreach ($socials as $k => $sl): ?>
        <a href="<?= e($sl['url']) ?>" target="_blank" rel="noopener" class="soc soc-<?= $k ?>" aria-label="FDGLM on <?= e($sl['label']) ?>" title="<?= e($sl['label']) ?>"><?= social_icon($k, 17) ?><b><?= e($sl['label']) ?></b></a>
      <?php endforeach; ?>
    </nav>
  </div>
</div>
<?php endif; ?>
<header class="header" id="top" data-header>
  <div class="wrap header-in">
    <a href="/" class="logo" aria-label="Fran Don Global Links Motors Ltd, home">
      <img class="logo-img" src="/assets/img/fdglm-logo-header.png?v=6" alt="Fran Don Global Links Motors Ltd" width="113" height="84">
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

<?php if (!str_starts_with($cur, '/contact') && !str_starts_with($cur, '/admin') && empty($noMap)) require VIEWS . '/partials/map-band.php'; ?>

<footer class="footer">
  <div class="wrap footer-top">
    <div>
      <a href="/" class="logo"><img class="logo-img footer-logo" src="/assets/img/fdglm-logo-full.png?v=6" alt="Fran Don Global Links Motors Ltd" width="150" height="127" loading="lazy"></a>
      <p>Inspected foreign-used and brand new vehicles, sold with clear paperwork from our Abuja showroom and delivered anywhere in Nigeria.</p>
      <div class="socials">
        <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 16) ?>WhatsApp</a>
        <?php foreach (social_links() as $k => $sl): ?>
          <a href="<?= e($sl['url']) ?>" target="_blank" rel="noopener"><?= social_icon($k, 16) ?><?= e($sl['label']) ?></a>
        <?php endforeach; ?>
      </div>
    </div>
    <div>
      <h4>Shop</h4>
      <a href="/cars">All cars</a><a href="/cars?category=SUV">SUVs</a><a href="/cars?category=Sedan">Sedans</a><a href="/cars?category=Luxury">Luxury</a><a href="/cars?category=Commercial">Pickups and commercial</a><a href="/saved">Saved cars</a>
    </div>
    <div>
      <h4>Company</h4>
      <a href="/about">About us</a><a href="/gallery">Gallery</a><a href="/sell">Sell or swap your car</a><a href="/contact#inspection">Book an inspection</a><a href="/contact">Contact</a>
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

<script src="/assets/js/app.js?v=23"></script>
</body>
</html>
