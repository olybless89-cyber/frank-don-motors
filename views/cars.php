<?php
$title = 'Cars for sale in Lagos | Fran Don Global Links Motors Ltd';
$pages = max(1, (int)ceil($total / $per));
$qs = fn(array $over) => '/cars?' . http_build_query(array_filter(array_merge($f, $over), fn($v) => $v !== '' && $v !== null));
$labels = ['q' => fn($v) => "“$v”", 'category' => fn($v) => CATEGORIES[$v] ?? $v, 'brand' => fn($v) => $v, 'condition' => fn($v) => $v,
  'min' => fn($v) => 'From ' . naira($v), 'max' => fn($v) => 'Up to ' . naira($v), 'year_from' => fn($v) => "$v or newer"];
$heading = !empty($f['category']) ? (CATEGORIES[$f['category']] ?? 'Cars') . ' for sale' : (!empty($f['brand']) ? $f['brand'] . ' cars for sale' : 'Cars for sale');
?>
<section class="page-head">
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a>/<span>Cars</span></nav>
    <h1><?= e($heading) ?></h1>
    <p>Inspected foreign-used and brand new vehicles at our Lekki showroom. Prices include what's listed in each description; ask us about delivery to your state.</p>
  </div>
</section>
<section class="section tight">
  <div class="wrap listing">
    <aside class="filters" id="filters">
      <form method="get" action="/cars">
        <div class="filters-head"><h3><?= icon('filter', 18) ?>Filter</h3><a href="/cars">Clear all</a></div>
        <label>Search<input name="q" value="<?= e($f['q'] ?? '') ?>" placeholder="Camry, RX 350, Hilux…"></label>
        <label>Body type</label>
        <div class="chipset">
          <label><input type="radio" name="category" value="" <?= empty($f['category']) ? 'checked' : '' ?>><span>All</span></label>
          <?php foreach (CATEGORIES as $k => $l): ?><label><input type="radio" name="category" value="<?= $k ?>" <?= ($f['category'] ?? '') === $k ? 'checked' : '' ?>><span><?= $l ?></span></label><?php endforeach; ?>
        </div>
        <label>Brand<select name="brand"><option value="">All brands</option>
          <?php foreach ($brands as $b): ?><option <?= ($f['brand'] ?? '') === $b ? 'selected' : '' ?>><?= e($b) ?></option><?php endforeach; ?></select></label>
        <label>Condition<select name="condition"><option value="">Any condition</option>
          <?php foreach (CONDITIONS as $c): ?><option <?= ($f['condition'] ?? '') === $c ? 'selected' : '' ?>><?= $c ?></option><?php endforeach; ?></select></label>
        <div class="two">
          <label>Min price<select name="min"><option value="">No min</option><?php foreach ([10, 20, 30, 50, 80] as $m): ?><option value="<?= $m * 1000000 ?>" <?= ($f['min'] ?? '') == $m * 1000000 ? 'selected' : '' ?>>₦<?= $m ?>M</option><?php endforeach; ?></select></label>
          <label>Max price<select name="max"><option value="">No max</option><?php foreach ([30, 50, 80, 150, 500] as $m): ?><option value="<?= $m * 1000000 ?>" <?= ($f['max'] ?? '') == $m * 1000000 ? 'selected' : '' ?>>₦<?= $m ?>M</option><?php endforeach; ?></select></label>
        </div>
        <label>Year<select name="year_from"><option value="">Any year</option>
          <?php for ($y = (int)date('Y'); $y >= 2005; $y--): ?><option value="<?= $y ?>" <?= ($f['year_from'] ?? '') == $y ? 'selected' : '' ?>><?= $y ?> or newer</option><?php endfor; ?></select></label>
        <input type="hidden" name="sort" value="<?= e($f['sort'] ?? '') ?>">
        <button class="btn btn-primary btn-block">Show results</button>
      </form>
    </aside>
    <div>
      <div class="toolbar">
        <button class="btn btn-outline btn-sm show-sm" onclick="document.getElementById('filters').classList.toggle('open')"><?= icon('filter', 16) ?>Filter</button>
        <span><strong><?= $total ?></strong> car<?= $total == 1 ? '' : 's' ?> found</span>
        <form method="get" action="/cars">
          <?php foreach ($f as $k => $v) if ($k !== 'sort' && $v !== '') echo '<input type="hidden" name="' . e($k) . '" value="' . e($v) . '">'; ?>
          <label class="sr" for="sort">Sort</label>
          <select id="sort" name="sort" onchange="this.form.submit()">
            <?php foreach (['' => 'Recommended', 'price_asc' => 'Lowest price', 'price_desc' => 'Highest price', 'year_desc' => 'Newest year', 'year_asc' => 'Oldest year'] as $k => $l): ?>
              <option value="<?= $k ?>" <?= ($f['sort'] ?? '') === $k ? 'selected' : '' ?>><?= $l ?></option>
            <?php endforeach; ?>
          </select>
        </form>
      </div>
      <?php $active = array_filter($f, fn($v, $k) => $v !== '' && isset($labels[$k]), ARRAY_FILTER_USE_BOTH); if ($active): ?>
        <div class="active-filters"><?php foreach ($active as $k => $v): ?><a href="<?= e($qs([$k => '', 'page' => ''])) ?>" aria-label="Remove filter"><?= e($labels[$k]($v)) ?><?= icon('close', 14) ?></a><?php endforeach; ?></div>
      <?php endif; ?>
      <?php if ($cars): ?>
        <div class="grid grid-3"><?php foreach ($cars as $car) include VIEWS . '/partials/card.php'; ?></div>
        <?php if ($pages > 1): ?>
          <nav class="pager" aria-label="Pages"><?php for ($i = 1; $i <= $pages; $i++): ?><a href="<?= e($qs(['page' => $i])) ?>" class="<?= $i === $page ? 'active' : '' ?>"><?= $i ?></a><?php endfor; ?></nav>
        <?php endif; ?>
      <?php else: ?>
        <div class="empty"><?= icon('search', 40) ?><h3>No cars match these filters</h3><p>Remove a filter to see more, or tell us the car you want and we'll source it for you.</p>
          <a class="btn btn-wa" href="<?= e(wa_link('Hello FDGLM, I am looking for a car: ' . ($f['q'] ?? ''))) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 18) ?>Ask us to find it</a></div>
      <?php endif; ?>
    </div>
  </div>
</section>
