<?php $hero = setting('hero'); $catIcons = ['Sedan' => '🚗', 'SUV' => '🚙', 'Luxury' => '✨', 'Commercial' => '🚐']; ?>
<section class="hero" style="background-image:linear-gradient(100deg,rgba(8,11,18,.94) 0%,rgba(8,11,18,.78) 45%,rgba(8,11,18,.25) 100%),url('<?= e($hero) ?>')">
  <div class="wrap hero-in">
    <span class="eyebrow">⭐ Nigeria's Trusted Auto Dealer</span>
    <h1>Trusted Car Sales &amp; Auto Deals <span class="gold">Across Nigeria</span></h1>
    <p class="lead">Discover premium foreign-used and brand new vehicles at competitive prices. Quality you can trust, service you can rely on.</p>
    <form class="search-box" action="/cars" method="get">
      <input name="q" placeholder="Search make, model or keyword…" aria-label="Search">
      <select name="brand" aria-label="Brand"><option value="">Any brand</option><?php foreach ($brands as $b): ?><option><?= e($b) ?></option><?php endforeach; ?></select>
      <select name="max" aria-label="Max price">
        <option value="">Any budget</option><option value="30000000">Up to ₦30M</option><option value="50000000">Up to ₦50M</option>
        <option value="80000000">Up to ₦80M</option><option value="150000000">Up to ₦150M</option>
      </select>
      <button class="btn btn-gold">Search Cars</button>
    </form>
    <div class="hero-stats">
      <div><strong>500+</strong><span>Cars Sold</span></div>
      <div><strong>10+</strong><span>Years Experience</span></div>
      <div><strong>98%</strong><span>Happy Customers</span></div>
      <div><strong>36</strong><span>States Covered</span></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="section-head"><h2>Browse by Category</h2><p>Find the perfect vehicle for your needs</p></div>
    <div class="cats">
      <?php foreach (CATEGORIES as $key => $label): ?>
        <a class="cat" href="/cars?category=<?= urlencode($key) ?>">
          <span class="cat-icon"><?= $catIcons[$key] ?></span>
          <strong><?= $label ?></strong>
          <small><?= (int)($counts[$key] ?? 0) ?> vehicle<?= ($counts[$key] ?? 0) == 1 ? '' : 's' ?> · View all →</small>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="wrap">
    <div class="section-head row-head">
      <div><h2>Featured Vehicles</h2><p>Hand-picked selection of quality cars</p></div>
      <a href="/cars" class="btn btn-outline">View All Cars →</a>
    </div>
    <div class="grid">
      <?php foreach ($featured as $car) include VIEWS . '/partials/card.php'; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="section-head"><h2>Why Choose FDGLM?</h2><p>We are committed to providing you with the best car buying experience in Nigeria</p></div>
    <div class="features">
      <div class="feature"><span>🛡️</span><h3>Verified Vehicles</h3><p>Every car undergoes thorough inspection and verification before listing.</p></div>
      <div class="feature"><span>🏅</span><h3>Quality Guaranteed</h3><p>We source only the best foreign-used and brand new vehicles.</p></div>
      <div class="feature"><span>🚚</span><h3>Nationwide Delivery</h3><p>Safe and reliable delivery to any location in Nigeria.</p></div>
      <div class="feature"><span>🎧</span><h3>Customer Support</h3><p>24/7 support to assist you before, during, and after purchase.</p></div>
    </div>
  </div>
</section>

<section class="section section-dark">
  <div class="wrap">
    <div class="section-head"><h2>How It Works</h2><p>From browsing to driving away — simple and transparent</p></div>
    <div class="steps">
      <div class="step"><b>1</b><h3>Choose your car</h3><p>Browse verified listings with real photos, prices and specs.</p></div>
      <div class="step"><b>2</b><h3>Book an inspection</h3><p>Pick a date and come see it at our Lekki showroom, or ask for a video call.</p></div>
      <div class="step"><b>3</b><h3>Pay securely</h3><p>Transparent pricing, proper documentation and no hidden costs.</p></div>
      <div class="step"><b>4</b><h3>Drive or get it delivered</h3><p>Drive off the same day or get delivery to any state in Nigeria.</p></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="section-head"><h2>What Our Customers Say</h2><p>Real reviews from satisfied customers</p></div>
    <div class="testimonials">
      <?php foreach ($testimonials as $t): ?>
        <figure class="testimonial">
          <div class="stars">★★★★★</div>
          <blockquote>“<?= e($t['quote']) ?>”</blockquote>
          <figcaption><span class="avatar"><?= e(mb_substr($t['name'], 0, 1)) ?></span><div><strong><?= e($t['name']) ?></strong><small><?= e($t['city']) ?></small></div></figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="cta">
      <div>
        <h2>Ready to Find Your Dream Car?</h2>
        <p>Browse our collection or contact us for personalised assistance. We're here to help you drive away in your perfect vehicle.</p>
      </div>
      <div class="cta-actions">
        <a href="/cars" class="btn btn-gold">Browse All Cars</a>
        <a href="/contact#inspection" class="btn btn-ghost">Book Inspection</a>
        <a href="/sell" class="btn btn-ghost">Sell / Swap Your Car</a>
      </div>
    </div>
  </div>
</section>
