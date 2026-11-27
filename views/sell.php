<?php $title = 'Sell or Swap Your Car | FDGLM'; ?>
<section class="page-head"><div class="wrap"><h1>Sell or Swap Your Car</h1><p>Get a fair offer for your vehicle, or trade it in towards your next car.</p></div></section>
<section class="section">
  <div class="wrap contact">
    <div class="panel">
      <form method="post" action="/enquire" class="form">
        <?= csrf_field() ?><input type="hidden" name="type" value="sell"><input type="hidden" name="back" value="/sell"><input type="hidden" name="subject" value="Sell / swap request">
        <input class="hp" name="website" tabindex="-1" autocomplete="off">
        <div class="two"><label>Full Name *<input name="name" required></label><label>Phone Number *<input name="phone" type="tel" required></label></div>
        <label>Email<input name="email" type="email"></label>
        <div class="two"><label>Vehicle (make &amp; model) *<input name="vehicle" required placeholder="e.g. Toyota Corolla"></label><label>Year<input name="year" type="number" min="1990" max="<?= date('Y') + 1 ?>"></label></div>
        <div class="two"><label>Mileage<input name="mileage" placeholder="e.g. 80,000 km"></label><label>Asking price (₦)<input name="asking" placeholder="e.g. 12,000,000"></label></div>
        <label class="check"><input type="checkbox" name="swap" value="1"> I want to swap it for another car</label>
        <label>Anything else about the car?<textarea name="message" rows="4" placeholder="Condition, documents, location…"></textarea></label>
        <button class="btn btn-gold">Submit for Valuation</button>
      </form>
    </div>
    <div class="info-list">
      <div class="info"><span>💰</span><div><h4>Fair valuation</h4><p>We assess your car against current market prices.</p></div></div>
      <div class="info"><span>🔁</span><div><h4>Easy swap</h4><p>Trade in your car and pay only the difference on your next one.</p></div></div>
      <div class="info"><span>⚡</span><div><h4>Quick response</h4><p>Our team contacts you within one working day.</p></div></div>
      <div class="wa-box"><div><strong>Send photos on WhatsApp</strong><p>Speed things up by sharing pictures of the car.</p></div>
        <a class="btn btn-wa" href="<?= e(wa_link('Hello FDGLM, I want to sell/swap my car.')) ?>" target="_blank" rel="noopener">Open WhatsApp</a></div>
    </div>
  </div>
</section>
