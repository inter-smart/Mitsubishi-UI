<?php include "main.php"; ?>
  <title>Compare Variants | Mitsubishi Motors Libya</title>
  <meta name="description" content="Compare Mitsubishi variants in Libya side by side: engine, transmission, drivetrain and body.">
  <script>document.documentElement.classList.add('js','ip');</script>
  <link rel="stylesheet" href="assets/css/page-compare.min.css">
</head>
<body class="inner" data-header="solid" data-active="compare">
<?php include "includes/header.php"; ?>
<div id="pageWrapper" class="comparePage">
<section class="ph ph--forge" id="cmpHero">
  <div class="fg__trail" id="fgTrail" aria-hidden="true"><div class="fg__item"><img src="assets/img/story-l200.webp" alt="" width="2400" height="1194" decoding="async" loading="eager" draggable="false"></div><div class="fg__item"><img src="assets/img/story-outlander.webp" alt="" width="2560" height="1428" decoding="async" loading="eager" draggable="false"></div><div class="fg__item"><img src="assets/img/story-xpander.webp" alt="" width="2400" height="1128" decoding="async" loading="eager" draggable="false"></div><div class="fg__item"><img src="assets/img/story-destinator.webp" alt="" width="2400" height="1322" decoding="async" loading="eager" draggable="false"></div><div class="fg__item"><img src="assets/img/l200-ext.webp" alt="" width="2000" height="888" decoding="async" loading="eager" draggable="false"></div><div class="fg__item"><img src="assets/img/l200-hill.webp" alt="" width="1230" height="1076" decoding="async" loading="eager" draggable="false"></div><div class="fg__item"><img src="assets/img/drive.webp" alt="" width="2000" height="1333" decoding="async" loading="eager" draggable="false"></div><div class="fg__item"><img src="assets/img/web/Destinator.jpg" alt="" width="1280" height="896" decoding="async" loading="eager" draggable="false"></div><div class="fg__item"><img src="assets/img/web/Sportero.jpg" alt="" width="930" height="1076" decoding="async" loading="eager" draggable="false"></div></div>
  <p class="fg__mid" data-a>We don&rsquo;t just sell cars<br>We help you choose</p>
  <div class="fg__foot wrap">
    <h1 class="big ph__title" data-split>Compare <span class="accent">variants</span></h1>
    <p class="fg__lede" data-a>Choose up to four vehicles or variants and see exactly what changes, side by side.</p>
  </div>
</section>
<section class="cmp sec sec--paper" id="compare" aria-label="Vehicle comparison">
  <div class="wrap">
    <div class="cmp__bar"><div><h2 class="cmp__t">Variant comparison</h2><p class="lede">Pick a vehicle, then press + to add up to four of its variants side by side.</p></div>
      <label class="tog"><input type="checkbox" id="cmpDiffOnly"><span>Display the differences only</span></label></div>
    <div class="cmp__wrap"><div class="cmp__grid" id="cmpTable"></div></div>
    <p class="note">Note: Vehicle images are for representational purposes only and are not actual vehicle images</p>
    <p class="cmp__none" id="cmpNone" hidden>No confirmed differences between the selected vehicles.</p>
  </div>
</section>

<section class="cta" aria-labelledby="cta-t">
  <div class="cta__bg" data-parallax><img src="assets/img/drive.webp" alt="" width="2000" height="1333" loading="lazy" decoding="async"></div><div class="cta__shade"></div>
  <div class="wrap cta__in"><p class="eyebrow" data-a>Get in touch</p><h2 class="big cta__t" data-split id="cta-t">Found your variant?</h2><p class="lede" data-a>Tell us which one you prefer and we will take it from there.</p><div data-a><a class="btn btn--solid" href="contact">Enquire now <svg class="ic" aria-hidden="true"><use href="#i-arrow-right"/></svg></a></div></div>
</section>
<!-- Compare data: one <section> per model, one <div data-variant> per variant. The compare table is built from these attributes (id, trim, img, w, h, photo, then the spec rows). -->
<div id="cmpData" hidden>
  <section data-slug="xpander" data-name="Xpander">
    <div data-variant data-id="xpander" data-trim="Xpander" data-img="assets/cars/xpander.webp" data-photo="false" data-engine="1.5L" data-trans="Automatic" data-cyl="4" data-drive="2WD" data-fuel="On request" data-body="MPV" data-power="103 HP at 6,000 rpm" data-torque="141 Nm at 4,000 rpm" data-w="679" data-h="238"></div>
  </section>
  <section data-slug="outlander-sport" data-name="Outlander Sport">
    <div data-variant data-id="outlander-sport-p" data-trim="P Line" data-img="assets/cars/outlander-sport-p-line.webp" data-photo="false" data-engine="1.5L Petrol" data-trans="Automatic" data-cyl="4" data-drive="2WD" data-fuel="Petrol" data-body="Compact SUV" data-power="174 HP / 6,000 rpm" data-torque="279 Nm / 3,000 - 4,000 rpm" data-w="1410" data-h="580"></div>
    <div data-variant data-id="outlander-sport-h" data-trim="H Line" data-img="assets/cars/outlander-sport-h-line.webp" data-photo="false" data-engine="1.5L Petrol" data-trans="Automatic" data-cyl="4" data-drive="2WD" data-fuel="Petrol" data-body="Compact SUV" data-power="174 HP / 6,000 rpm" data-torque="279 Nm / 3,000 - 4,000 rpm" data-w="1369" data-h="534"></div>
    <div data-variant data-id="outlander-sport-m" data-trim="M Line" data-img="assets/cars/outlander-sport-m-line.webp" data-photo="false" data-engine="1.5L Petrol" data-trans="Automatic" data-cyl="4" data-drive="2WD" data-fuel="Petrol" data-body="Compact SUV" data-power="174 HP / 6,000 rpm" data-torque="279 Nm / 3,000 - 4,000 rpm" data-w="1423" data-h="588"></div>
  </section>
  <section data-slug="destinator" data-name="Destinator">
    <div data-variant data-id="destinator-p" data-trim="P Line" data-img="assets/cars/destinator-p-line.webp" data-photo="false" data-engine="1.5L Petrol" data-trans="Automatic" data-cyl="4" data-drive="2WD" data-fuel="Petrol" data-body="SUV" data-power="161 HP / 5,000 rpm" data-torque="250 Nm / 2,000 - 4,000 rpm" data-w="1318" data-h="542"></div>
    <div data-variant data-id="destinator-m" data-trim="M Line" data-img="assets/cars/destinator-m-line.webp" data-photo="false" data-engine="1.5L Petrol" data-trans="Automatic" data-cyl="4" data-drive="2WD" data-fuel="Petrol" data-body="SUV" data-power="161 HP / 5,000 rpm" data-torque="250 Nm / 2,000 - 4,000 rpm" data-w="1738" data-h="772"></div>
    <div data-variant data-id="destinator-h" data-trim="H Line" data-img="assets/cars/destinator-m-line-red.webp" data-photo="false" data-engine="1.5L Petrol" data-trans="Automatic" data-cyl="4" data-drive="2WD" data-fuel="Petrol" data-body="SUV" data-power="161 HP / 5,000 rpm" data-torque="250 Nm / 2,000 - 4,000 rpm" data-w="1738" data-h="772"></div>
  </section>
  <section data-slug="pajero-sport" data-name="Pajero Sport">
    <div data-variant data-id="pajero-sport" data-trim="Pajero Sport" data-img="assets/cars/pajero-sport.webp" data-photo="false" data-engine="2.4L Turbo Diesel" data-trans="Automatic" data-cyl="4" data-drive="Super Select 4WD-II" data-fuel="Diesel" data-body="Mid-size SUV" data-power="133 kW @ 3,500 rpm" data-torque="430 Nm @ 2,500 rpm" data-w="1042" data-h="409"></div>
  </section>
  <section data-slug="montero-sport" data-name="Montero Sport">
    <div data-variant data-id="montero-sport" data-trim="Montero Sport" data-img="assets/cars/montero-sport.webp" data-photo="false" data-engine="3.0L V6 MIVEC" data-trans="8-Speed Automatic" data-cyl="6" data-drive="2WD / 4WD" data-fuel="Petrol" data-body="SUV" data-power="215 HP / 6,000 rpm" data-torque="285 Nm / 4,000 rpm" data-w="1006" data-h="400"></div>
  </section>
  <section data-slug="outlander" data-name="Outlander">
    <div data-variant data-id="outlander" data-trim="Outlander" data-img="assets/cars/outlander.webp" data-photo="false" data-engine="1.5L Turbo Mild Hybrid" data-trans="CVT" data-cyl="4" data-drive="FWD / S-AWC AWD" data-fuel="Petrol" data-body="SUV" data-power="174 HP / 5,000 rpm" data-torque="279 Nm / 3,000 - 4,000 rpm" data-w="660" data-h="252"></div>
  </section>
  <section data-slug="l200" data-name="L200">
    <div data-variant data-id="l200-glx" data-trim="4WD GLX Diesel Double Cabin" data-img="assets/cars/l200-glx-diesel.webp" data-photo="false" data-engine="2.4L Diesel" data-trans="Manual" data-cyl="4" data-drive="4WD" data-fuel="Diesel" data-body="Double Cabin" data-power="148 HP / 3,500 rpm" data-torque="330 Nm / 1,500 - 3,000 rpm" data-w="1734" data-h="738"></div>
    <div data-variant data-id="l200-gl4" data-trim="4WD GL Diesel Double Cabin" data-img="assets/cars/l200-4wd-gl.webp" data-photo="false" data-engine="2.4L Diesel" data-trans="Manual" data-cyl="4" data-drive="4WD" data-fuel="Diesel" data-body="Double Cabin" data-power="148 HP / 3,500 rpm" data-torque="330 Nm / 1,500 - 3,000 rpm" data-w="1428" data-h="536"></div>
    <div data-variant data-id="l200-gl2" data-trim="2WD GL Diesel Double Cabin" data-img="assets/cars/l200-2wd-gl.webp" data-photo="false" data-engine="2.4L Diesel" data-trans="Manual" data-cyl="4" data-drive="2WD" data-fuel="Diesel" data-body="Double Cabin" data-power="148 HP / 3,500 rpm" data-torque="330 Nm / 1,500 - 3,000 rpm" data-w="1658" data-h="546"></div>
    <div data-variant data-id="l200-gls" data-trim="4WD GL Diesel Single Cabin" data-img="assets/cars/l200-gl-single.webp" data-photo="false" data-engine="2.4L Diesel" data-trans="Manual" data-cyl="4" data-drive="4WD" data-fuel="Diesel" data-body="Single Cabin" data-power="148 HP / 3,500 rpm" data-torque="330 Nm / 1,500 - 3,000 rpm" data-w="1397" data-h="541"></div>
    <div data-variant data-id="l200-gls-p" data-trim="4WD GLS Petrol Double Cabin" data-img="assets/cars/l200-gls-petrol.webp" data-photo="false" data-engine="2.4L Petrol" data-trans="Manual" data-cyl="4" data-drive="4WD" data-fuel="Petrol" data-body="Double Cabin" data-power="126 HP / 5,250 rpm" data-torque="194 Nm / 4,000 rpm" data-w="1430" data-h="558"></div>
    <div data-variant data-id="l200-gl-p" data-trim="4WD GL Petrol Double Cabin" data-img="assets/cars/l200-4wd-gl-petrol.webp" data-photo="false" data-engine="2.4L Petrol" data-trans="Manual" data-cyl="4" data-drive="4WD" data-fuel="Petrol" data-body="Double Cabin" data-power="126 HP / 5,250 rpm" data-torque="194 Nm / 4,000 rpm" data-w="1800" data-h="645"></div>
    <div data-variant data-id="l200-sportero" data-trim="Sportero Diesel Double Cabin" data-img="assets/cars/l200-sportero.webp" data-photo="false" data-engine="2.4L Diesel" data-trans="Automatic" data-cyl="4" data-drive="4WD" data-fuel="Diesel" data-body="Double Cabin" data-power="148 HP / 3,500 rpm" data-torque="330 Nm / 1,500 - 3,000 rpm" data-w="1400" data-h="600"></div>
  </section>
</div>
</div>
<?php include "includes/footer.php"; ?>
<script src="assets/js/trail.min.js"></script>
<script src="assets/js/inner.min.js"></script>
<?php include "includes/footer-end.php"; ?>
