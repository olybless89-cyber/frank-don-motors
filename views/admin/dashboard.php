<div class="a-head"><h1>Dashboard</h1><a href="/admin/cars/new" class="btn btn-gold">➕ Add Car</a></div>
<div class="a-stats">
  <div><small>Cars listed</small><strong><?= $stats['cars'] ?></strong></div>
  <div><small>Available</small><strong><?= $stats['available'] ?></strong></div>
  <div><small>Sold</small><strong><?= $stats['sold'] ?></strong></div>
  <div><small>New enquiries</small><strong><?= $stats['new'] ?></strong></div>
  <div><small>Stock value</small><strong><?= naira($stats['value']) ?></strong></div>
</div>
<div class="a-cols">
  <div class="panel">
    <div class="a-head sm"><h2>Recent enquiries</h2><a href="/admin/enquiries">View all</a></div>
    <?php if (!$recent): ?><p class="muted">No enquiries yet.</p><?php endif; ?>
    <?php foreach ($recent as $r): ?>
      <div class="a-row"><div><b><?= e($r['name']) ?></b> <span class="tag tag-sm"><?= e($r['type']) ?></span><br><small class="muted"><?= e($r['car_title'] ?: $r['subject']) ?> · <?= e(substr((string)$r['created_at'], 0, 16)) ?></small></div>
        <a href="tel:<?= e($r['phone']) ?>"><?= e($r['phone']) ?></a></div>
    <?php endforeach; ?>
  </div>
  <div class="panel">
    <div class="a-head sm"><h2>Most viewed cars</h2></div>
    <?php foreach ($popular as $p): ?>
      <div class="a-row"><a href="/admin/cars/<?= $p['id'] ?>/edit"><?= e($p['title']) ?></a><span><?= (int)$p['views'] ?> views</span></div>
    <?php endforeach; ?>
  </div>
</div>
