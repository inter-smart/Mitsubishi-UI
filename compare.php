<?php
$title = 'Compare Variants | Mitsubishi Motors Libya';
$desc = 'Compare Mitsubishi variants in Libya side by side: engine, transmission, drivetrain and body.';
$active = 'compare';
$cssBundle = 'compare';
$hdr = 'solid';
$pageScripts = ['assets/js/trail.min.js'];
include "main.php"; ?>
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
    <p class="cmp__none" id="cmpNone" hidden>No confirmed differences between the selected vehicles.</p>
  </div>
</section>

<section class="cta" aria-labelledby="cta-t">
  <div class="cta__bg" data-parallax><img src="assets/img/drive.webp" alt="" width="2000" height="1333" loading="lazy" decoding="async"></div><div class="cta__shade"></div>
  <div class="wrap cta__in"><p class="eyebrow" data-a>Get in touch</p><h2 class="big cta__t" data-split id="cta-t">Found your variant?</h2><p class="lede" data-a>Tell us which one you prefer and we will take it from there.</p><div data-a><a class="btn btn--solid" href="contact.php">Enquire now <svg class="ic" aria-hidden="true"><use href="#i-arrow-right"/></svg></a></div></div>
</section>
<?php
/* variant images carry their real pixel size so the compare cards reserve the right shape before the picture loads */
$cmp = json_decode(<<<'JSON'
[{"slug":"destinator","name":"Destinator","variants":[{"id":"destinator-p","trim":"P Line","img":"assets/cars/destinator-p-line.png","photo":false,"engine":"1.5L Petrol","trans":"Automatic","cyl":"4","drive":"2WD","fuel":"Petrol","body":"SUV","power":"161 HP / 5,000 rpm","torque":"250 Nm / 2,000 - 4,000 rpm"},{"id":"destinator-m","trim":"M Line","img":"assets/cars/destinator-m-line.png","photo":false,"engine":"1.5L Petrol","trans":"Automatic","cyl":"4","drive":"2WD","fuel":"Petrol","body":"SUV","power":"161 HP / 5,000 rpm","torque":"250 Nm / 2,000 - 4,000 rpm"},{"id":"destinator-h","trim":"H Line","img":"assets/cars/destinator-m-line-red.png","photo":false,"engine":"1.5L Petrol","trans":"Automatic","cyl":"4","drive":"2WD","fuel":"Petrol","body":"SUV","power":"161 HP / 5,000 rpm","torque":"250 Nm / 2,000 - 4,000 rpm"}]},{"slug":"l200","name":"L200","variants":[{"id":"l200-glx","trim":"4WD GLX Diesel Double Cabin","img":"assets/cars/l200-glx-diesel.png","photo":false,"engine":"2.4L Diesel","trans":"Manual","cyl":"4","drive":"4WD","fuel":"Diesel","body":"Double Cabin","power":"148 HP / 3,500 rpm","torque":"330 Nm / 1,500 - 3,000 rpm"},{"id":"l200-gl4","trim":"4WD GL Diesel Double Cabin","img":"assets/cars/l200-4wd-gl.png","photo":false,"engine":"2.4L Diesel","trans":"Manual","cyl":"4","drive":"4WD","fuel":"Diesel","body":"Double Cabin","power":"148 HP / 3,500 rpm","torque":"330 Nm / 1,500 - 3,000 rpm"},{"id":"l200-gl2","trim":"2WD GL Diesel Double Cabin","img":"assets/cars/l200-2wd-gl.png","photo":false,"engine":"2.4L Diesel","trans":"Manual","cyl":"4","drive":"2WD","fuel":"Diesel","body":"Double Cabin","power":"148 HP / 3,500 rpm","torque":"330 Nm / 1,500 - 3,000 rpm"},{"id":"l200-gls","trim":"4WD GL Diesel Single Cabin","img":"assets/cars/l200-gl-single.png","photo":false,"engine":"2.4L Diesel","trans":"Manual","cyl":"4","drive":"4WD","fuel":"Diesel","body":"Single Cabin","power":"148 HP / 3,500 rpm","torque":"330 Nm / 1,500 - 3,000 rpm"},{"id":"l200-gls-p","trim":"4WD GLS Petrol Double Cabin","img":"assets/cars/l200-gls-petrol.png","photo":false,"engine":"2.4L Petrol","trans":"Manual","cyl":"4","drive":"4WD","fuel":"Petrol","body":"Double Cabin","power":"126 HP / 5,250 rpm","torque":"194 Nm / 4,000 rpm"},{"id":"l200-gl-p","trim":"4WD GL Petrol Double Cabin","img":"assets/cars/l200-4wd-gl-petrol.png","photo":false,"engine":"2.4L Petrol","trans":"Manual","cyl":"4","drive":"4WD","fuel":"Petrol","body":"Double Cabin","power":"126 HP / 5,250 rpm","torque":"194 Nm / 4,000 rpm"},{"id":"l200-sportero","trim":"Sportero Diesel Double Cabin","img":"assets/cars/l200-sportero.png","photo":false,"engine":"2.4L Diesel","trans":"Automatic","cyl":"4","drive":"4WD","fuel":"Diesel","body":"Double Cabin","power":"148 HP / 3,500 rpm","torque":"330 Nm / 1,500 - 3,000 rpm"}]},{"slug":"outlander","name":"Outlander","variants":[{"id":"outlander-p","trim":"Outlander Sport P Line","img":"assets/cars/outlander-sport-p-line.png","photo":false,"engine":"1.5L Petrol","trans":"Automatic","cyl":"4","drive":"2WD","fuel":"Petrol","body":"Compact SUV","power":"174 HP / 6,000 rpm","torque":"279 Nm / 3,000 - 4,000 rpm"},{"id":"outlander-h","trim":"Outlander Sport H Line","img":"assets/cars/outlander-sport-h-line.png","photo":false,"engine":"1.5L Petrol","trans":"Automatic","cyl":"4","drive":"2WD","fuel":"Petrol","body":"Compact SUV","power":"174 HP / 6,000 rpm","torque":"279 Nm / 3,000 - 4,000 rpm"},{"id":"outlander-m","trim":"Outlander Sport M Line","img":"assets/cars/outlander-sport-m-line.png","photo":false,"engine":"1.5L Petrol","trans":"Automatic","cyl":"4","drive":"2WD","fuel":"Petrol","body":"Compact SUV","power":"174 HP / 6,000 rpm","torque":"279 Nm / 3,000 - 4,000 rpm"}]},{"slug":"xpander","name":"Xpander","variants":[{"id":"xpander","trim":"Xpander","img":"assets/cars/xpander.png","photo":false,"engine":"1.5L","trans":"Automatic","cyl":"4","drive":"2WD","fuel":"On request","body":"MPV","power":"103 HP at 6,000 rpm","torque":"141 Nm at 4,000 rpm"}]},{"slug":"pajero-sport","name":"Pajero Sport","variants":[{"id":"pajero-sport","trim":"Pajero Sport","img":"assets/cars/pajero-sport.png","photo":false,"engine":"2.4L Turbo Diesel","trans":"Automatic","cyl":"4","drive":"Super Select 4WD-II","fuel":"Diesel","body":"Mid-size SUV","power":"133 kW @ 3,500 rpm","torque":"430 Nm @ 2,500 rpm"}]}]
JSON, true);
foreach ($cmp as &$model) {
    foreach ($model['variants'] as &$v) {
        $size = @getimagesize(__DIR__ . '/' . $v['img']);
        if ($size) {
            [$v['w'], $v['h']] = $size;
        }
    }
}
unset($model, $v);
?>
<script nonce="<?= $mmkNonce ?>">window.MMK_COMPARE=<?= json_encode($cmp, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>;</script>
</div>
<?php include "./includes/footer.php"; ?>
