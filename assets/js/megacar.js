/* Cars mega menu: hover a car and it rolls slowly forward (wheels turning), eases to a stop and the brake lights come on.
 * Wheel discs reuse the car photo (same technique as the vehicle showcase); motion + wheel spin share one CSS transition so they stay in sync. */
(() => {
  'use strict';
  const grid = document.getElementById('megaGrid'); if (!grid) return;
  const K = 0.84; // rotating disc covers rim + inner tyre, outer tyre stays static
  const DIST = 0.12; // roll distance as a fraction of the car's width

  function enhance(box) {
    const img = box.querySelector('img'); if (!img || box.querySelector('.mcar')) return;
    // geometry sits on the card as data attributes (set in includes/header.php): ar = height/width, wheels = frontX,rearX,frontCy,radius,rearCy, lamp = cx,cy,width,height, lamp-shape = polygon points in %
    const d = box.dataset; if (!d.wheels) return;
    const c = { ar: +d.ar, w: d.wheels.split(',').map(Number), l: d.lamp.split(',').map(Number), p: d.lampShape };
    const [fx, rx, cyF, r, cyR] = c.w, s = 2 * r * K, hr = c.ar;
    const wrap = document.createElement('span'); wrap.className = 'mcar';
    wrap.style.setProperty('--roll', (-DIST * 100) + '%');
    wrap.style.setProperty('--spin', (-(DIST / r) * 57.2958).toFixed(1) + 'deg');
    img.replaceWith(wrap); wrap.appendChild(img);
    [[fx, cyF], [rx, cyR]].forEach(([cx, cy]) => {
      const w = document.createElement('i'); w.className = 'mcar__wheel'; w.setAttribute('aria-hidden', 'true');
      w.style.cssText = 'left:' + cx * 100 + '%;top:' + cy * 100 + '%;width:' + s * 100 + '%;background-image:url(' + img.getAttribute('src') + ');background-size:' + 100 / s + '% auto;background-position:' + (s / 2 - cx) / (s - 1) * 100 + '% ' + (s / 2 - cy * hr) / (s - hr) * 100 + '%';
      wrap.appendChild(w);
    });
    const [lx, ly, lw, lh] = c.l, lamp = document.createElement('i');
    lamp.className = 'mcar__lamp'; lamp.setAttribute('aria-hidden', 'true');
    lamp.style.cssText = 'left:' + lx * 100 + '%;top:' + ly * 100 + '%;width:' + lw * 100 + '%;height:' + lh * 100 + '%';
    const lit = document.createElement('i'); lit.style.clipPath = 'polygon(' + c.p.split(',').map(q => q.trim().split(' ').map(v => v + '%').join(' ')).join(',') + ')';
    lamp.appendChild(lit); wrap.appendChild(lamp);
  }
  // slider arrows: scroll the card row one page at a time; shown only when the cards overflow
  const prev = document.querySelector('.mega__arr--prev'), next = document.querySelector('.mega__arr--next');
  const sync = () => { const max = grid.scrollWidth - grid.clientWidth, over = max > 2; prev.hidden = next.hidden = !over; prev.classList.toggle('is-off', grid.scrollLeft <= 2); next.classList.toggle('is-off', grid.scrollLeft >= max - 2); }; // not .disabled: a disabled button loses focus and the menu's focusout handler would close the dropdown
  const step = d => grid.scrollBy({ left: d * grid.clientWidth * 0.8, behavior: 'smooth' });
  prev.addEventListener('click', () => step(-1)); next.addEventListener('click', () => step(1));
  grid.addEventListener('scroll', sync, { passive: true }); addEventListener('resize', sync); new MutationObserver(sync).observe(document.getElementById('header') || document.body, { attributes: true, attributeFilter: ['class'] });
  sync();
  const run = () => grid.querySelectorAll('.mcard__img').forEach(enhance);
  run();
})();
