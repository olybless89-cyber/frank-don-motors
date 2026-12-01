<?php $month = date('F Y'); $v = date('Ym') . '-' . (int)db_val("SELECT COUNT(*) FROM cars WHERE status = 'available'"); ?>
<div class="a-head"><h1>Marketing graphics</h1></div>
<div class="panel">
  <h2>Happy New Month: <?= e($month) ?></h2>
  <p class="muted">Made automatically from the official logo and cars currently in stock, with your WhatsApp numbers. They refresh every month and whenever stock or prices change.</p>
  <div class="promo-grid">
    <?php foreach (['post' => 'Instagram / Facebook post (1080 × 1350)', 'square' => 'Square post (1080 × 1080)', 'story' => 'WhatsApp status / Instagram story (1080 × 1920)'] as $f => $label): ?>
      <figure class="promo-item">
        <a href="/promo/new-month-<?= $f ?>.png?v=<?= $v ?>" target="_blank"><img src="/promo/new-month-<?= $f ?>.png?v=<?= $v ?>" alt="<?= e($label) ?>" loading="lazy"></a>
        <figcaption><span><?= e($label) ?></span><a class="btn btn-gold btn-sm" href="/promo/new-month-<?= $f ?>.png?download=1&v=<?= $v ?>">Download</a></figcaption>
      </figure>
    <?php endforeach; ?>
  </div>
</div>

<div class="panel">
  <h2>Season's Greetings: Merry Christmas &amp; a Prosperous New Year</h2>
  <p class="muted">Festive greeting with the official logo, your top car in stock and your WhatsApp numbers.</p>
  <div class="promo-grid">
    <?php foreach (['post' => 'Instagram / Facebook post (1080 × 1350)', 'square' => 'Square post (1080 × 1080)', 'story' => 'WhatsApp status / Instagram story (1080 × 1920)'] as $f => $label): ?>
      <figure class="promo-item">
        <a href="/promo/seasons-greetings-<?= $f ?>.png?v=<?= $v ?>" target="_blank"><img src="/promo/seasons-greetings-<?= $f ?>.png?v=<?= $v ?>" alt="<?= e($label) ?>" loading="lazy"></a>
        <figcaption><span><?= e($label) ?></span><a class="btn btn-gold btn-sm" href="/promo/seasons-greetings-<?= $f ?>.png?download=1&v=<?= $v ?>">Download</a></figcaption>
      </figure>
    <?php endforeach; ?>
  </div>
</div>
