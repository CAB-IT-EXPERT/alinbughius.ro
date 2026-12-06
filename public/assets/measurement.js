(() => {
  'use strict';
  // Keep local previews and private pages out of the real measurement accounts.
  const publicPage = ['/', '/index.php'].includes(location.pathname) || /^\/servicii\/(?:masaj-terapeutic|masaj-de-relaxare|masaj-deep-tissue|drenaj-limfatic|masaj-anticelulitic|reflexoterapie|masaj-lomi-lomi|masaj-suedez)\/(?:index\.php)?$/.test(location.pathname);
  if (location.hostname !== 'alinbughius.ro' || !publicPage) return;
  if (window.alinMeasurementLoaded) return;
  window.alinMeasurementLoaded = true;
  window.dataLayer = window.dataLayer || [];
  const gtag = window.gtag = window.gtag || function () { window.dataLayer.push(arguments); };
  const account = 'AW-18478963280';
  const analytics = 'G-E0L7GVF1B2';
  const legacyAccount = 'AW-11103141014';
  const legacyConversion = `${legacyAccount}/sLiECKP109YZEJb5sa4p`;
  const phoneConversion = `${account}/4uWiCIHdobcdENC0uutE`;
  const pageUrl = new URL(location.pathname.replace(/index\.php$/, ''), 'https://alinbughius.ro');
  // Preserve campaign attribution, but never forward arbitrary query fields.
  const incoming = new URL(location.href);
  const debug = incoming.searchParams.get('measurement_debug') === '1';
  // Titles come from the server-rendered public page, never from form fields.
  const pageTitle = (document.title || 'Alin Bughiuș · Masaj la domiciliu').trim().slice(0, 200);
  let pageReferrer = '';
  try {
    const referrer = new URL(document.referrer);
    // Keep the referring source for organic/AI attribution, without its query,
    // private paths, form fields or tokens.
    if (['http:', 'https:'].includes(referrer.protocol)) pageReferrer = referrer.origin + '/';
  } catch (_) { /* Direct visits have no referrer. */ }
  ['gclid', 'gbraid', 'wbraid', 'gad_source', 'gad_campaignid', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term'].forEach(key => {
    const value = incoming.searchParams.get(key);
    if (value) pageUrl.searchParams.set(key, value.slice(0, 256));
  });

  // Standard tag retained from the old website at the owner's request.
  // No consent state is fabricated. Legal review of this setup is required.
  gtag('js', new Date());
  gtag('config', account, {
    allow_ad_personalization_signals: false,
    allow_google_signals: false,
    // Do not forward arbitrary query strings, form fields or private links.
    page_location: pageUrl.href,
    page_referrer: pageReferrer,
    page_title: pageTitle
  });
  // Keep the previously installed account active until its campaign is retired.
  gtag('config', legacyAccount, {
    allow_ad_personalization_signals: false,
    allow_google_signals: false,
    page_location: pageUrl.href,
    page_referrer: pageReferrer,
    page_title: pageTitle
  });
  // GA4 shares the existing Google tag; do not load another gtag.js script.
  // Keep page metadata sanitized and existing Ads conversion routing unchanged.
  gtag('config', analytics, {
    allow_ad_personalization_signals: false,
    allow_google_signals: false,
    page_location: pageUrl.href,
    page_referrer: pageReferrer,
    page_title: pageTitle,
    ...(debug ? {debug_mode: true} : {})
  });
  const script = document.createElement('script');
  script.async = true;
  // Let the hero image and typography win bandwidth on slower connections.
  // Events still queue immediately; no timer or consent state is introduced.
  script.fetchPriority = 'low';
  script.src = `https://www.googletagmanager.com/gtag/js?id=${analytics}`;
  document.head.append(script);

  document.addEventListener('click', event => {
    if (!event.isTrusted) return;
    const booking = event.target.closest('[data-book]');
    if (booking) {
      // This is the intent to open the form, not a completed appointment.
      // Never send form values, service notes, names, phone numbers or emails.
      gtag('event', 'booking_click', {
        send_to: analytics,
        transport_type: 'beacon',
        ...(debug ? {debug_mode: true} : {})
      });
      return;
    }
    const link = event.target.closest('a[href]');
    if (!link) return;
    const url = new URL(link.href, location.origin);
    if (url.protocol !== 'tel:' && !(url.protocol === 'https:' && url.hostname === 'wa.me')) return;
    const contactMethod = url.protocol === 'tel:' ? 'phone' : 'whatsapp';
    // A diagnostic click may reach GA4 DebugView, but must never place a call,
    // open WhatsApp or create an advertising conversion.
    if (debug) event.preventDefault();
    // Preserve the old site's contact-click conversion, not a new booking event.
    // Navigation continues immediately, even if Google is blocked/unavailable.
    if (!debug) gtag('event', 'conversion', {send_to: legacyConversion, transport_type: 'beacon'});
    // The active Ads account measures only genuine phone-button clicks as calls.
    if (contactMethod === 'phone' && !debug) {
      gtag('event', 'conversion', {
        send_to: phoneConversion,
        value: 1.0,
        currency: 'RON',
        transport_type: 'beacon'
      });
    }
    // Keep the combined event for continuity and add a readable event per channel.
    gtag('event', 'contact_click', {
      send_to: analytics,
      contact_method: contactMethod,
      transport_type: 'beacon',
      ...(debug ? {debug_mode: true} : {})
    });
    gtag('event', `${contactMethod}_click`, {
      send_to: analytics,
      transport_type: 'beacon',
      ...(debug ? {debug_mode: true} : {})
    });
  }, true);
})();
