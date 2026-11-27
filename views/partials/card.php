<?php /** @var array $car */ ?>
<article class="card<?= $car['status'] === 'sold' ? ' is-sold' : '' ?>">
  <a href="/cars/<?= e($car['slug']) ?>" class="card-media">
    <img src="<?= e($car['cover']) ?>" alt="<?= e($car['title']) ?>" loading="lazy">
    <div class="card-tags">
      <?php if ($car['status'] === 'sold'): ?><span class="tag tag-dark">Sold</span>
      <?php elseif ($car['status'] === 'reserved'): ?><span class="tag tag-dark">Reserved</span>
      <?php elseif ($car['badge']): ?><span class="tag tag-red"><?= e($car['badge']) ?></span><?php endif; ?>
      <span class="tag"><?= e($car['condition']) ?></span>
    </div>
    <?php if (count($car['images'] ?? []) > 1): ?><span class="photo-count">📷 <?= count($car['images']) ?></span><?php endif; ?>
  </a>
  <button class="save-btn" data-save="<?= (int)$car['id'] ?>" aria-label="Save car">♡</button>
  <div class="card-body">
    <h3><a href="/cars/<?= e($car['slug']) ?>"><?= e($car['title']) ?></a></h3>
    <div class="price"><?= naira($car['price']) ?></div>
    <ul class="specs">
      <li>📅 <?= e($car['year']) ?></li><li>⛽ <?= e($car['fuel']) ?></li><li>⚙️ <?= e($car['transmission']) ?></li><li>🛣️ <?= e($car['mileage']) ?></li>
    </ul>
    <a href="/cars/<?= e($car['slug']) ?>" class="btn btn-outline btn-block">View Details</a>
  </div>
</article>
