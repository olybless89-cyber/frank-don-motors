<?php
$title = $car['title'] . ' for sale — ' . naira($car['price']) . ' | FDGLM';
$desc = mb_substr($car['year'] . ' ' . $car['title'] . ', ' . $car['condition'] . ', ' . $car['mileage'] . '. ' . $car['description'], 0, 300);
$srcs = array_map('img_src', $images) ?: ['/assets/img/placeholder.svg'];
$ogImage = str_starts_with($srcs[0], 'http') ? $srcs[0] : base_url() . $srcs[0];
$url = base_url() . '/cars/' . $car['slug'];
$waText = "Hello FDGLM, I'm interested in the {$car['title']} (" . naira($car['price']) . "). Is it still available?\n$url";
$ld = ['@context' => 'https://schema.org', '@type' => 'Car', 'name' => $car['title'], 'brand' => ['@type' => 'Brand', 'name' => $car['brand']],
  'vehicleModelDate' => (string)$car['year'], 'color' => $car['color'], 'fuelType' => $car['fuel'], 'vehicleTransmission' => $car['transmission'],
  'image' => array_map(fn($s) => str_starts_with($s, 'http') ? $s : base_url() . $s, $srcs), 'description' => $car['description'],
  'offers' => ['@type' => 'Offer', 'price' => (int)$car['price'], 'priceCurrency' => 'NGN', 'availability' => $car['status'] === 'sold' ? 'https://schema.org/SoldOut' : 'https://schema.org/InStock', 'url' => $url]];
$head = '<script type="application/ld+json">' . json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
?>
<section class="section pt-sm">
  <div class="wrap">
    <nav class="crumbs"><a href="/">Home</a> / <a href="/cars">Cars</a> / <a href="/cars?category=<?= urlencode($car['category']) ?>"><?= e($car['category']) ?></a> / <span><?= e($car['title']) ?></span></nav>
    <div class="detail">
      <div>
        <div class="gallery" data-gallery='<?= e(json_encode($srcs)) ?>'>
          <div class="gallery-main">
            <img src="<?= e($srcs[0]) ?>" alt="<?= e($car['title']) ?>" data-main>
            <?php if (count($srcs) > 1): ?>
              <button class="g-nav g-prev" data-prev aria-label="Previous photo">‹</button><button class="g-nav g-next" data-next aria-label="Next photo">›</button>
            <?php endif; ?>
            <span class="g-count"><span data-idx>1</span> / <?= count($srcs) ?></span>
            <button class="g-zoom" data-zoom aria-label="View full screen">⤢</button>
          </div>
          <?php if (count($srcs) > 1): ?>
            <div class="thumbs"><?php foreach ($srcs as $i => $s): ?><button data-thumb="<?= $i ?>" class="<?= $i ? '' : 'active' ?>"><img src="<?= e($s) ?>" alt="Photo <?= $i + 1 ?>" loading="lazy"></button><?php endforeach; ?></div>
          <?php endif; ?>
        </div>

        <div class="panel">
          <h2>Vehicle Details</h2>
          <dl class="spec-table">
            <div><dt>Brand</dt><dd><?= e($car['brand']) ?></dd></div>
            <div><dt>Year</dt><dd><?= e($car['year']) ?></dd></div>
            <div><dt>Condition</dt><dd><?= e($car['condition']) ?></dd></div>
            <div><dt>Category</dt><dd><?= e($car['category']) ?></dd></div>
            <div><dt>Engine</dt><dd><?= e($car['engine']) ?></dd></div>
            <div><dt>Mileage</dt><dd><?= e($car['mileage']) ?></dd></div>
            <div><dt>Fuel Type</dt><dd><?= e($car['fuel']) ?></dd></div>
            <div><dt>Transmission</dt><dd><?= e($car['transmission']) ?></dd></div>
            <div><dt>Color</dt><dd><?= e($car['color']) ?></dd></div>
          </dl>
          <h2>Description</h2>
          <p class="desc"><?= nl2br(e($car['description'])) ?></p>
        </div>

        <div class="panel" id="estimate">
          <h2>Payment Estimator</h2>
          <p class="muted">Planning to spread payment? Get a rough monthly figure. Ask us about available payment plans.</p>
          <div class="calc" data-calc data-price="<?= (int)$car['price'] ?>">
            <label>Down payment <output data-down-out></output><input type="range" min="10" max="90" step="5" value="40" data-down></label>
            <label>Duration <output data-months-out></output><input type="range" min="3" max="24" step="3" value="12" data-months></label>
            <div class="calc-result"><span>Estimated monthly</span><strong data-monthly></strong><small>Indicative only, before any interest or fees.</small></div>
          </div>
        </div>
      </div>

      <aside class="detail-side">
        <div class="panel sticky">
          <div class="card-tags static">
            <?php if ($car['status'] === 'sold'): ?><span class="tag tag-dark">Sold</span><?php elseif ($car['status'] === 'reserved'): ?><span class="tag tag-dark">Reserved</span><?php endif; ?>
            <?php if ($car['badge']): ?><span class="tag tag-red"><?= e($car['badge']) ?></span><?php endif; ?>
            <span class="tag"><?= e($car['condition']) ?></span>
          </div>
          <h1 class="detail-title"><?= e($car['title']) ?></h1>
          <div class="price big"><?= naira($car['price']) ?></div>
          <div class="quick-specs">
            <div><small>Year</small><b><?= e($car['year']) ?></b></div>
            <div><small>Fuel</small><b><?= e($car['fuel']) ?></b></div>
            <div><small>Gearbox</small><b><?= e($car['transmission']) ?></b></div>
            <div><small>Mileage</small><b><?= e($car['mileage']) ?></b></div>
          </div>
          <p class="muted">📍 Located at <?= e($car['location'] ?: setting('showroom')) ?></p>
          <div class="stack">
            <a href="<?= e(wa_link($waText)) ?>" target="_blank" rel="noopener" class="btn btn-wa btn-block">💬 Enquire on WhatsApp</a>
            <a href="<?= e(tel(setting('phone'))) ?>" class="btn btn-dark btn-block">📞 Call Now</a>
            <a href="#book" class="btn btn-outline btn-block">📅 Book Inspection</a>
          </div>
          <div class="side-actions">
            <button class="link-btn" data-save="<?= (int)$car['id'] ?>" data-save-label>♡ Save</button>
            <button class="link-btn" data-share data-title="<?= e($car['title']) ?>">↗ Share</button>
          </div>
        </div>

        <div class="panel" id="book">
          <h2>Book an Inspection</h2>
          <form method="post" action="/enquire" class="form">
            <?= csrf_field() ?>
            <input type="hidden" name="type" value="inspection"><input type="hidden" name="car_id" value="<?= (int)$car['id'] ?>">
            <input type="hidden" name="subject" value="Inspection: <?= e($car['title']) ?>"><input type="hidden" name="back" value="/cars/<?= e($car['slug']) ?>">
            <input class="hp" name="website" tabindex="-1" autocomplete="off">
            <label>Full name *<input name="name" required></label>
            <label>Phone *<input name="phone" type="tel" required></label>
            <label>Email<input name="email" type="email"></label>
            <div class="two">
              <label>Preferred date<input name="date" type="date" min="<?= date('Y-m-d') ?>"></label>
              <label>Time<select name="time"><option>Morning</option><option>Afternoon</option><option>Evening</option></select></label>
            </div>
            <label>Note<textarea name="message" rows="3" placeholder="Any questions about this car?"></textarea></label>
            <button class="btn btn-gold btn-block">Request Inspection</button>
          </form>
        </div>
      </aside>
    </div>

    <?php if ($similar): ?>
      <div class="section-head row-head mt"><div><h2>Similar Vehicles</h2></div><a href="/cars?category=<?= urlencode($car['category']) ?>" class="btn btn-outline">More <?= e($car['category']) ?>s →</a></div>
      <div class="grid"><?php foreach ($similar as $c) { $car_ = $car; $car = $c; include VIEWS . '/partials/card.php'; $car = $car_; } ?></div>
    <?php endif; ?>
  </div>
</section>

<div class="lightbox" data-lightbox hidden>
  <button class="lb-close" data-lb-close aria-label="Close">✕</button>
  <button class="g-nav g-prev" data-lb-prev aria-label="Previous">‹</button>
  <img alt="<?= e($car['title']) ?>" data-lb-img>
  <button class="g-nav g-next" data-lb-next aria-label="Next">›</button>
</div>

<div class="mobile-cta">
  <a href="<?= e(tel(setting('phone'))) ?>" class="btn btn-dark">📞 Call</a>
  <a href="<?= e(wa_link($waText)) ?>" target="_blank" rel="noopener" class="btn btn-wa">💬 WhatsApp</a>
</div>
