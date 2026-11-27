<?php
$hero = setting('hero');
$brandCounts = [];
foreach (db_all("SELECT brand, COUNT(*) AS n FROM cars WHERE status <> 'hidden' GROUP BY brand ORDER BY COUNT(*) DESC, brand") as $r) $brandCounts[$r['brand']] = (int)$r['n'];
$typeCopy = ['Sedan' => 'Refined everyday comfort', 'SUV' => 'Space, comfort and presence', 'Luxury' => 'Flagship performance and finish', 'Commercial' => 'Pickups built to work'];
?>
<section class="hero">
  <div class="hero-bg" style="background-image:url('<?= e($hero) ?>')" role="img" aria-label="FDGLM showroom"></div>
  <div class="wrap hero-in">
    <div class="hero-kicker"><i></i><?= (int)$stockCount ?> cars ready to drive away in Lekki</div>
    <h1><span><em>Trusted cars.</em></span><span><em>Honest deals.</em></span><span><em>Across Nigeria.</em></span></h1>
    <div class="hero-row">
      <p class="lead">Foreign-used and brand new vehicles, inspected before they are listed and sold with clear paperwork. Come see them at our showroom or have one delivered to your state.</p>
      <div class="hero-proof">
        <div><b>500+</b><small>Cars sold</small></div>
        <div><b>10+ yrs</b><small>In the trade</small></div>
        <div><b>36</b><small>States delivered</small></div>
      </div>
    </div>
    <form class="console" action="/cars" method="get" role="search">
      <label class="field"><span>Search</span><input name="q" placeholder="Make, model or keyword"></label>
      <label class="field"><span>Brand</span><select name="brand"><option value="">Any brand</option><?php foreach ($brands as $b): ?><option><?= e($b) ?></option><?php endforeach; ?></select></label>
      <label class="field"><span>Body type</span><select name="category"><option value="">Any type</option><?php foreach (CATEGORIES as $k => $l): ?><option value="<?= $k ?>"><?= $l ?></option><?php endforeach; ?></select></label>
      <label class="field"><span>Budget</span><select name="max"><option value="">Any budget</option><option value="30000000">Up to ₦30M</option><option value="50000000">Up to ₦50M</option><option value="80000000">Up to ₦80M</option><option value="150000000">Up to ₦150M</option></select></label>
      <button class="btn btn-primary btn-lg"><?= icon('search', 18) ?>Show cars</button>
    </form>
  </div>
</section>

<nav class="brand-rail" aria-label="Shop by brand">
  <div class="wrap">
    <small>Shop by brand</small>
    <?php foreach ($brandCounts as $b => $n): ?><a href="/cars?brand=<?= urlencode($b) ?>"><?= e($b) ?><sup><?= $n ?></sup></a><?php endforeach; ?>
  </div>
</nav>

<section class="section">
  <div class="wrap">
    <div class="head">
      <div><h2>In the showroom now</h2><p>Every car here is on our floor in Lekki. Tap one for photos, full specs and to book a viewing.</p></div>
      <a href="/cars" class="btn btn-outline">See all <?= (int)$stockCount ?> cars</a>
    </div>
    <div class="showcase">
      <?php foreach ($featured as $car) include VIEWS . '/partials/card.php'; ?>
    </div>
  </div>
</section>

<section class="section bg-porcelain">
  <div class="wrap">
    <div class="head">
      <div><h2>Shop by body type</h2><p>From everyday sedans to full-size luxury, every body type is in stock and ready to view in Lekki.</p></div>
    </div>
    <div class="bodies">
      <?php foreach (CATEGORIES as $key => $label): $c = $cats[$key] ?? ['n' => 0, 'from' => 0, 'img' => null]; ?>
        <a class="body-tile<?= $c['n'] ? '' : ' is-empty' ?>" href="/cars?category=<?= urlencode($key) ?>">
          <?php if ($c['img']): ?><img src="<?= e($c['img']) ?>" alt="" loading="lazy" decoding="async"><?php endif; ?>
          <span class="body-count"><?= $c['n'] ?> in stock</span>
          <span class="body-info">
            <strong><?= $label ?></strong>
            <small><?= e($typeCopy[$key]) ?></small>
            <?php if ($c['n']): ?><span class="body-from">From <b><?= naira($c['from']) ?></b></span><?php else: ?><span class="body-from">Ask us to source one</span><?php endif; ?>
          </span>
          <span class="body-go" aria-hidden="true"><?= icon('right', 20) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap promise">
    <div class="promise-statement">
      <h2>Buying a car in Nigeria should not feel like a gamble.</h2>
      <p>For over ten years, Fran Don Global Links Motors Ltd has sold cars the straightforward way: real photos, honest descriptions, prices without hidden costs, and a team that still picks up the phone after you've paid.</p>
      <div class="figures">
        <div><b>500+</b><span>Cars sold to families and businesses</span></div>
        <div><b>98%</b><span>Customers who would buy from us again</span></div>
        <div><b>10+</b><span>Years in the Nigerian car trade</span></div>
        <div><b>36</b><span>States we have delivered to</span></div>
      </div>
    </div>
    <ul class="promises">
      <li><span class="ic-wrap"><?= icon('shield', 22) ?></span><div><h3>Inspected before listing</h3><p>Engine, gearbox, body and documents are checked before a car goes on sale.</p></div></li>
      <li><span class="ic-wrap"><?= icon('award', 22) ?></span><div><h3>Clean Tokunbo and brand new stock</h3><p>We source quality foreign-used and new vehicles, most with full customs duty paid.</p></div></li>
      <li><span class="ic-wrap"><?= icon('truck', 22) ?></span><div><h3>Delivered to your state</h3><p>Pick up from Lekki or have your car delivered safely to any part of Nigeria.</p></div></li>
      <li><span class="ic-wrap"><?= icon('headset', 22) ?></span><div><h3>Support after the sale</h3><p>Questions about papers, servicing or your next upgrade? Call or WhatsApp us any time.</p></div></li>
    </ul>
  </div>
</section>

<section class="section bg-green">
  <div class="wrap">
    <div class="head"><div><h2>How buying from us works</h2><p style="color:rgba(255,255,255,.7)">Most customers drive away within a few days of their first message.</p></div></div>
    <ol class="process">
      <li><h3>Pick a car</h3><p>Browse the stock online with real photos, prices and specs.</p></li>
      <li><h3>See it in person</h3><p>Book an inspection at the showroom, or ask for a live video walk-around.</p></li>
      <li><h3>Agree and pay</h3><p>Clear pricing, proper documents and payment only to official FDGLM accounts.</p></li>
      <li><h3>Drive or get delivery</h3><p>Drive off the same day or we deliver it to your door.</p></li>
    </ol>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="head"><div><h2>What our customers say</h2></div></div>
    <div class="quotes">
      <?php foreach ($testimonials as $t): ?>
        <figure class="quote">
          <blockquote>“<?= e($t['quote']) ?>”</blockquote>
          <figcaption><span class="avatar"><?= e(mb_substr($t['name'], 0, 1)) ?></span><div><strong><?= e($t['name']) ?></strong><small><?= e($t['city']) ?></small></div></figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section pt-0">
  <div class="wrap">
    <div class="visit">
      <div class="visit-text">
        <h2>Come see the cars in person</h2>
        <p>Book a time and we'll have your shortlist ready, washed and parked out front when you arrive.</p>
        <div class="visit-info">
          <span><?= icon('pin', 18) ?><?= e(setting('address')) ?></span>
          <span><?= icon('clock', 18) ?>Mon to Fri 8am to 6pm, Sat 9am to 5pm</span>
        </div>
        <div class="visit-actions">
          <a href="/contact#inspection" class="btn btn-light btn-lg"><?= icon('calendar', 18) ?>Book an inspection</a>
          <a href="<?= e(wa_link('Hello FDGLM, I would like to visit the showroom.')) ?>" target="_blank" rel="noopener" class="btn btn-wa btn-lg"><?= icon('whatsapp', 18) ?>WhatsApp us</a>
        </div>
      </div>
      <div class="visit-img" style="background-image:url('<?= e($hero) ?>')"></div>
    </div>
  </div>
</section>
