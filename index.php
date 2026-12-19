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
          <div class="thumbs" id="thumbs" role="tablist" aria-label="Select a model"></div>
          <button class="thumbs__arrow thumbs__arrow--next" id="thNext" type="button" aria-label="Scroll models right" hidden><svg class="ic"><use href="#i-arrow-right"/></svg></button>
        </div>

      </div>
    </section>

    <!-- 5. VEHICLE SCROLL SHOWCASE (replaces the former featured vehicle) -->
    <section class="story" id="story" aria-labelledby="story-title">
      <div class="story__track" id="storyTrack">
        <div class="story__sticky">
          <div class="story__bg" id="stBg" aria-hidden="true"></div>
          <div class="story__shade" aria-hidden="true"></div>
          <div class="wrap story__grid">
            <div class="story__head">
              <h2 class="story__h" id="story-title">Mitsubishi in <span class="accent">Libya</span></h2>
              <div class="story__prog">
                <span class="story__count" aria-hidden="true"><b id="stNow">01</b>/<span id="stTotal">04</span></span>
                <button class="story__arr" id="stPrev" type="button" aria-label="Previous vehicle"><svg class="ic"><use href="#i-arrow-left"/></svg></button>
                <span class="story__ticks" id="stTicks"></span>
                <button class="story__arr" id="stNext" type="button" aria-label="Next vehicle"><svg class="ic"><use href="#i-arrow-right"/></svg></button>
                <button class="story__arr" id="stPlay" type="button" aria-label="Pause automatic sliding" aria-pressed="true"><svg class="ic ic--pause"><use href="#i-pause"/></svg><svg class="ic ic--play"><use href="#i-play"/></svg></button>
              </div>
            </div>
            <div class="story__copy" id="stCopy"></div>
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
            <p>Call customer service on <a href="#" data-tel data-tel-text>+218 918 804 961</a>, between 8am and 8pm, or reach us on WhatsApp. Road assistance is available too.</p>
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

    <!-- 10. MEDIA -->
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
    </section>

    <!-- 11. CONTACT + FOOTER (one compact screen) -->
    <section class="contact" id="contact" aria-labelledby="contact-title">
      <div class="wrap contact__grid">
        <div class="contact__info">
          <p class="eyebrow" data-rv>Contact us</p>
          <h2 class="h2" id="contact-title" data-rv>Let&rsquo;s talk cars.</h2>
          <a class="contact__phone" href="#" data-tel data-rv><span data-tel-text></span><small>Libya office</small></a>
          <ul class="contact__list" data-rv>
            <li><svg class="ic"><use href="#i-whatsapp"/></svg><a href="#" data-wa target="_blank" rel="noopener">Chat on WhatsApp</a></li>
            <li hidden><svg class="ic"><use href="#i-mail"/></svg><a href="#" data-mail hidden></a><span data-mail-fallback></span></li>
          </ul>
          <div class="footer__offices" data-rv data-footer-offices></div>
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
            <select id="f-vehicle" name="vehicle"></select>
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
<script src="assets/js/data.min.js"></script>
<script src="assets/js/main.min.js"></script>
<?php include "includes/footer-end.php"; ?>
