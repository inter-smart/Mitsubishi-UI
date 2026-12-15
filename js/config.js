/**
 * Mitsubishi Motors Libya - site configuration.
 * Edit this file to change phone numbers, WhatsApp, enquiry destinations and offices.
 * Libya office details: confirm every value with the client before go-live.
 */
window.MMK_CONFIG = {
  phone:        { display: '+218 918 804 961', tel: '+218918804961' },                    // Libya office (header call, contact section)
  whatsapp:     { number: '218918804961', text: 'Hello Mitsubishi Motors Libya, I would like to make an enquiry.' },   // ASSUMPTION: the Libya mobile number is used for WhatsApp; confirm it is WhatsApp-enabled
  partsPhone:   { display: '+218 925 818 264', tel: '+218925818264' },                            // Parts and Accessories
  serviceCentres: [], // Libya service centres: add { name, tel, display } entries when confirmed (shown only where a [data-svc] element exists)
  address: ['P O Box 5166, Swani Road', 'Al Fallah Street, Tripoli, Libya'],
  mapsUrl: 'https://www.google.com/maps/search/?api=1&query=Swani+Road+Al+Fallah+Street+Tripoli+Libya',
  hours: [], // Libya opening hours: add [day, time] pairs when confirmed (shown only where a [data-hours] element exists)

  /**
   * Enquiry destination.
   *  - endpoint: URL that accepts a JSON POST (your CRM, a form service, a WordPress/CF7 REST route, etc.).
   *  - email:    no public enquiry e-mail address was found on the source site; add one to enable the mailto fallback.
   *  - If neither is set, the form falls back to a pre-filled WhatsApp message to the number above.
   */
  enquiry: { endpoint: 'send-mail.php', email: '', fleetEmail: '' },

  /**
   * Footer offices: address and phone numbers taken from
   * https://middleeastgrp.com/mitsubishi-libya-automotives-vehicle/
   */
  footerOffices: [
    { name: 'Libya', address: ['P O Box 5166, Swani Road', 'Al Fallah Street, Tripoli, Libya'],
      phones: [{ display: '+218 918 804 961', tel: '+218918804961' }, { display: '+218 925 818 264', tel: '+218925818264' }],
      mapsUrl: 'https://www.google.com/maps/search/?api=1&query=Swani+Road+Al+Fallah+Street+Tripoli+Libya' }
  ],
  brochures: { destinator: '', l200: 'assets/brochures/l200-brochure.pdf', outlander: 'assets/brochures/outlander-brochure.pdf', xpander: '', 'pajero-sport': '' }, // paste each brochure PDF URL here to enable the Download buttons
};
