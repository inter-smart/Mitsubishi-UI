<?php include "main.php"; ?>
  <title>Mitsubishi Motors Libya | Drive your Ambition</title>
  <meta name="description" content="Explore the full Mitsubishi range in Libya: Outlander, Destinator, XForce, Montero Sport, L200 and more. Genuine parts, service centres and fleet solutions.">
  <script>document.documentElement.classList.add('js');if(matchMedia('(min-width: 1024px) and (min-height: 600px)').matches)document.documentElement.classList.add('snap');</script>
  <link rel="preload" href="assets/cars/destinator-m-line.webp" as="image">
  <link rel="stylesheet" href="assets/css/page-home.min.css">
</head>
<body data-active="home">
<?php include "includes/header.php"; ?>
<div id="pageWrapper" class="homePage">
    <!-- 2. HERO -->
    <section class="hero" id="top" aria-labelledby="hero-title">
      <div class="hero__media" aria-hidden="true">
        <video class="hero__video" id="heroVideo" muted loop playsinline preload="auto" data-src="assets/video/hero.mp4" tabindex="-1">
        </video>
      </div>
      <div class="hero__shade" aria-hidden="true"></div>
      <div class="hero__content wrap">
        <p class="eyebrow hero__eyebrow" data-hero>Mitsubishi Motors Libya</p>
        <h1 class="hero__title" id="hero-title" data-split>Drive your <span class="accent">Ambition</span></h1>
        <div class="hero__row" data-hero>
          <p class="hero__lead">Explore the full Mitsubishi range in Libya, from compact city cars to rugged pickups.</p>
          <div class="hero__cta">
            <a class="btn btn--solid" href="vehicles">Explore the range <svg class="ic"><use href="#i-arrow-right"/></svg></a>
            <a class="btn btn--line" href="#contact">Make an enquiry</a>
          </div>
        </div>
      </div>
      <a class="scrollcue" href="#cars" aria-label="Scroll to content"><span>Scroll</span><i></i></a>
    </section>

    <!-- 4. CAR SHOWCASE -->
    <section class="showcase" id="cars" aria-label="Mitsubishi models">
      <div class="wrap">
        <div class="stage" id="stage" role="region" aria-roledescription="carousel" aria-label="Mitsubishi models carousel" tabindex="0">
          <div class="stage__info">
            <p class="stage__no" id="scNo" aria-hidden="true">01</p>
            <h2 class="stage__name" id="scName">Destinator</h2>
            <p class="stage__intro" id="scIntro"></p>
            <p class="stage__price" id="scPrice"></p>
            <div class="stage__cta">
              <a class="btn btn--ghost" id="scEnquire" href="#contact">Enquire now</a>
            </div>
          </div>
          <div class="stage__specs details" id="details">
            <div class="details__tabs" role="tablist" aria-label="Vehicle information">
              <button type="button" role="tab" id="dtTab-design" aria-controls="dtPanel" aria-selected="true" data-dt="design">Design</button>
              <button type="button" role="tab" id="dtTab-performance" aria-controls="dtPanel" aria-selected="false" tabindex="-1" data-dt="performance">Performance</button>
              <button type="button" role="tab" id="dtTab-safety" aria-controls="dtPanel" aria-selected="false" tabindex="-1" data-dt="safety">Safety</button>
              <button type="button" role="tab" id="dtTab-comfort" aria-controls="dtPanel" aria-selected="false" tabindex="-1" data-dt="comfort">Comfort</button>
            </div>
            <div class="details__panel" id="dtPanel" role="tabpanel" aria-labelledby="dtTab-design" tabindex="0">
              <dl class="details__grid" id="dtGrid"></dl>
            </div>
            <!-- Per-model "Explore details" content. The tabs above show the matching <dl> for the selected vehicle. -->
            <div id="dtData" hidden>
          <div data-model="xpander">
            <dl data-tab="design"><div><dt>Model</dt><dd>Xpander</dd></div><div><dt>Body</dt><dd>MPV</dd></div><div><dt>Seating</dt><dd>7 seats</dd></div><div><dt>Wheels</dt><dd>Alloy</dd></div></dl>
            <dl data-tab="performance"><div><dt>Engine</dt><dd>1.5 L</dd></div><div><dt>Power</dt><dd>103 hp</dd></div><div><dt>Torque</dt><dd>141 Nm</dd></div><div><dt>Transmission</dt><dd>Automatic</dd></div><div><dt>Drive</dt><dd>FWD</dd></div><div><dt>Fuel</dt><dd>Petrol</dd></div></dl>
            <dl data-tab="safety"><div><dt>Braking</dt><dd>ABS + EBD + BA</dd></div><div><dt>Stability</dt><dd>ASC + TCL</dd></div><div><dt>Airbags</dt><dd>Driver &amp; passenger SRS</dd></div><div><dt>Driver assist</dt><dd>Hill Start Assist</dd></div></dl>
            <dl data-tab="comfort"><div><dt>Climate</dt><dd>A/C + rear air circulator</dd></div><div><dt>Infotainment</dt><dd>Smartphone-link Display Audio</dd></div><div><dt>Seating</dt><dd>7 seats</dd></div><div><dt>Access</dt><dd>Keyless, push-button start</dd></div></dl>
          </div>
          <div data-model="outlander-sport">
            <dl data-tab="design"><div><dt>Model</dt><dd>Outlander Sport</dd></div><div><dt>Trim</dt><dd>M Line</dd></div><div><dt>Body</dt><dd>Compact SUV</dd></div><div><dt>Wheels</dt><dd>17-inch alloy</dd></div></dl>
            <dl data-tab="performance"><div><dt>Engine</dt><dd>1.5 L</dd></div><div><dt>Power</dt><dd>174 hp</dd></div><div><dt>Torque</dt><dd>279 Nm</dd></div><div><dt>Transmission</dt><dd>Automatic</dd></div><div><dt>Drive</dt><dd>2WD</dd></div><div><dt>Fuel</dt><dd>Petrol</dd></div></dl>
            <dl data-tab="safety"><div><dt>Braking</dt><dd>ABS + EBD + BA</dd></div><div><dt>Stability</dt><dd>ASC + TCL</dd></div><div><dt>Assist</dt><dd>Hill Start Assist</dd></div><div><dt>Airbags</dt><dd>Driver, passenger, side &amp; curtain</dd></div></dl>
            <dl data-tab="comfort"><div><dt>Climate</dt><dd>Manual climate control</dd></div><div><dt>Infotainment</dt><dd>8&quot; Smartphone-link Display Audio</dd></div><div><dt>Seating</dt><dd>5 seats</dd></div><div><dt>Access</dt><dd>Keyless, push-button start</dd></div></dl>
          </div>
          <div data-model="destinator-m-line">
            <dl data-tab="design"><div><dt>Model</dt><dd>Destinator</dd></div><div><dt>Trim</dt><dd>M Line</dd></div><div><dt>Roof</dt><dd>Two-tone</dd></div><div><dt>Wheels</dt><dd>Alloy</dd></div></dl>
            <dl data-tab="performance"><div><dt>Engine</dt><dd>1.5 L Turbo</dd></div><div><dt>Power</dt><dd>161 hp</dd></div><div><dt>Torque</dt><dd>250 Nm</dd></div><div><dt>Transmission</dt><dd>CVT</dd></div><div><dt>Drive</dt><dd>2WD</dd></div><div><dt>Fuel</dt><dd>Petrol</dd></div></dl>
            <dl data-tab="safety"><div><dt>Braking</dt><dd>ABS + EBD + BA</dd></div><div><dt>Stability</dt><dd>ASC + TCL</dd></div><div><dt>Airbags</dt><dd>Front, side &amp; curtain</dd></div><div><dt>Driver assist</dt><dd>Hill Start Assist, rear camera</dd></div></dl>
            <dl data-tab="comfort"><div><dt>Climate</dt><dd>Manual A/C + rear cooler</dd></div><div><dt>Infotainment</dt><dd>8&quot; Smartphone-link Display Audio</dd></div><div><dt>Seating</dt><dd>7 seats</dd></div><div><dt>Access</dt><dd>Keyless, push-button start</dd></div></dl>
          </div>
          <div data-model="pajero-sport">
            <dl data-tab="design"><div><dt>Model</dt><dd>Pajero Sport</dd></div><div><dt>Body</dt><dd>Mid-size SUV</dd></div><div><dt>Wheels</dt><dd>Alloy</dd></div></dl>
            <dl data-tab="performance"><div><dt>Engine</dt><dd>2.4 L Turbo Diesel</dd></div><div><dt>Power</dt><dd>133 kW @ 3,500 rpm</dd></div><div><dt>Torque</dt><dd>430 Nm @ 2,500 rpm</dd></div><div><dt>Transmission</dt><dd>8-speed automatic</dd></div><div><dt>Drive</dt><dd>Super-Select 4WD-II</dd></div><div><dt>Fuel</dt><dd>Diesel</dd></div></dl>
            <dl data-tab="safety"><div><dt>Lane Change Assist</dt><dd>Yes</dd></div><div><dt>Rear Cross Traffic Alert</dt><dd>Yes</dd></div></dl>
            <dl data-tab="comfort"><div><dt>Display audio</dt><dd>8-inch Smartphone-Link</dd></div><div><dt>Meter</dt><dd>8-inch colour LCD</dd></div><div><dt>Tailgate</dt><dd>Power, hands-free</dd></div></dl>
          </div>
          <div data-model="montero-sport">
            <dl data-tab="design"><div><dt>Model</dt><dd>Montero Sport</dd></div><div><dt>Trim</dt><dd>GLS Premium</dd></div><div><dt>Roof</dt><dd>Power Sunroof</dd></div><div><dt>Wheels</dt><dd>18-inch Alloy Wheels</dd></div><div><dt>Tyres</dt><dd>265/60R18</dd></div></dl>
            <dl data-tab="performance"><div><dt>Engine</dt><dd>3.0L V6 MIVEC, 6 Cylinders</dd></div><div><dt>Displacement</dt><dd>2,998 cc</dd></div><div><dt>Power</dt><dd>215 HP / 6,000 rpm</dd></div><div><dt>Torque</dt><dd>285 Nm / 4,000 rpm</dd></div><div><dt>Transmission</dt><dd>8-Speed Automatic</dd></div><div><dt>Drive</dt><dd>4WD &ndash; Super Select 4WD-II</dd></div></dl>
            <dl data-tab="safety"><div><dt>Braking</dt><dd>ABS + EBD + Brake Assist</dd></div><div><dt>Stability</dt><dd>ASTC</dd></div><div><dt>Assist</dt><dd>Hill Start Assist + Hill Descent Control</dd></div><div><dt>Collision Prevention</dt><dd>FCM</dd></div><div><dt>Blind Spot</dt><dd>BSW + Lane Change Assist</dd></div><div><dt>Airbags</dt><dd>7 SRS Airbags</dd></div></dl>
            <dl data-tab="comfort"><div><dt>Climate</dt><dd>Dual-Zone Automatic Climate Control</dd></div><div><dt>Infotainment</dt><dd>8-inch Smartphone-link Display Audio</dd></div><div><dt>Display</dt><dd>8-inch Digital Driver Display</dd></div><div><dt>Seating</dt><dd>7 Seats</dd></div><div><dt>Seat Material</dt><dd>Leather</dd></div><div><dt>Access</dt><dd>Keyless Operation System with Push-Button Start</dd></div></dl>
          </div>
          <div data-model="outlander">
            <dl data-tab="design"><div><dt>Model</dt><dd>Outlander</dd></div><div><dt>Trim</dt><dd>SCL / XCL / XCZL / UCZL / XCZR / XCZL1A</dd></div><div><dt>Roof</dt><dd>Panoramic sunroof (equipment dependent)</dd></div><div><dt>Wheels</dt><dd>18-inch / 20-inch alloy</dd></div></dl>
            <dl data-tab="performance"><div><dt>Engine</dt><dd>2.5 L DOHC, 4-cylinder</dd></div><div><dt>Power</dt><dd>181 HP / 6,000 rpm (135 kW)</dd></div><div><dt>Torque</dt><dd>244 Nm / 3,600 rpm</dd></div><div><dt>Transmission</dt><dd>CVT automatic</dd></div><div><dt>Drive</dt><dd>2WD / 4WD (S-AWC)</dd></div><div><dt>Fuel</dt><dd>Petrol (RON 90 and above)</dd></div></dl>
            <dl data-tab="safety"><div><dt>Braking</dt><dd>ABS</dd></div><div><dt>Stability</dt><dd>ASC + AYC</dd></div><div><dt>Assist</dt><dd>FCM, ACC, Hill Start Assist</dd></div><div><dt>Airbags</dt><dd>Varies by grade and market</dd></div></dl>
            <dl data-tab="comfort"><div><dt>Climate</dt><dd>Automatic climate control</dd></div><div><dt>Infotainment</dt><dd>Display Audio, Yamaha (8 or 12 speakers)</dd></div><div><dt>Seating</dt><dd>5 seats (2WD) / 7 seats (4WD)</dd></div><div><dt>Access</dt><dd>Keyless operation (equipment dependent)</dd></div></dl>
          </div>
          <div data-model="l200-glx-diesel">
            <dl data-tab="design"><div><dt>Body</dt><dd>Double Cab</dd></div><div><dt>Trim</dt><dd>GLX</dd></div><div><dt>Wheels</dt><dd>Alloy</dd></div><div><dt>Tail lamps</dt><dd>LED</dd></div></dl>
            <dl data-tab="performance"><div><dt>Engine</dt><dd>2442 cc</dd></div><div><dt>Power</dt><dd>147 hp</dd></div><div><dt>Torque</dt><dd>330 Nm</dd></div><div><dt>Transmission</dt><dd>Manual</dd></div><div><dt>Drive</dt><dd>4WD</dd></div><div><dt>Fuel</dt><dd>Diesel</dd></div></dl>
            <dl data-tab="safety"><div><dt>Braking</dt><dd>ABS + BA</dd></div><div><dt>Stability</dt><dd>ESP + TCS</dd></div><div><dt>Assist</dt><dd>Hill start</dd></div><div><dt>Airbags</dt><dd>Driver SRS</dd></div></dl>
            <dl data-tab="comfort"><div><dt>Climate</dt><dd>Auto A/C</dd></div><div><dt>Infotainment</dt><dd>Touchscreen</dd></div><div><dt>Access</dt><dd>Keyless</dd></div><div><dt>Seating</dt><dd>5 seats</dd></div></dl>
          </div>
          </div>
          </div>
          <div class="stage__car" id="scCar" aria-live="polite"></div>
          <div class="ctrl" role="group" aria-label="Showcase controls">
          <span class="ctrl__count" aria-hidden="true"><b id="scIndex">01</b> / <span id="scTotal">5</span></span>
          <button class="ctrl__btn" id="scPrev" type="button" aria-label="Previous model"><svg class="ic"><use href="#i-arrow-left"/></svg></button>
          <button class="ctrl__btn" id="scNext" type="button" aria-label="Next model"><svg class="ic"><use href="#i-arrow-right"/></svg></button>
          <button class="ctrl__btn" id="scPlay" type="button" aria-label="Pause automatic rotation" aria-pressed="true"><svg class="ic ic--pause"><use href="#i-pause"/></svg><svg class="ic ic--play"><use href="#i-play"/></svg></button>
        </div>
          <div class="stage__progress" aria-hidden="true"><i id="scBar"></i></div>
        </div>

        <div class="thumbs-wrap" id="thumbsWrap">
          <button class="thumbs__arrow thumbs__arrow--prev" id="thPrev" type="button" aria-label="Scroll models left" hidden><svg class="ic"><use href="#i-arrow-left"/></svg></button>
          <div class="thumbs" id="thumbs" role="tablist" aria-label="Select a model">
            <button class="thumb" role="tab" type="button" aria-selected="true" tabindex="0" data-i="0" data-id="xpander" data-intro="Mitsubishi Xpander." data-ar="0.3505" data-scale="1" data-lift="0.0285" data-wheels="0.2305,0.7695,0.773,0.0625,0.758">
              <img src="assets/cars/xpander.webp" alt="" width="420" height="147" loading="lazy" decoding="async"><b>Xpander</b><small>Price upon enquiry</small>
            </button>
            <button class="thumb" role="tab" type="button" aria-selected="false" tabindex="-1" data-i="1" data-id="outlander-sport" data-intro="Mitsubishi Outlander Sport in the M Line trim." data-ar="0.413" data-scale="0.98" data-wheels="0.203,0.815,0.761,0.0755,0.748">
              <img src="assets/cars/outlander-sport-m-line.webp" alt="" width="420" height="173" loading="lazy" decoding="async"><b>Outlander Sport</b><small>Price upon enquiry</small>
            </button>
            <button class="thumb" role="tab" type="button" aria-selected="false" tabindex="-1" data-i="2" data-id="destinator-m-line" data-intro="Mitsubishi Destinator in the M Line trim." data-ar="0.444" data-scale="1" data-wheels="0.2,0.782,0.744,0.0715,0.73">
              <img src="assets/cars/destinator-m-line.webp" alt="" width="420" height="186" loading="lazy" decoding="async"><b>Destinator</b><small>Price upon enquiry</small>
            </button>
            <button class="thumb" role="tab" type="button" aria-selected="false" tabindex="-1" data-i="3" data-id="pajero-sport" data-intro="Mitsubishi Pajero Sport, the mid-size SUV." data-ar="0.3925" data-scale="1" data-lift="0.0305" data-wheels="0.191,0.7716,0.7506,0.0816,0.7506">
              <img src="assets/cars/pajero-sport.webp" alt="" width="420" height="165" loading="lazy" decoding="async"><b>Pajero Sport</b><small>Price upon enquiry</small>
            </button>
            <button class="thumb" role="tab" type="button" aria-selected="false" tabindex="-1" data-i="4" data-id="montero-sport" data-intro="Mitsubishi Montero Sport, the 7-seat SUV." data-ar="0.3925" data-scale="1" data-lift="0.0305" data-wheels="0.191,0.7716,0.7506,0.0816,0.7506">
              <img src="assets/cars/montero-sport.webp" alt="" width="420" height="165" loading="lazy" decoding="async"><b>Montero Sport</b><small>Price upon enquiry</small>
            </button>
            <button class="thumb" role="tab" type="button" aria-selected="false" tabindex="-1" data-i="5" data-id="outlander" data-intro="Mitsubishi Outlander." data-ar="0.382" data-scale="0.93" data-lift="0.039" data-wheels="0.191,0.785,0.77,0.0788,0.77">
              <img src="assets/cars/outlander-sport-h-line.webp" alt="" width="420" height="160" loading="lazy" decoding="async"><b>Outlander</b><small>Price upon enquiry</small>
            </button>
            <button class="thumb" role="tab" type="button" aria-selected="false" tabindex="-1" data-i="6" data-id="l200-glx-diesel" data-intro="L200 4WD GLX, diesel, double cabin." data-ar="0.426" data-scale="1" data-wheels="0.178,0.739,0.727,0.0695,0.735">
              <img src="assets/cars/l200-glx-diesel.webp" alt="" width="420" height="179" loading="lazy" decoding="async"><b>L200</b><small>Price upon enquiry</small>
            </button>
          </div>
          <button class="thumbs__arrow thumbs__arrow--next" id="thNext" type="button" aria-label="Scroll models right" hidden><svg class="ic"><use href="#i-arrow-right"/></svg></button>
        </div>
        <p class="note">Note: Vehicle images are for representational purposes only and are not actual vehicle images</p>

      </div>
    </section>

    <!-- 5. VEHICLE SCROLL SHOWCASE (replaces the former featured vehicle) -->
    <section class="story" id="story" aria-labelledby="story-title">
      <div class="story__track" id="storyTrack">
        <div class="story__sticky">
          <div class="story__bg" id="stBg" aria-hidden="true">
            <div class="story__bgl" data-s="now"><img src="assets/img/story-xpander.webp" srcset="assets/img/story-xpander-960.webp 1000w, assets/img/story-xpander.webp 2400w" sizes="100vw" alt="" width="2127" height="1000" decoding="async" loading="lazy" data-ar="2.127" data-cw="0.42" data-fx="0.64" data-fy="0.59"></div>
            <div class="story__bgl" data-s="next"><img src="assets/img/story-destinator.webp" srcset="assets/img/story-destinator-960.webp 1000w, assets/img/story-destinator.webp 2400w" sizes="100vw" alt="" width="1814" height="1000" decoding="async" loading="lazy" data-ar="1.814" data-cw="0.33" data-fx="0.55" data-fy="0.58"></div>
            <div class="story__bgl" data-s="next"><img src="assets/img/story-pajero-sport.webp" srcset="assets/img/story-pajero-sport-960.webp 1000w, assets/img/story-pajero-sport.webp 2000w" sizes="100vw" alt="" width="1407" height="1000" decoding="async" loading="lazy" data-ar="1.4065" data-cw="0.49" data-fx="0.665" data-fy="0.56"></div>
            <div class="story__bgl" data-s="next"><img src="assets/img/story-montero-sport.webp" srcset="assets/img/story-montero-sport-960.webp 1000w, assets/img/story-montero-sport.webp 2900w" sizes="100vw" alt="" width="1824" height="1000" decoding="async" loading="lazy" data-ar="1.824" data-cw="0.5" data-fx="0.6" data-fy="0.57"></div>
            <div class="story__bgl" data-s="next"><img src="assets/img/story-outlander.webp" srcset="assets/img/story-outlander-960.webp 1000w, assets/img/story-outlander.webp 2560w" sizes="100vw" alt="" width="1794" height="1000" decoding="async" loading="lazy" data-ar="1.794" data-cw="0.36" data-fx="0.5" data-fy="0.63"></div>
            <div class="story__bgl" data-s="next"><img src="assets/img/story-l200.webp" srcset="assets/img/story-l200-960.webp 1000w, assets/img/story-l200.webp 2400w" sizes="100vw" alt="" width="2009" height="1000" decoding="async" loading="lazy" data-ar="2.009" data-cw="0.35" data-fx="0.46" data-fy="0.66" data-dy="0.2"></div>
          </div>
          <div class="story__shade" aria-hidden="true"></div>
          <div class="wrap story__grid">
            <div class="story__head">
              <h2 class="story__h" id="story-title">Mitsubishi in <span class="accent">Libya</span></h2>
              <div class="story__prog">
                <span class="story__count" aria-hidden="true"><b id="stNow">01</b>/<span id="stTotal">04</span></span>
                <button class="story__arr" id="stPrev" type="button" aria-label="Previous vehicle"><svg class="ic"><use href="#i-arrow-left"/></svg></button>
                <span class="story__ticks" id="stTicks"><button type="button" data-i="0" aria-label="Show Xpander (01 of 06)" aria-current="true"></button><button type="button" data-i="1" aria-label="Show Destinator (02 of 06)"></button><button type="button" data-i="2" aria-label="Show Pajero Sport (03 of 06)"></button><button type="button" data-i="3" aria-label="Show Montero Sport (04 of 06)"></button><button type="button" data-i="4" aria-label="Show Outlander (05 of 06)"></button><button type="button" data-i="5" aria-label="Show L200 (06 of 06)"></button></span>
                <button class="story__arr" id="stNext" type="button" aria-label="Next vehicle"><svg class="ic"><use href="#i-arrow-right"/></svg></button>
                <button class="story__arr" id="stPlay" type="button" aria-label="Pause automatic sliding" aria-pressed="true"><svg class="ic ic--pause"><use href="#i-pause"/></svg><svg class="ic ic--play"><use href="#i-play"/></svg></button>
              </div>
            </div>
            <div class="story__copy" id="stCopy">
            <article class="story__item" data-s="now">
              <p class="story__kind">Family MPV</p>
              <h3 class="story__name"><span class="w"><span style="--w:0">Xpander</span></span></h3>
              <p class="story__spec" role="img" aria-label="7 Seats. Room for the whole family"><span class="story__num" data-to="7" aria-hidden="true">7</span><span class="story__unit" aria-hidden="true">Seats</span></p>
              <p class="story__speclabel" aria-hidden="true">Room for the whole family</p>
              <div class="story__cta"><a class="btn btn--line" href="#cars" data-mega-i="0">Explore vehicle <svg class="ic"><use href="#i-arrow-right"/></svg></a></div>
            </article>
            <article class="story__item" data-s="next" inert>
              <p class="story__kind">SUV</p>
              <h3 class="story__name"><span class="w"><span style="--w:0">Destinator</span></span></h3>
              <p class="story__spec" role="img" aria-label="161 hp. Turbocharged engine power"><span class="story__num" data-to="161" aria-hidden="true">161</span><span class="story__unit" aria-hidden="true">hp</span></p>
              <p class="story__speclabel" aria-hidden="true">Turbocharged engine power</p>
              <div class="story__cta"><a class="btn btn--line" href="#cars" data-mega-i="2">Explore vehicle <svg class="ic"><use href="#i-arrow-right"/></svg></a></div>
            </article>
            <article class="story__item" data-s="next" inert>
              <p class="story__kind">SUV</p>
              <h3 class="story__name"><span class="w"><span style="--w:0">Pajero</span></span> <span class="w"><span style="--w:1">Sport</span></span></h3>
              <p class="story__spec" role="img" aria-label="2019 Debut. Global debut of the new Pajero Sport"><span class="story__num" data-to="2019" aria-hidden="true">2019</span><span class="story__unit" aria-hidden="true">Debut</span></p>
              <p class="story__speclabel" aria-hidden="true">Global debut of the new Pajero Sport</p>
              <div class="story__cta"><a class="btn btn--line" href="#cars" data-mega-i="3">Explore vehicle <svg class="ic"><use href="#i-arrow-right"/></svg></a></div>
            </article>
<article class="story__item" data-s="next" inert>
              <p class="story__kind">SUV</p>
              <h3 class="story__name"><span class="w"><span style="--w:0">Montero</span></span> <span class="w"><span style="--w:1">Sport</span></span></h3>
              <p class="story__spec" role="img" aria-label="215 hp. 3.0L V6 MIVEC engine"><span class="story__num" data-to="215" aria-hidden="true">215</span><span class="story__unit" aria-hidden="true">hp</span></p>
              <p class="story__speclabel" aria-hidden="true">3.0L V6 MIVEC engine</p>
              <div class="story__cta"><a class="btn btn--line" href="#cars" data-mega-i="4">Explore vehicle <svg class="ic"><use href="#i-arrow-right"/></svg></a></div>
            </article>
            <article class="story__item" data-s="next" inert>
              <p class="story__kind">SUV</p>
              <h3 class="story__name"><span class="w"><span style="--w:0">Outlander</span></span></h3>
              <p class="story__spec" role="img" aria-label="181 hp. 2.5 L engine power"><span class="story__num" data-to="181" aria-hidden="true">181</span><span class="story__unit" aria-hidden="true">hp</span></p>
              <p class="story__speclabel" aria-hidden="true">2.5 L engine power</p>
              <div class="story__cta"><a class="btn btn--line" href="#cars" data-mega-i="5">Explore vehicle <svg class="ic"><use href="#i-arrow-right"/></svg></a></div>
            </article>
            <article class="story__item" data-s="next" inert>
              <p class="story__kind">Pickup</p>
              <h3 class="story__name"><span class="w"><span style="--w:0">L200</span></span></h3>
              <p class="story__spec" role="img" aria-label="330 Nm. Diesel torque for heavy loads"><span class="story__num" data-to="330" aria-hidden="true">330</span><span class="story__unit" aria-hidden="true">Nm</span></p>
              <p class="story__speclabel" aria-hidden="true">Diesel torque for heavy loads</p>
              <div class="story__cta"><a class="btn btn--solid" href="#cars">Explore all vehicles <svg class="ic"><use href="#i-arrow-right"/></svg></a></div>
            </article>
          </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 6. ABOUT -->
    <section class="about" id="about" aria-labelledby="about-title">
      <div class="wrap about__inner">
        <div class="about__top">
          <div class="about__copy">
            <p class="eyebrow" data-rv>About Us &middot; Distributors over 25 years</p>
            <h2 class="about__lead" id="about-title" data-scrub>Middle East Group has built a strong presence in Libya&rsquo;s automotive sector through its longstanding relationship with Mitsubishi Motors Corporation, extending over 25 years.</h2>
            <p class="about__short" data-rv>Middle East Group offers an unbeaten choice of Mitsubishi passenger cars, SUVs and commercial vehicles, backed by professional customer service and a growing network of hi-tech service centres.</p>
            <div class="about__btns" data-rv><a class="btn btn--line" href="#contact">Connect Us <svg class="ic"><use href="#i-arrow-right"/></svg></a><a class="btn btn--solid" href="#cars">Explore <svg class="ic"><use href="#i-arrow-right"/></svg></a></div>
          </div>
          <figure class="about__fig" id="aboutFig"><img src="assets/img/about-bg.webp" alt="Mitsubishi pickup driving through a forest trail" width="1400" height="875" loading="lazy"></figure>
        </div>
        <ul class="trust__list about__stats">
          <li data-rv><strong>25</strong><span>Years creating innovative vehicles</span></li>
          <li data-rv><strong>11</strong><span>Vehicles in the showcase</span></li>
          <li data-rv><strong>100%</strong><span>Genuine Mitsubishi parts and accessories</span></li>
          <li data-rv><strong>24/7</strong><span>Customer support and assistance</span></li>
        </ul>
      </div>
    </section>

    <!-- 7. UNIQUE SELLING POINTS -->
    <section class="why" id="why" aria-labelledby="why-title">
      <div class="wrap">
        <div class="sec-head">
          <div>
            <p class="eyebrow" data-rv>Why Mitsubishi Motors Libya</p>
            <h2 class="h2" id="why-title" data-rv>Ownership, looked after.</h2>
          </div>
        </div>
        <ul class="why__list">
          <li data-rv>
            <h3>Genuine Mitsubishi vehicles</h3>
            <p>Eleven models across hatchback, saloon, SUV, MPV and pickup, each backed by the manufacturer.</p>
          </li>
          <li data-rv>
            <h3>Service &amp; maintenance</h3>
            <p>Service centres in Al Rai, Fahaheel, Ahmadi and Jahra, with online service booking and warranty information.</p>
          </li>
          <li data-rv>
            <h3>Genuine spare parts</h3>
            <p>Parts bought at our counters and fitted in Al Mulla service garages are covered by the manufacturer&rsquo;s warranty for material defects.</p>
          </li>
          <li data-rv>
            <h3>Customer support</h3>
            <p>Call customer service on <a href="tel:+218918804961">+218 918 804 961</a>, between 8am and 8pm, or reach us on WhatsApp. Road assistance is available too.</p>
          </li>
        </ul>
      </div>
    </section>

    <!-- 8. FLEET -->
    <section class="fleet" id="fleet" aria-labelledby="fleet-title">
      <div class="wrap fleet__intro">
        <p class="eyebrow" data-rv>Fleet solutions</p>
        <h2 class="h2 h2--xl" id="fleet-title" data-rv>Driving your business further.</h2>
        <div class="fleet__introrow">
          <p class="lede" data-rv>Every business has unique transportation needs. From one vehicle to a complete fleet, our dedicated<br class="br-lg">team helps you find the right vehicles to support your daily operations and long-term growth.</p>
          <div class="fleet__cta" data-rv>
            <a class="btn btn--solid" href="fleet">Explore fleet solutions <svg class="ic"><use href="#i-arrow-right"/></svg></a>
          </div>
        </div>
      </div>
    </section>

    <!-- TODO: News & Events section hidden for now, remove the comment markers to show it again. 10. MEDIA
    <section class="media" id="media" aria-labelledby="media-title">
      <div class="wrap media__grid">
        <div class="media__lead">
          <p class="eyebrow" data-rv>Media, news &amp; offers</p>
          <h2 class="h2" id="media-title" data-rv>What&rsquo;s new at Mitsubishi.</h2>
          <div class="media__cta" data-rv><a class="btn btn--solid" href="media">Discover more <svg class="ic"><use href="#i-arrow-right"/></svg></a></div>
          <figure class="media__preview mask" id="mediaPreview" aria-hidden="true">
            <img src="assets/img/web/sportero-blog.jpg" alt="" width="1200" height="990" loading="lazy">
            <img src="assets/img/web/p_190725_m_1206_img_01.png" alt="" width="1200" height="800" loading="lazy">
            <img src="assets/img/web/cq5dam.web_.1280.1280.jpeg" alt="" width="1280" height="1024" loading="lazy">
          </figure>
        </div>
        <ul class="media__list" id="mediaList">
          <li data-rv><a href="article?id=l200-sportero&amp;k=news" data-preview="0"><span class="tag">News</span><h3>Now Available: The New Mitsubishi L200 Sportero</h3><p>The new Sportero comes with several significant enhancements and is created on a whole new platform and chassis.</p><svg class="ic"><use href="#i-arrow-up-right"/></svg></a></li>
          <li data-rv><a href="article?id=aria-week&amp;k=news" data-preview="1"><span class="tag">Event</span><h3>Hot Off The Press! ARIA Week 2019 presented by Mitsubishi</h3><p>The 2019 ARIA Week in Australia, the seventh edition, was presented by Mitsubishi ASX and ran from 14 November 2019 in the lead-up to the ARIA Awards.</p><svg class="ic"><use href="#i-arrow-up-right"/></svg></a></li>
          <li data-rv><a href="article?id=pajero-sport&amp;k=news" data-preview="2"><span class="tag">News</span><h3>Mitsubishi Motors Globally Debuts New Pajero Sport</h3><p>Tokyo, July 25, 2019. Mitsubishi Motors Corporation today globally debuted the New Pajero Sport, mid-size SUV, in Thailand, and began its sales there.</p><svg class="ic"><use href="#i-arrow-up-right"/></svg></a></li>
        </ul>
      </div>
    </section> -->

    <!-- 11. CONTACT + FOOTER (one compact screen) -->
    <section class="contact" id="contact" aria-labelledby="contact-title">
      <div class="wrap contact__grid">
        <div class="contact__info">
          <p class="eyebrow" data-rv>Contact us</p>
          <h2 class="h2" id="contact-title" data-rv>Let&rsquo;s talk cars.</h2>
          <a class="contact__phone" href="tel:+218918804961" data-rv><span>+218 918 804 961</span><small>Libya office</small></a>
          <ul class="contact__list" data-rv>
            <li><svg class="ic"><use href="#i-whatsapp"/></svg><a href="https://wa.me/218918804961?text=Hello%20Mitsubishi%20Motors%20Libya%2C%20I%20would%20like%20to%20make%20an%20enquiry." target="_blank" rel="noopener">Chat on WhatsApp</a></li>
          </ul>
          <div class="footer__offices" data-rv><div class="office"><h3>Libya</h3><a class="office__addr" href="https://www.google.com/maps/search/?api=1&query=Swani+Road+Al+Fallah+Street+Tripoli+Libya" target="_blank" rel="noopener"><address>P O Box 5166, Swani Road<br>Al Fallah Street, Tripoli, Libya</address></a><p><a href="tel:+218918804961">+218 918 804 961</a><a href="tel:+218925818264">+218 925 818 264</a></p></div></div>
        </div>

        <form class="form" id="enquiry" novalidate data-rv>
          <h3 class="form__title">Make an enquiry</h3>
          <div class="field">
            <label for="f-name">Name <i>*</i></label>
            <input id="f-name" name="name" type="text" autocomplete="name" required aria-describedby="e-name">
            <span class="err" id="e-name" role="alert"></span>
          </div>
          <div class="field">
            <label for="f-phone">Phone number <i>*</i></label>
            <input id="f-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" required aria-describedby="e-phone" placeholder="e.g. 9999 9999">
            <span class="err" id="e-phone" role="alert"></span>
          </div>
          <div class="field">
            <label for="f-email">Email <i>*</i></label>
            <input id="f-email" name="email" type="email" autocomplete="email" required aria-describedby="e-email">
            <span class="err" id="e-email" role="alert"></span>
          </div>
          <div class="field">
            <label for="f-vehicle">Vehicle of interest</label>
            <select id="f-vehicle" name="vehicle">
            <option value="">Select a vehicle</option>
            <option value="Xpander" data-id="xpander">Xpander</option>
            <option value="Outlander Sport" data-id="outlander-sport">Outlander Sport</option>
            <option value="Destinator" data-id="destinator-m-line">Destinator</option>
            <option value="Pajero Sport" data-id="pajero-sport">Pajero Sport</option>
            <option value="Montero Sport" data-id="montero-sport">Montero Sport</option>
            <option value="Outlander" data-id="outlander">Outlander</option>
            <option value="L200" data-id="l200-glx-diesel">L200</option>
            <option value="Not sure yet">Not sure yet</option>
          </select>
          </div>
          <div class="field field--wide">
            <label for="f-msg">Message</label>
            <textarea id="f-msg" name="message" rows="2"></textarea>
          </div>
          <div class="field field--check field--wide">
            <input id="f-consent" name="consent" type="checkbox" required aria-describedby="e-consent">
            <label for="f-consent">I agree to the use of my personal data for this enquiry and have read the <a href="privacy-policy" target="_blank" rel="noopener">Privacy Policy</a>.</label>
            <span class="err" id="e-consent" role="alert"></span>
          </div>
          <input type="text" name="website" tabindex="-1" autocomplete="off" class="hp" aria-hidden="true">
          <div class="form__submit field--wide">
            <button class="btn btn--solid btn--block" type="submit"><span>Submit enquiry</span> <svg class="ic"><use href="#i-send"/></svg></button>
            <p class="form__status" id="formStatus" role="status" aria-live="polite"></p>
          </div>
        </form>
      </div>
    </section>
</div>
<?php include "includes/footer.php"; ?>
<script src="assets/js/main.min.js"></script>
<?php include "includes/footer-end.php"; ?>
