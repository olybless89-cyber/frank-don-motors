<?php $title = 'Contact Us | FDGLM'; ?>
<section class="page-head"><div class="wrap"><h1>Contact Us</h1><p>Get in touch with our team for enquiries and support</p></div></section>
<section class="section">
  <div class="wrap contact">
    <div class="panel">
      <div class="tabs" data-tabs>
        <button class="active" data-tab="msg">Send a Message</button>
        <button data-tab="inspection" id="inspection-tab">Book Inspection</button>
      </div>
      <form method="post" action="/enquire" class="form" data-pane="msg">
        <?= csrf_field() ?><input type="hidden" name="type" value="contact"><input type="hidden" name="back" value="/contact">
        <input class="hp" name="website" tabindex="-1" autocomplete="off">
        <div class="two"><label>Full Name *<input name="name" required></label><label>Email Address<input name="email" type="email"></label></div>
        <div class="two"><label>Phone Number *<input name="phone" type="tel" required></label><label>Subject<input name="subject"></label></div>
        <label>Message *<textarea name="message" rows="5" required></textarea></label>
        <button class="btn btn-gold">Send Message</button>
      </form>
      <form method="post" action="/enquire" class="form" data-pane="inspection" id="inspection" hidden>
        <?= csrf_field() ?><input type="hidden" name="type" value="inspection"><input type="hidden" name="back" value="/contact">
        <input type="hidden" name="subject" value="Showroom inspection">
        <input class="hp" name="website" tabindex="-1" autocomplete="off">
        <div class="two"><label>Full Name *<input name="name" required></label><label>Phone Number *<input name="phone" type="tel" required></label></div>
        <div class="two"><label>Preferred date<input name="date" type="date" min="<?= date('Y-m-d') ?>"></label>
          <label>Time<select name="time"><option>Morning</option><option>Afternoon</option><option>Evening</option></select></label></div>
        <label>Which car(s) would you like to see?<textarea name="message" rows="4"></textarea></label>
        <button class="btn btn-gold">Request Inspection</button>
      </form>
      <div class="wa-box">
        <div><strong>Prefer WhatsApp?</strong><p>Chat with us directly for a faster response.</p></div>
        <a class="btn btn-wa" href="<?= e(wa_link('Hello! I am interested in your cars.')) ?>" target="_blank" rel="noopener">Chat on WhatsApp</a>
      </div>
    </div>
    <div class="info-list">
      <div class="info"><span>📞</span><div><h4>Phone</h4><a href="<?= e(tel(setting('phone'))) ?>"><?= e(setting('phone')) ?></a><?php if (setting('phone2')): ?><br><a href="<?= e(tel(setting('phone2'))) ?>"><?= e(setting('phone2')) ?></a><?php endif; ?></div></div>
      <div class="info"><span>✉️</span><div><h4>Email</h4><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a><?php if (setting('email2')): ?><br><a href="mailto:<?= e(setting('email2')) ?>"><?= e(setting('email2')) ?></a><?php endif; ?></div></div>
      <div class="info"><span>📍</span><div><h4>Address</h4><p><?= e(setting('address')) ?></p></div></div>
      <div class="info"><span>🕗</span><div><h4>Working Hours</h4><p><?= e(setting('hours_weekday')) ?><br><?= e(setting('hours_saturday')) ?><br><?= e(setting('hours_sunday')) ?></p></div></div>
      <iframe class="map" title="Map" loading="lazy" src="https://www.google.com/maps?q=<?= urlencode(setting('address')) ?>&output=embed"></iframe>
    </div>
  </div>
</section>
