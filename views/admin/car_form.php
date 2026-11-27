<?php $c = $car ?? ['title' => '', 'brand' => '', 'year' => date('Y'), 'price' => '', 'condition' => 'Foreign-Used', 'category' => 'Sedan', 'fuel' => 'Petrol',
  'transmission' => 'Automatic', 'mileage' => '', 'engine' => '', 'color' => '', 'location' => setting('showroom'), 'description' => '', 'badge' => '', 'featured' => 0, 'status' => 'available']; ?>
<div class="a-head"><h1><?= $car ? 'Edit Car' : 'Add Car' ?></h1><?php if ($car): ?><a href="/cars/<?= e($car['slug']) ?>" target="_blank" class="btn btn-outline">View on site ↗</a><?php endif; ?></div>
<form method="post" enctype="multipart/form-data" class="form a-form">
  <?= csrf_field() ?>
  <div class="panel">
    <h2>Details</h2>
    <label>Title *<input name="title" value="<?= e($c['title']) ?>" required placeholder="e.g. Toyota Camry XSE 2018 Blue"></label>
    <div class="three">
      <label>Brand *<input name="brand" value="<?= e($c['brand']) ?>" required list="brands"></label>
      <label>Year<input name="year" type="number" value="<?= e($c['year']) ?>"></label>
      <label>Price (₦) *<input name="price" value="<?= e($c['price']) ?>" required inputmode="numeric"></label>
    </div>
    <datalist id="brands"><?php foreach (['Toyota', 'Lexus', 'Mercedes-Benz', 'Honda', 'Land Rover', 'Ford', 'BMW', 'Hyundai', 'Kia', 'Nissan', 'Acura', 'Peugeot', 'Volkswagen'] as $b): ?><option><?= $b ?></option><?php endforeach; ?></datalist>
    <div class="three">
      <label>Condition<select name="condition"><?php foreach (CONDITIONS as $o): ?><option <?= $c['condition'] === $o ? 'selected' : '' ?>><?= $o ?></option><?php endforeach; ?></select></label>
      <label>Category<select name="category"><?php foreach (CATEGORIES as $k => $l): ?><option value="<?= $k ?>" <?= $c['category'] === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></label>
      <label>Status<select name="status"><?php foreach (['available' => 'Available', 'reserved' => 'Reserved', 'sold' => 'Sold', 'hidden' => 'Hidden'] as $k => $l): ?><option value="<?= $k ?>" <?= $c['status'] === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></label>
    </div>
    <div class="three">
      <label>Fuel<select name="fuel"><?php foreach (['Petrol', 'Diesel', 'Hybrid', 'Electric', 'CNG'] as $o): ?><option <?= $c['fuel'] === $o ? 'selected' : '' ?>><?= $o ?></option><?php endforeach; ?></select></label>
      <label>Transmission<select name="transmission"><?php foreach (['Automatic', 'Manual'] as $o): ?><option <?= $c['transmission'] === $o ? 'selected' : '' ?>><?= $o ?></option><?php endforeach; ?></select></label>
      <label>Mileage<input name="mileage" value="<?= e($c['mileage']) ?>" placeholder="45,000 km"></label>
    </div>
    <div class="three">
      <label>Engine<input name="engine" value="<?= e($c['engine']) ?>" placeholder="2.5L"></label>
      <label>Color<input name="color" value="<?= e($c['color']) ?>"></label>
      <label>Badge<input name="badge" value="<?= e($c['badge']) ?>" placeholder="Hot Deal, New Arrival…"></label>
    </div>
    <label>Location<input name="location" value="<?= e($c['location']) ?>"></label>
    <label>Description<textarea name="description" rows="5"><?= e($c['description']) ?></textarea></label>
    <label class="check"><input type="checkbox" name="featured" value="1" <?= $c['featured'] ? 'checked' : '' ?>> Show on homepage (Featured)</label>
  </div>

  <div class="panel" id="photos">
    <h2>Photos</h2>
    <?php if ($images): ?>
      <div class="a-photos">
        <?php foreach ($images as $i => $img): ?>
          <div class="a-photo"><img src="<?= e(img_src($img)) ?>" alt="">
            <?php if ($i === 0): ?><span class="tag tag-sm">Cover</span><?php else: ?>
              <button formaction="/admin/images/<?= $img['id'] ?>/cover" formnovalidate class="btn btn-outline btn-sm">Make cover</button><?php endif; ?>
            <button formaction="/admin/images/<?= $img['id'] ?>/delete" formnovalidate class="btn btn-danger btn-sm" onclick="return confirm('Remove this photo?')">Remove</button>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <label>Upload photos (JPG, PNG or WebP, up to 8MB each — select several at once)<input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple></label>
    <label>…or paste image links (one per line)<textarea name="image_urls" rows="2" placeholder="https://…"></textarea></label>
  </div>
  <div class="a-actions"><button class="btn btn-gold">Save Car</button><a href="/admin/cars" class="btn btn-outline">Back to cars</a></div>
</form>
