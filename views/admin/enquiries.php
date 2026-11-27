<div class="a-head"><h1>Enquiries</h1>
  <div class="chips"><?php foreach (['' => 'All', 'car' => 'Car', 'inspection' => 'Inspections', 'contact' => 'Contact', 'sell' => 'Sell / Swap'] as $k => $l): ?>
    <a href="/admin/enquiries<?= $k ? '?type=' . $k : '' ?>" class="<?= $type === $k ? 'active' : '' ?>"><?= $l ?></a><?php endforeach; ?></div>
</div>
<?php if (!$rows): ?><div class="panel"><p class="muted">No enquiries yet.</p></div><?php endif; ?>
<?php foreach ($rows as $r): $wa = preg_replace('/\D/', '', $r['phone']); if (str_starts_with($wa, '0')) $wa = '234' . substr($wa, 1); ?>
  <div class="panel enq s-<?= e($r['status']) ?>">
    <div class="enq-head">
      <div><b><?= e($r['name']) ?></b> <span class="tag tag-sm"><?= e($r['type']) ?></span> <span class="status s-<?= e($r['status']) ?>"><?= e($r['status']) ?></span>
        <br><small class="muted"><?= e(substr((string)$r['created_at'], 0, 16)) ?><?= $r['preferred_date'] ? ' · Preferred: ' . e($r['preferred_date']) : '' ?></small></div>
      <div class="nowrap">
        <a class="btn btn-outline btn-sm" href="tel:<?= e($r['phone']) ?>"><?= icon('phone',15) ?><?= e($r['phone']) ?></a>
        <a class="btn btn-wa btn-sm" target="_blank" href="https://wa.me/<?= e($wa) ?>">WhatsApp</a>
        <?php if ($r['email']): ?><a class="btn btn-outline btn-sm" href="mailto:<?= e($r['email']) ?>">Email</a><?php endif; ?>
      </div>
    </div>
    <p><b><?= e($r['subject']) ?></b><?php if ($r['car_title']): ?> — <a href="/cars/<?= e($r['slug']) ?>" target="_blank"><?= e($r['car_title']) ?></a><?php endif; ?></p>
    <?php if ($r['message']): ?><p class="enq-msg"><?= nl2br(e($r['message'])) ?></p><?php endif; ?>
    <div class="enq-actions">
      <form method="post" action="/admin/enquiries/<?= $r['id'] ?>/status" class="inline"><?= csrf_field() ?><input type="hidden" name="type" value="<?= e($type) ?>">
        <select name="status" onchange="this.form.submit()"><?php foreach (['new', 'contacted', 'closed'] as $s): ?><option <?= $r['status'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></form>
      <form method="post" action="/admin/enquiries/<?= $r['id'] ?>/delete" class="inline" onsubmit="return confirm('Delete this enquiry?')"><?= csrf_field() ?><input type="hidden" name="type" value="<?= e($type) ?>"><button class="btn btn-danger btn-sm">Delete</button></form>
    </div>
  </div>
<?php endforeach; ?>
