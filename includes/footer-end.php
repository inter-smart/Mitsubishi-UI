<!-- "Enquire now" popup, opened by every Enquire button (assets/js/enquire.js). The vehicle list is the mega-menu list in header.php. -->
<div class="eq" role="dialog" aria-modal="true" aria-labelledby="eq-title" hidden>
  <div class="eq__bg" data-eq-close></div>
  <div class="eq__box">
    <button type="button" class="eq__x" data-eq-close aria-label="Close"><svg class="ic" aria-hidden="true"><use href="#i-x"/></svg></button>
    <p class="eyebrow">Mitsubishi Motors Libya</p><h2 class="eq__t" id="eq-title">Enquire now</h2>
    <p class="eq__lede">Tell us what you are looking for and our team will get back to you.</p>
    <form class="eq__form" novalidate>
      <div class="field"><label for="eq-name">Name <i>*</i></label><input id="eq-name" name="name" type="text" autocomplete="name" required><span class="err" aria-live="polite"></span></div>
      <div class="field"><label for="eq-phone">Phone number <i>*</i></label><input id="eq-phone" name="phone" type="tel" autocomplete="tel" required placeholder="+218 ..."><span class="err" aria-live="polite"></span></div>
      <div class="field"><label for="eq-email">Email <i>*</i></label><input id="eq-email" name="email" type="email" autocomplete="email" required><span class="err" aria-live="polite"></span></div>
      <div class="field"><label for="eq-vehicle">Vehicle</label><select id="eq-vehicle" name="vehicle"><option value="">Select a vehicle</option><option>Xpander</option><option>Outlander Sport</option><option>Destinator</option><option>Pajero Sport</option><option>Montero Sport</option><option>Outlander</option><option>L200</option></select></div>
      <div class="field field--wide"><label for="eq-message">Message</label><textarea id="eq-message" name="message" rows="3"></textarea></div>
      <div class="field field--wide eq__consent"><label><input type="checkbox" name="consent" required> <span>I agree to be contacted about my enquiry.</span></label><span class="err" aria-live="polite"></span></div>
      <input class="eq__hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
      <button class="btn btn--solid eq__send" type="submit"><span>Send enquiry</span></button><p class="form__status" role="status" aria-live="polite"></p>
    </form>
  </div>
</div>
<script src="assets/js/megacar.min.js"></script>
<script src="assets/js/enquire.min.js"></script>
</body>
</html>
