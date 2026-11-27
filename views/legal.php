<?php $title = ($kind === 'privacy' ? 'Privacy Policy' : 'Terms of Service') . ' | Fran Don Global Links Motors Ltd'; ?>
<section class="page-head"><div class="wrap"><h1><?= $kind === 'privacy' ? 'Privacy Policy' : 'Terms of Service' ?></h1></div></section>
<section class="section tight"><div class="wrap prose">
<?php if ($kind === 'privacy'): ?>
  <p>Fran Don Global Links Motors Ltd ("FDGLM") respects your privacy. This policy explains what we collect when you use this website.</p>
  <h3>Information we collect</h3><p>When you send an enquiry, book an inspection or submit a sell/swap request, we collect the details you provide, such as your name, phone number, email address and message.</p>
  <h3>How we use it</h3><p>We use your details only to respond to your enquiry, arrange inspections and keep you informed about the vehicle you asked about. We do not sell your information.</p>
  <h3>Saved cars</h3><p>Cars you save are stored in your own browser and are not sent to us.</p>
  <h3>Contact</h3><p>For questions about your data, email <a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a>.</p>
<?php else: ?>
  <p>By using this website you agree to these terms.</p>
  <h3>Listings</h3><p>We make every effort to keep vehicle details, photos and prices accurate, but listings may change without notice and are subject to availability. Final details are confirmed at inspection.</p>
  <h3>Prices</h3><p>Prices are in Nigerian Naira and may change. Any payment estimate shown on this site is indicative only and is not an offer of credit.</p>
  <h3>Inspections and purchases</h3><p>A vehicle is only reserved once payment terms have been agreed in writing with FDGLM. Always make payments to official FDGLM accounts confirmed by our team.</p>
  <h3>Contact</h3><p>Questions about these terms: <a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a>.</p>
<?php endif; ?>
</div></section>
