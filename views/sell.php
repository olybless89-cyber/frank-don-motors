<?php $title = 'Sell or swap your car | Fran Don Global Links Motors Ltd'; ?>
<section class="page-head">
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a>/<span>Sell or swap</span></nav>
    <h1>Sell or swap your car</h1>
    <p>Get a fair offer for your vehicle, or trade it in and pay only the difference on your next car.</p>
  </div>
</section>
<section class="section">
  <div class="wrap contact">
    <div class="panel">
      <form method="post" action="/enquire" class="form">
        <?= csrf_field() ?><input type="hidden" name="type" value="sell"><input type="hidden" name="back" value="/sell"><input type="hidden" name="subject" value="Sell / swap request">
        <input class="hp" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
        <div class="two"><label>Full name<input name="name" required autocomplete="name"></label><label>Phone number<input name="phone" type="tel" required autocomplete="tel"></label></div>
        <label>Email (optional)<input name="email" type="email" autocomplete="email"></label>
        <div class="two"><label>Make and model<input name="vehicle" required placeholder="e.g. Toyota Corolla"></label><label>Year<input name="year" type="number" min="1990" max="<?= date('Y') + 1 ?>"></label></div>
        <div class="two"><label>Mileage<input name="mileage" placeholder="e.g. 80,000 km"></label><label>Asking price (₦)<input name="asking" placeholder="e.g. 12,000,000"></label></div>
        <label class="check"><input type="checkbox" name="swap" value="1"> I'd like to swap it for one of your cars</label>
        <label>Anything else we should know?<textarea name="message" rows="4" placeholder="Condition, documents, location"></textarea></label>
        <button class="btn btn-wa btn-lg"><?= icon('whatsapp', 18) ?>Send on WhatsApp</button>
        <p class="form-note">This opens WhatsApp with your car details ready to send.</p>
      </form>
    </div>
    <div class="info-list">
      <div class="info"><span><?= icon('cash', 21) ?></span><div><h4>A fair valuation</h4><p>We price your car against what similar cars are selling for today.</p></div></div>
      <div class="info"><span><?= icon('swap', 21) ?></span><div><h4>Simple swaps</h4><p>Trade in your car and pay only the difference on your next one.</p></div></div>
      <div class="info"><span><?= icon('bolt', 21) ?></span><div><h4>Quick response</h4><p>Our team contacts you within one working day.</p></div></div>
      <div class="wa-box"><div><strong>Send photos on WhatsApp</strong><p>Pictures of the car help us give you an offer faster.</p></div>
        <a class="btn btn-wa" href="<?= e(wa_link('Hello FDGLM, I want to sell/swap my car.')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 18) ?>Send photos</a></div>
    </div>
  </div>
</section>
