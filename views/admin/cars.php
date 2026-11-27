<div class="a-head"><h1>Cars</h1><a href="/admin/cars/new" class="btn btn-gold">➕ Add Car</a></div>
<div class="panel table-wrap">
<table class="a-table">
  <thead><tr><th></th><th>Car</th><th>Price</th><th>Category</th><th>Status</th><th>Views</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($cars as $c): ?>
    <tr>
      <td><img src="<?= e($c['cover']) ?>" alt="" class="thumb"></td>
      <td><a href="/admin/cars/<?= $c['id'] ?>/edit"><b><?= e($c['title']) ?></b></a><br><small class="muted"><?= e($c['year']) ?> · <?= count($c['images']) ?> photo(s) <?= $c['featured'] ? '· ⭐ Featured' : '' ?></small></td>
      <td><?= naira($c['price']) ?></td>
      <td><?= e($c['category']) ?></td>
      <td><span class="status s-<?= e($c['status']) ?>"><?= e($c['status']) ?></span></td>
      <td><?= (int)$c['views'] ?></td>
      <td class="nowrap">
        <a href="/admin/cars/<?= $c['id'] ?>/edit" class="btn btn-outline btn-sm">Edit</a>
        <a href="/cars/<?= e($c['slug']) ?>" target="_blank" class="btn btn-outline btn-sm">View</a>
        <form method="post" action="/admin/cars/<?= $c['id'] ?>/delete" class="inline" onsubmit="return confirm('Delete this car and its photos permanently?')"><?= csrf_field() ?><button class="btn btn-danger btn-sm">Delete</button></form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
