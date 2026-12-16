<?php $labels = ['phone' => 'Main phone', 'phone2' => 'Second phone', 'whatsapp' => 'WhatsApp number (international, e.g. 2348012345678)', 'email' => 'Main email', 'email2' => 'Sales email',
  'address' => 'Address', 'map_query' => 'Map location (Google Maps place name or coordinates, e.g. 6.4433, 3.4724; blank uses the address)', 'showroom' => 'Showroom label (shown on car pages)', 'hours_weekday' => 'Hours — weekdays', 'hours_saturday' => 'Hours — Saturday', 'hours_sunday' => 'Hours — Sunday',
  'instagram' => 'Instagram URL', 'facebook' => 'Facebook URL', 'twitter' => 'X / Twitter URL', 'tiktok' => 'TikTok URL']; ?>
<div class="a-head"><h1>Settings</h1></div>
<form method="post" class="form a-form">
  <?= csrf_field() ?>
  <div class="panel"><h2>Business contact details</h2>
    <div class="two-col"><?php foreach ($keys as $k): ?><label><?= e($labels[$k]) ?><input name="<?= $k ?>" value="<?= e(setting($k)) ?>"></label><?php endforeach; ?></div>
  </div>
  <div class="panel"><h2>Admin password</h2>
    <p class="muted">Signed in as <?= e($_SESSION['admin_email'] ?? '') ?>. Leave blank to keep the current password.</p>
    <label>New password<input name="new_password" type="password" minlength="8" autocomplete="new-password"></label>
  </div>
  <div class="a-actions"><button class="btn btn-gold">Save Settings</button></div>
</form>
