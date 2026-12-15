</main>
<footer class="footer">
  <div class="wrap">
    <div class="footer__main">
      <div class="footer__id">
        <div class="footer__brand"><a class="footer__logo footer__logo--main" href="<?= $top ?>" aria-label="Mitsubishi Motors Libya"><img src="assets/img/logo-main.png" alt="Mitsubishi Motors, Drive your Ambition" width="201" height="186" loading="lazy"></a></div>
        <ul class="footer__social">
          <li><a href="https://www.facebook.com/Middle-East-Group-101187085923646" target="_blank" rel="noopener" aria-label="Facebook"><svg class="ic"><use href="#i-facebook"/></svg></a></li>
          <li><a href="https://www.instagram.com/official.middleeastgrp/" target="_blank" rel="noopener" aria-label="Instagram"><svg class="ic"><use href="#i-instagram"/></svg></a></li>
          <li><a href="https://www.linkedin.com/company/middle-east-grp/" target="_blank" rel="noopener" aria-label="LinkedIn"><svg class="ic"><use href="#i-linkedin"/></svg></a></li>
        </ul>
      </div>
      <nav class="footer__grid" aria-label="Footer">
        <div class="footer__col">
          <h3>Explore</h3>
          <ul>
            <li><a href="vehicles.php">Cars</a></li>
            <li><a href="parts.php">Parts</a></li>
            <li><a href="fleet.php">Fleet</a></li>
            <li><a href="media.php">Media</a></li>
          </ul>
        </div>
        <div class="footer__col">
          <h3>Company</h3>
          <ul>
            <li><a href="about.php">About Us</a></li>
            <li><a href="compare.php">Compare</a></li>
            <li><a href="contact.php">Contact Us</a></li>
          </ul>
        </div>
        <div class="footer__col">
          <h3>Legal information</h3>
          <ul>
            <li><a href="privacy-policy.php">Privacy Policy</a></li>
            <li><a href="terms-and-conditions.php">Terms and Conditions</a></li>
            <li><a href="data-protection.php">Data Protection</a></li>
            <li><a href="legal-disclaimer.php">Legal Disclaimer</a></li>
          </ul>
        </div>
      </nav>
    </div>
    <div class="footer__base">
      <p>&copy; Mitsubishi Motors Corporation 2026. All rights reserved.</p>
      <p class="footer__credit">Designed by: <img src="assets/img/inter.png" alt="" width="10" height="13" loading="lazy"><b>iNTERSMART</b></p>
    </div>
  </div>
</footer>
<nav class="dock" id="dock" aria-label="Quick contact">
  <a href="#" data-wa target="_blank" rel="noopener" class="dock__wa"><svg class="ic" aria-hidden="true"><use href="#i-whatsapp"/></svg><span>WhatsApp</span></a>
<?php if ($home) : ?>
  <a href="#" data-tel class="dock__call"><svg class="ic" aria-hidden="true"><use href="#i-phone"/></svg><span>Call us</span></a>
  <a href="#contact" class="dock__enq" data-enquiry><svg class="ic" aria-hidden="true"><use href="#i-mail"/></svg><span>Enquire</span></a>
<?php else : ?>
  <a href="tel:+218918804961" class="dock__call"><svg class="ic" aria-hidden="true"><use href="#i-phone"/></svg><span>Call us</span></a>
  <a href="contact.php" class="dock__enq"><svg class="ic" aria-hidden="true"><use href="#i-mail"/></svg><span>Enquire</span></a>
<?php endif; ?>
</nav>
<?php if (!$home) : ?>
<script nonce="<?= $mmkNonce ?>">window.MMK_NAV=[{"slug":"destinator","name":"Destinator","kind":"SUV","img":"assets/cars/destinator-m-line.webp","ar":0.444},{"slug":"l200","name":"L200","kind":"Pickup","img":"assets/cars/l200-glx-diesel.webp","ar":0.426},{"slug":"outlander","name":"Outlander","kind":"SUV","img":"assets/cars/outlander-sport-h-line-hd.webp","ar":0.382},{"slug":"xpander","name":"Xpander","kind":"Family MPV","img":"assets/cars/xpander.webp","ar":0.3505},{"slug":"pajero-sport","name":"Pajero Sport","kind":"SUV","img":"assets/cars/pajero-sport.webp","ar":0.3925}];</script>
<?php endif; ?>
<script src="vendor/gsap.min.js"></script>
<script src="vendor/ScrollTrigger.min.js"></script>
<script src="<?= asset('assets/js/config.js') ?>"></script>
<?php if ($home) : ?>
<script src="<?= asset('assets/js/data.min.js') ?>"></script>
<script src="<?= asset('assets/js/main.min.js') ?>"></script>
<?php else : ?>
<?php foreach ($pageScripts as $src) : ?>
<script src="<?= asset($src) ?>"></script>
<?php endforeach; ?>
<script src="<?= asset('assets/js/inner.min.js') ?>"></script>
<?php endif; ?>
<script src="<?= asset('assets/js/megacar.min.js') ?>"></script>
<script src="<?= asset('assets/js/enquire.min.js') ?>"></script>
</body>
</html>
