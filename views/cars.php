<?php
$title = 'Browse Cars for Sale | FDGLM';
$pages = max(1, (int)ceil($total / $per));
$qs = fn(array $over) => '/cars?' . http_build_query(array_filter(array_merge($f, $over), fn($v) => $v !== '' && $v !== null));
?>
<section class="page-head">
  <div class="wrap"><h1>Browse Our Cars</h1><p>Find your perfect vehicle from our quality collection</p></div>
</section>
<section class="section pt-0">
  <div class="wrap listing">
    <aside class="filters" id="filters">
      <form method="get" action="/cars">
        <div class="filters-head"><h3>Filters</h3><a href="/cars">Reset</a></div>
        <label>Search<input name="q" value="<?= e($f['q'] ?? '') ?>" placeholder="e.g. Camry, Lexus"></label>
        <label>Category<select name="category"><option value="">All categories</option>
          <?php foreach (CATEGORIES as $k => $l): ?><option value="<?= $k ?>" <?= ($f['category'] ?? '') === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></label>
        <label>Brand<select name="brand"><option value="">All brands</option>
          <?php foreach ($brands as $b): ?><option <?= ($f['brand'] ?? '') === $b ? 'selected' : '' ?>><?= e($b) ?></option><?php endforeach; ?></select></label>
        <label>Condition<select name="condition"><option value="">Any condition</option>
          <?php foreach (CONDITIONS as $c): ?><option <?= ($f['condition'] ?? '') === $c ? 'selected' : '' ?>><?= $c ?></option><?php endforeach; ?></select></label>
        <div class="two">
          <label>Min price (₦)<input name="min" type="number" min="0" step="1000000" value="<?= e($f['min'] ?? '') ?>"></label>
          <label>Max price (₦)<input name="max" type="number" min="0" step="1000000" value="<?= e($f['max'] ?? '') ?>"></label>
        </div>
        <label>Year from<select name="year_from"><option value="">Any year</option>
          <?php for ($y = (int)date('Y'); $y >= 2005; $y--): ?><option <?= ($f['year_from'] ?? '') == $y ? 'selected' : '' ?>><?= $y ?></option><?php endfor; ?></select></label>
        <input type="hidden" name="sort" value="<?= e($f['sort'] ?? '') ?>">
        <button class="btn btn-gold btn-block">Apply Filters</button>
      </form>
    </aside>
    <div>
      <div class="toolbar">
        <button class="btn btn-outline btn-sm show-sm" onclick="document.getElementById('filters').classList.toggle('open')">⚙️ Filters</button>
        <span>Showing <strong><?= $total ?></strong> vehicle<?= $total == 1 ? '' : 's' ?></span>
        <form method="get" action="/cars" class="sort">
          <?php foreach ($f as $k => $v) if ($k !== 'sort' && $v !== '') echo '<input type="hidden" name="' . e($k) . '" value="' . e($v) . '">'; ?>
          <select name="sort" onchange="this.form.submit()" aria-label="Sort">
            <?php foreach (['' => 'Recommended', 'price_asc' => 'Price: Low to High', 'price_desc' => 'Price: High to Low', 'year_desc' => 'Newest first', 'year_asc' => 'Oldest first'] as $k => $l): ?>
              <option value="<?= $k ?>" <?= ($f['sort'] ?? '') === $k ? 'selected' : '' ?>><?= $l ?></option>
            <?php endforeach; ?>
          </select>
        </form>
      </div>
      <?php if ($cars): ?>
        <div class="grid grid-3"><?php foreach ($cars as $car) include VIEWS . '/partials/card.php'; ?></div>
        <?php if ($pages > 1): ?>
          <nav class="pager"><?php for ($i = 1; $i <= $pages; $i++): ?><a href="<?= e($qs(['page' => $i])) ?>" class="<?= $i === $page ? 'active' : '' ?>"><?= $i ?></a><?php endfor; ?></nav>
        <?php endif; ?>
      <?php else: ?>
        <div class="empty"><div>🔍</div><h3>No vehicles match your search</h3><p>Try removing a filter, or tell us what you want and we'll source it for you.</p>
          <a class="btn btn-gold" href="<?= e(wa_link('Hello FDGLM, I am looking for a car: ' . ($f['q'] ?? ''))) ?>" target="_blank" rel="noopener">Request a car on WhatsApp</a></div>
      <?php endif; ?>
    </div>
  </div>
</section>
