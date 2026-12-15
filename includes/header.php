<?php $top = $home ? '#top' : 'index.php'; ?>
<a class="skip" href="<?= $baseHref !== '' ? htmlspecialchars($_SERVER['REQUEST_URI'] ?? '', ENT_COMPAT) : '' ?>#main">Skip to content</a>
<?php include __DIR__ . '/sprite.php'; ?>
<?php if (!$home) : ?>
<div class="pt" id="pt" aria-hidden="true"><i></i></div>
<?php endif; ?>
<header class="header" id="header">
  <div class="header__inner">
    <div class="header__brand"><a class="header__logo header__logo--main" href="<?= $top ?>" aria-label="Mitsubishi Motors Libya, home"><img src="assets/img/logo-main.png" alt="Mitsubishi Motors, Drive your Ambition" width="201" height="186"></a></div>
    <nav class="nav" aria-label="Primary"><ul>
      <li><a href="<?= $top ?>" data-nav="<?= $home ? 'top' : 'home' ?>"<?= $active === 'home' ? ' class="is-active" aria-current="page"' : '' ?>>Home</a></li>
      <li><a href="about.php" data-nav="about"<?= $active === 'about' ? ' class="is-active" aria-current="page"' : '' ?>>About Us</a></li>
      <li class="nav__mega" id="navCars"><a href="vehicles.php" data-nav="cars"<?= $active === 'cars' ? ' class="is-active" aria-current="page"' : '' ?> aria-haspopup="true" aria-expanded="false" aria-controls="mega">Cars<svg class="ic nav__chev" aria-hidden="true"><use href="#i-chevron-down"/></svg></a></li>
      <li><a href="parts.php" data-nav="parts"<?= $active === 'parts' ? ' class="is-active" aria-current="page"' : '' ?>>Parts</a></li>
      <li><a href="fleet.php" data-nav="fleet"<?= $active === 'fleet' ? ' class="is-active" aria-current="page"' : '' ?>>Fleet</a></li>
      <li><a href="compare.php" data-nav="compare"<?= $active === 'compare' ? ' class="is-active" aria-current="page"' : '' ?>>Compare</a></li>
      <li><a href="media.php" data-nav="media"<?= $active === 'media' ? ' class="is-active" aria-current="page"' : '' ?>>Media</a></li>
      <li><a href="contact.php" data-nav="contact"<?= $active === 'contact' ? ' class="is-active" aria-current="page"' : '' ?>>Contact Us</a></li>
    </ul></nav>
    <div class="header__right">
<?php if ($home) : ?>
      <a class="header__call" href="#" data-tel aria-label="Call +218 918 804 961"><svg class="ic" aria-hidden="true"><use href="#i-phone"/></svg><span data-tel-text></span></a>
<?php else : ?>
      <a class="header__call" href="tel:+218918804961" aria-label="Call +218 918 804 961"><svg class="ic" aria-hidden="true"><use href="#i-phone"/></svg><span>+218 918 804 961</span></a>
<?php endif; ?>
      <span class="header__sep" aria-hidden="true"></span>
      <a class="btn btn--solid header__enquire" href="<?= $home ? '#contact' : 'contact.php' ?>">Enquire now</a>
    </div>
    <button class="header__toggle" type="button" aria-expanded="false" aria-controls="menu" aria-label="Open menu"><svg class="ic ic--open"><use href="#i-menu"/></svg><svg class="ic ic--close"><use href="#i-x"/></svg></button>
  </div>
  <div class="mega" id="mega" role="group" aria-label="Mitsubishi vehicles"><div class="mega__inner"><div class="mega__grid" id="megaGrid"></div><p class="mega__foot"><a href="vehicles.php"<?= $home ? ' data-mega-close' : '' ?>>View the full range <svg class="ic" aria-hidden="true"><use href="#i-arrow-right"/></svg></a></p></div></div>
</header>
<div class="menu" id="menu" hidden>
  <nav aria-label="Mobile"><ul>
    <li><a href="<?= $top ?>">Home</a></li>
    <li><a href="about.php">About Us</a></li>
    <li><a href="vehicles.php">Cars</a><?php if ($home) : ?><ul class="menu__sub" id="menuCars"></ul><?php else : ?><ul class="menu__sub"><li><a href="destinator.php">Destinator</a></li><li><a href="l200.php">L200</a></li><li><a href="outlander.php">Outlander</a></li><li><a href="xpander.php">Xpander</a></li><li><a href="pajero-sport.php">Pajero Sport</a></li></ul><?php endif; ?></li>
    <li><a href="parts.php">Parts</a></li>
    <li><a href="fleet.php">Fleet</a></li>
    <li><a href="compare.php">Compare</a></li>
    <li><a href="media.php">Media</a></li>
    <li><a href="contact.php">Contact Us</a></li>
  </ul></nav>
  <div class="menu__foot">
<?php if ($home) : ?>
    <a href="#" data-tel><svg class="ic" aria-hidden="true"><use href="#i-phone"/></svg><span data-tel-text></span></a>
<?php else : ?>
    <a href="tel:+218918804961"><svg class="ic" aria-hidden="true"><use href="#i-phone"/></svg><span>+218 918 804 961</span></a>
<?php endif; ?>
    <a href="#" data-wa target="_blank" rel="noopener"><svg class="ic" aria-hidden="true"><use href="#i-whatsapp"/></svg>WhatsApp</a>
  </div>
</div>
<main id="main">
