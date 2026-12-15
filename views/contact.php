<?php $title = 'Contact us | Fran Don Global Links Motors Ltd'; ?>
<section class="page-head">
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a>/<span>Contact</span></nav>
    <h1>Talk to our sales team</h1>
    <p>Send a message, book a showroom visit, or reach us directly on WhatsApp for the fastest reply.</p>
  </div>
</section>
<section class="section">
  <div class="wrap contact">
    <div class="panel">
      <div class="tabs" data-tabs role="tablist">
        <button class="active" data-tab="msg" role="tab">Send a message</button>
        <button data-tab="inspection" role="tab">Book an inspection</button>
      </div>
      <form method="post" action="/enquire" class="form" data-pane="msg">
        <?= csrf_field() ?><input type="hidden" name="type" value="contact"><input type="hidden" name="back" value="/contact">
        <input class="hp" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
        <div class="two"><label>Full name<input name="name" required autocomplete="name"></label><label>Email (optional)<input name="email" type="email" autocomplete="email"></label></div>
        <div class="two"><label>Phone number<input name="phone" type="tel" required autocomplete="tel"></label><label>Subject (optional)<input name="subject"></label></div>
        <label>Message<textarea name="message" rows="5" required></textarea></label>
        <button class="btn btn-wa btn-lg"><?= icon('whatsapp', 18) ?>Send on WhatsApp</button>
        <p class="form-note">This opens WhatsApp with your message ready to send.</p>
      </form>
      <form method="post" action="/enquire" class="form" data-pane="inspection" id="inspection" hidden>
        <?= csrf_field() ?><input type="hidden" name="type" value="inspection"><input type="hidden" name="back" value="/contact">
        <input type="hidden" name="subject" value="Showroom inspection">
        <input class="hp" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
        <div class="two"><label>Full name<input name="name" required autocomplete="name"></label><label>Phone number<input name="phone" type="tel" required autocomplete="tel"></label></div>
        <div class="two"><label>Date<input name="date" type="date" min="<?= date('Y-m-d') ?>"></label>
          <label>Time<select name="time"><option>Morning</option><option>Afternoon</option><option>Evening</option></select></label></div>
        <label>Which cars would you like to see?<textarea name="message" rows="4"></textarea></label>
        <button class="btn btn-wa btn-lg"><?= icon('whatsapp', 18) ?>Book on WhatsApp</button>
        <p class="form-note">This opens WhatsApp with your booking ready to send.</p>
      </form>
      <div class="wa-box">
        <div><strong>Prefer WhatsApp?</strong><p>Chat with our team directly for a faster response.</p></div>
        <a class="btn btn-wa" href="<?= e(wa_link('Hello! I am interested in your cars.')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 18) ?>Chat on WhatsApp</a>
      </div>
    </div>
    <div>
      <div class="info-list">
        <div class="info"><span><?= icon('phone', 21) ?></span><div><h4>Phone</h4><a href="<?= e(tel(setting('phone'))) ?>"><?= e(setting('phone')) ?></a><?php if (setting('phone2')): ?><br><a href="<?= e(tel(setting('phone2'))) ?>"><?= e(setting('phone2')) ?></a><?php endif; ?></div></div>
        <div class="info"><span><?= icon('mail', 21) ?></span><div><h4>Email</h4><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a><?php if (setting('email2')): ?><br><a href="mailto:<?= e(setting('email2')) ?>"><?= e(setting('email2')) ?></a><?php endif; ?></div></div>
        <div class="info"><span><?= icon('pin', 21) ?></span><div><h4>Showroom</h4><p><?= e(setting('address')) ?></p></div></div>
        <div class="info"><span><?= icon('clock', 21) ?></span><div><h4>Opening hours</h4><p><?= e(setting('hours_weekday')) ?><br><?= e(setting('hours_saturday')) ?><br><?= e(setting('hours_sunday')) ?></p></div></div>
      </div>
      <iframe class="map" title="Map to the FDGLM showroom" loading="lazy" src="https://www.google.com/maps?q=<?= urlencode(setting('address')) ?>&output=embed"></iframe>
    </div>
  </div>
</section>
