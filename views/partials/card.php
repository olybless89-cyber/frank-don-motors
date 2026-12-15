<?php /** @var array $car */
$n = count($car['images'] ?? []);
$GLOBALS['card_i'] = ($GLOBALS['card_i'] ?? 0) + 1; $lazy = $GLOBALS['card_i'] > 4 ? ' loading="lazy"' : ' fetchpriority="high"'; ?>
<article class="card<?= $car['status'] === 'sold' ? ' is-sold' : '' ?>">
  <div class="card-media">
    <img src="<?= e($car['cover']) ?>" alt="<?= e($car['title']) ?>"<?= $lazy ?> decoding="async">
    <div class="card-tags">
      <?php if ($car['status'] === 'sold'): ?><span class="tag tag-dark">Sold</span>
      <?php elseif ($car['status'] === 'reserved'): ?><span class="tag tag-dark">Reserved</span>
      <?php elseif ($car['badge']): ?><span class="tag tag-deal"><?= e($car['badge']) ?></span><?php endif; ?>
      <span class="tag"><?= e($car['condition']) ?></span>
    </div>
    <?php if ($n > 1): ?><span class="photo-count"><?= icon('camera', 14) ?><?= $n ?> photos</span><?php endif; ?>
  </div>
  <button class="save-btn" data-save="<?= (int)$car['id'] ?>" aria-label="Save <?= e($car['title']) ?>"><?= icon('heart', 18) ?></button>
  <div class="card-body">
    <h3><a href="/cars/<?= e($car['slug']) ?>"><?= e($car['title']) ?></a></h3>
    <div class="card-meta">
      <span><?= icon('calendar', 15) ?><?= e($car['year']) ?></span>
      <span><?= icon('road', 15) ?><?= e($car['mileage']) ?></span>
      <span><?= icon('gear', 15) ?><?= e($car['transmission']) ?></span>
    </div>
    <div class="card-foot">
      <span class="plate"><b><?= naira($car['price']) ?></b></span>
      <small><?= e($car['fuel']) ?></small>
    </div>
    <?php if ($car['status'] !== 'sold'): ?>
      <a class="btn btn-buy btn-block card-buy" href="<?= e(purchase_link($car)) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 17) ?>Buy now</a>
    <?php endif; ?>
  </div>
</article>
