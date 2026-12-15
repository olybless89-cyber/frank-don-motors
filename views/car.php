<?php
$title = $car['title'] . ' for sale, ' . naira($car['price']) . ' | FDGLM';
$desc = mb_substr($car['year'] . ' ' . $car['title'] . ', ' . $car['condition'] . ', ' . $car['mileage'] . '. ' . $car['description'], 0, 300);
$srcs = array_map('img_src', $images) ?: ['/assets/img/placeholder.svg'];
$ogType = 'product';
$url = base_url() . '/cars/' . $car['slug'];
$bodyClass = 'has-cta';
$waText = "Hello FDGLM, I'm interested in the {$car['title']} (" . naira($car['price']) . "). Is it still available?\n$url";
$ld = ['@context' => 'https://schema.org', '@type' => 'Car', 'name' => $car['title'], 'brand' => ['@type' => 'Brand', 'name' => $car['brand']],
  'vehicleModelDate' => (string)$car['year'], 'color' => $car['color'], 'fuelType' => $car['fuel'], 'vehicleTransmission' => $car['transmission'],
  'image' => array_map(fn($s) => str_starts_with($s, 'http') ? $s : base_url() . $s, $srcs), 'description' => $car['description'],
  'offers' => ['@type' => 'Offer', 'price' => (int)$car['price'], 'priceCurrency' => 'NGN', 'availability' => $car['status'] === 'sold' ? 'https://schema.org/SoldOut' : 'https://schema.org/InStock', 'url' => $url,
    'seller' => ['@type' => 'AutoDealer', 'name' => 'Fran Don Global Links Motors Ltd']]];
$head = '<meta property="product:price:amount" content="' . (int)$car['price'] . '"><meta property="product:price:currency" content="NGN">' . '<script type="application/ld+json">' . json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
$specs = [['calendar', 'Year', $car['year']], ['tag', 'Brand', $car['brand']], ['shield', 'Condition', $car['condition']], ['car', 'Body type', CATEGORIES[$car['category']] ?? $car['category']],
  ['engine', 'Engine', $car['engine']], ['road', 'Mileage', $car['mileage']], ['fuel', 'Fuel', $car['fuel']], ['gear', 'Transmission', $car['transmission']], ['palette', 'Colour', $car['color']]];
?>
<section class="section pt-sm">
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a>/<a href="/cars">Cars</a>/<a href="/cars?category=<?= urlencode($car['category']) ?>"><?= e(CATEGORIES[$car['category']] ?? $car['category']) ?></a>/<span><?= e($car['title']) ?></span></nav>
    <div class="detail">
      <div>
        <div class="gallery" data-gallery='<?= e(json_encode($srcs)) ?>'>
          <div class="gallery-main" style="--bg:url('<?= e($srcs[0]) ?>')">
            <img src="<?= e($srcs[0]) ?>" alt="<?= e($car['title']) ?>" data-main>
            <?php if (count($srcs) > 1): ?>
              <button class="g-nav g-prev" data-prev aria-label="Previous photo"><?= icon('left', 22) ?></button><button class="g-nav g-next" data-next aria-label="Next photo"><?= icon('right', 22) ?></button>
            <?php endif; ?>
            <span class="g-count"><?= icon('camera', 14) ?><span data-idx>1</span> of <?= count($srcs) ?></span>
            <button class="g-zoom" data-zoom aria-label="View photos full screen"><?= icon('expand', 17) ?></button>
          </div>
          <?php if (count($srcs) > 1): ?>
            <div class="thumbs"><?php foreach ($srcs as $i => $s): ?><button data-thumb="<?= $i ?>" class="<?= $i ? '' : 'active' ?>" aria-label="Photo <?= $i + 1 ?>"><img src="<?= e($s) ?>" alt=""></button><?php endforeach; ?></div>
          <?php endif; ?>
        </div>

        <?php if (!empty($carMedia)): ?>
          <div class="panel">
            <h2>Videos and photos of this car</h2>
            <div class="g-grid g-grid-sm" data-gallery-grid='<?= e(json_encode(array_map('gallery_item_json', $carMedia), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) ?>'>
              <?php foreach ($carMedia as $i => $g) include VIEWS . '/partials/gallery-tile.php'; ?>
            </div>
          </div>
        <?php endif; ?>

        <div class="panel">
          <h2>Specifications</h2>
          <dl class="spec-table">
            <?php foreach ($specs as [$ic, $k, $v]): if ($v === null || $v === '') continue; ?>
              <div><?= icon($ic, 20) ?><span><dt><?= $k ?></dt><dd><?= e($v) ?></dd></span></div>
            <?php endforeach; ?>
          </dl>
          <h2>About this car</h2>
          <p class="desc"><?= nl2br(e($car['description'])) ?></p>
        </div>

        <div class="panel" id="estimate">
          <h2>Spread the payment</h2>
          <p class="muted">A rough guide to monthly payments. Ask us which payment plans are available for this car.</p>
          <div class="calc" data-calc data-price="<?= (int)$car['price'] ?>">
            <label>Down payment <output data-down-out></output><input type="range" min="10" max="90" step="5" value="40" data-down></label>
            <label>Pay over <output data-months-out></output><input type="range" min="3" max="24" step="3" value="12" data-months></label>
            <div class="calc-result"><span>Estimated monthly</span><strong data-monthly></strong><small>Indicative only, before any interest or fees.</small></div>
          </div>
        </div>
      </div>

      <aside class="detail-side">
        <div class="panel sticky">
          <div class="card-tags static">
            <?php if ($car['status'] === 'sold'): ?><span class="tag tag-dark">Sold</span><?php elseif ($car['status'] === 'reserved'): ?><span class="tag tag-dark">Reserved</span><?php endif; ?>
            <?php if ($car['badge']): ?><span class="tag tag-deal"><?= e($car['badge']) ?></span><?php endif; ?>
            <span class="tag tag-sm"><?= e($car['condition']) ?></span>
          </div>
          <h1 class="detail-title"><?= e($car['title']) ?></h1>
          <p class="detail-sub"><?= e(trim($car['year'] . ' ' . $car['brand'] . ', ' . $car['color'])) ?></p>
          <span class="plate lg"><b><?= naira($car['price']) ?></b></span>
          <div class="quick-specs">
            <div><small>Year</small><b><?= e($car['year']) ?></b></div>
            <div><small>Mileage</small><b><?= e($car['mileage']) ?></b></div>
            <div><small>Fuel</small><b><?= e($car['fuel']) ?></b></div>
            <div><small>Gearbox</small><b><?= e($car['transmission']) ?></b></div>
          </div>
          <p class="where"><?= icon('pin', 17) ?>At <?= e($car['location'] ?: setting('showroom')) ?></p>
          <div class="stack">
            <?php if ($car['status'] !== 'sold'): ?>
              <a href="<?= e(purchase_link($car)) ?>" target="_blank" rel="noopener" class="btn btn-buy btn-block btn-lg"><?= icon('whatsapp', 20) ?>Buy now on WhatsApp</a>
            <?php endif; ?>
            <a href="<?= e(wa_link($waText)) ?>" target="_blank" rel="noopener" class="btn btn-wa btn-block"><?= icon('chat', 18) ?>Ask a question</a>
            <a href="#book" class="btn btn-primary btn-block"><?= icon('calendar', 18) ?>Book an inspection</a>
            <a href="<?= e(tel(setting('phone'))) ?>" class="btn btn-outline btn-block"><?= icon('phone', 18) ?>Call <?= e(setting('phone')) ?></a>
          </div>
          <div class="side-actions">
            <button class="link-btn" data-save="<?= (int)$car['id'] ?>" data-save-label>Save</button>
            <button class="link-btn" data-share data-title="<?= e($car['title']) ?>"><?= icon('share', 17) ?>Share</button>
          </div>
        </div>

        <div class="panel" id="book">
          <h2>Book an inspection</h2>
          <p class="muted">Pick a time and we'll have this car ready for you at the showroom.</p>
          <form method="post" action="/enquire" class="form">
            <?= csrf_field() ?>
            <input type="hidden" name="type" value="inspection"><input type="hidden" name="car_id" value="<?= (int)$car['id'] ?>">
            <input type="hidden" name="subject" value="Inspection: <?= e($car['title']) ?>"><input type="hidden" name="back" value="/cars/<?= e($car['slug']) ?>">
            <input class="hp" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
            <label>Full name<input name="name" required autocomplete="name"></label>
            <label>Phone number<input name="phone" type="tel" required autocomplete="tel"></label>
            <label>Email (optional)<input name="email" type="email" autocomplete="email"></label>
            <div class="two">
              <label>Date<input name="date" type="date" min="<?= date('Y-m-d') ?>"></label>
              <label>Time<select name="time"><option>Morning</option><option>Afternoon</option><option>Evening</option></select></label>
            </div>
            <label>Questions (optional)<textarea name="message" rows="3"></textarea></label>
            <button class="btn btn-wa btn-block"><?= icon('whatsapp', 18) ?>Book on WhatsApp</button>
            <p class="form-note">This opens WhatsApp with your booking ready to send.</p>
          </form>
        </div>
      </aside>
    </div>

    <?php if ($similar): ?>
      <div class="head mt"><div><h2>You might also like</h2></div><a href="/cars?category=<?= urlencode($car['category']) ?>" class="btn btn-outline">More <?= e(strtolower(CATEGORIES[$car['category']] ?? 'cars')) ?></a></div>
      <div class="grid"><?php foreach ($similar as $c) { $car_ = $car; $car = $c; include VIEWS . '/partials/card.php'; $car = $car_; } ?></div>
    <?php endif; ?>
  </div>
</section>

<div class="lightbox" data-lightbox hidden role="dialog" aria-label="Photo viewer">
  <button class="lb-close" data-lb-close aria-label="Close"><?= icon('close', 28) ?></button>
  <button class="g-nav g-prev" data-lb-prev aria-label="Previous photo"><?= icon('left', 22) ?></button>
  <img alt="<?= e($car['title']) ?>" data-lb-img>
  <button class="g-nav g-next" data-lb-next aria-label="Next photo"><?= icon('right', 22) ?></button>
</div>

<div class="mobile-cta">
  <a href="<?= e(tel(setting('phone'))) ?>" class="btn btn-outline"><?= icon('phone', 18) ?>Call</a>
  <?php if ($car['status'] !== 'sold'): ?>
    <a href="<?= e(purchase_link($car)) ?>" target="_blank" rel="noopener" class="btn btn-buy"><?= icon('whatsapp', 18) ?>Buy now</a>
  <?php else: ?>
    <a href="<?= e(wa_link($waText)) ?>" target="_blank" rel="noopener" class="btn btn-wa"><?= icon('whatsapp', 18) ?>WhatsApp</a>
  <?php endif; ?>
</div>
<?php if (!empty($carMedia)) include VIEWS . '/partials/gallery-modal.php'; ?>
