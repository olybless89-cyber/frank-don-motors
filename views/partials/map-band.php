<section class="map-band" aria-labelledby="map-band-title">
  <iframe class="map-band-frame" title="Map showing the FDGLM showroom" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="<?= e(map_embed_url()) ?>"></iframe>
  <div class="wrap map-band-in">
    <div class="map-card">
      <h2 id="map-band-title">Find our showroom</h2>
      <p class="map-addr"><?= icon('pin', 18) ?><span><?= e(setting('address')) ?></span></p>
      <p class="map-hours"><?= icon('clock', 18) ?><span><?= e(setting('hours_weekday')) ?><br><?= e(setting('hours_saturday')) ?><?= setting('hours_sunday') ? '<br>' . e(setting('hours_sunday')) : '' ?></span></p>
      <div class="map-actions">
        <a class="btn btn-gold" href="<?= e(map_directions_url()) ?>" target="_blank" rel="noopener"><?= icon('directions', 17) ?>Get directions</a>
        <a class="btn btn-wa" href="<?= e(wa_link('Hello FDGLM, I am on my way to the showroom. Please share the exact location.')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 17) ?>Ask for the pin</a>
      </div>
      <a class="map-call" href="<?= e(tel(setting('phone'))) ?>"><?= icon('phone', 15) ?>Lost? Call <?= e(setting('phone')) ?></a>
    </div>
  </div>
</section>
