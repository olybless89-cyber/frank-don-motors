<?php
$title = 'Gallery: photos and videos | Fran Don Global Links Motors Ltd';
$desc = 'Photos and video walkarounds of the cars at the Fran Don Global Links Motors Ltd showroom in Garki, Abuja.';
$tabs = ['' => 'All', 'photo' => 'Photos', 'video' => 'Videos'];
$json = array_map('gallery_item_json', $items);
?>
<section class="page-head">
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a>/<span>Gallery</span></nav>
    <h1>Gallery</h1>
    <p>Photos and video walkarounds from our showroom. See a car you like? Tap it to buy straight on WhatsApp.</p>
  </div>
</section>
<section class="section tight">
  <div class="wrap">
    <div class="g-toolbar">
      <nav class="g-tabs" aria-label="Filter gallery">
        <?php foreach ($tabs as $k => $l): ?><a href="/gallery<?= $k ? '?type=' . $k : '' ?>" class="<?= $type === $k ? 'active' : '' ?>"><?= $l ?><?php if (isset($counts[$k])): ?> <small><?= (int)$counts[$k] ?></small><?php endif; ?></a><?php endforeach; ?>
      </nav>
      <a class="btn btn-wa btn-sm" href="<?= e(wa_link('Hello FDGLM, I saw your gallery and I would like to buy a car.')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 16) ?>Buy on WhatsApp</a>
    </div>

    <?php if ($items): ?>
      <div class="g-grid" data-gallery-grid='<?= e(json_encode($json, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) ?>'>
        <?php foreach ($items as $i => $g) include VIEWS . '/partials/gallery-tile.php'; ?>
      </div>
    <?php else: ?>
      <div class="empty"><?= icon('camera', 40) ?><h3>New photos and videos are on the way</h3><p>Meanwhile, browse the cars for sale or ask us for a live video of any car on WhatsApp.</p>
        <a class="btn btn-primary" href="/cars">See cars for sale</a></div>
    <?php endif; ?>
  </div>
</section>

<?php include VIEWS . '/partials/gallery-modal.php'; ?>
