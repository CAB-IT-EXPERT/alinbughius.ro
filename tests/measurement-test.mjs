import assert from 'node:assert/strict';
import {readFileSync} from 'node:fs';
import vm from 'node:vm';
const source = readFileSync('public/assets/measurement.js', 'utf8');
function load(hostname = 'alinbughius.ro', pathname = '/', query = '', title = '') {
  const scripts = [], events = {};
  const window = {};
  const context = {window, location:{hostname, pathname, origin:`https://${hostname}`,href:`https://${hostname}${pathname}${query}`}, URL, Date,
    document:{title, head:{append:script => scripts.push(script)}, createElement:() => ({}), addEventListener:(name, handler) => events[name] = handler}};
  vm.runInNewContext(source, context);
  return {scripts, events, calls:window.dataLayer || [], window, rerun:() => vm.runInNewContext(source, context)};
}
assert.equal(load('localhost').scripts.length, 0);
assert.equal(load('127.0.0.1').scripts.length, 0);
assert.equal(load('alinbughius.ro', '/admin/').scripts.length, 0);
assert.equal(load('alinbughius.ro', '/confirmare.php').scripts.length, 0);
assert.equal(load('alinbughius.ro', '/confidentialitate.php').scripts.length, 0);
const state = load();
assert.equal(state.scripts.length, 1);
assert.match(state.scripts[0].src, /id=G-E0L7GVF1B2$/);
assert.equal(state.calls.filter(call => call[0] === 'consent').length, 0, 'No fabricated visitor consent');
const configs = state.calls.filter(call => call[0] === 'config');
assert.equal(configs.map(call => call[1]).join(','), 'AW-18478963280,AW-11103141014,G-E0L7GVF1B2');
assert.equal(typeof state.window.gtag, 'function');
state.rerun();
assert.equal(state.scripts.length, 1, 'Only one Google tag loader');
assert.equal(state.calls.filter(call => call[0] === 'config').length, 3, 'No duplicate config or page views');
const config = configs[0];
assert.equal(config[2].allow_ad_personalization_signals, false);
assert.equal(config[2].page_location, 'https://alinbughius.ro/');
const campaign = load('alinbughius.ro', '/', '?gclid=campaign-test&email=private@example.com&token=secret');
assert.equal(campaign.calls.find(call => call[0] === 'config')[2].page_location, 'https://alinbughius.ro/?gclid=campaign-test');
for (const [, , options] of campaign.calls.filter(call => call[0] === 'config')) {
  assert.equal(options.page_location, 'https://alinbughius.ro/?gclid=campaign-test');
  assert.equal(options.page_referrer, '');
  assert.equal(options.allow_google_signals, false);
  assert.equal(options.allow_ad_personalization_signals, false);
}
const click = (href, trusted = true) => state.events.click({isTrusted:trusted,target:{closest:selector => selector === '[data-book]' ? null : ({href})}});
click('https://www.instagram.com/terapeut.alinbughius');
click('tel:+40773919071', false);
assert.equal(state.calls.filter(call => call[0] === 'event').length, 0);
click('tel:+40773919071');
click('https://wa.me/40773919071?text=example');
const conversions = state.calls.filter(call => call[0] === 'event' && call[1] === 'conversion');
assert.equal(conversions.length, 3);
const legacyConversions = conversions.filter(call => call[2].send_to === 'AW-11103141014/sLiECKP109YZEJb5sa4p');
assert.equal(legacyConversions.length, 2);
for (const conversion of legacyConversions) assert.deepEqual(Object.keys(conversion[2]).sort(), ['send_to', 'transport_type']);
const phoneConversion = conversions.find(call => call[2].send_to === 'AW-18478963280/4uWiCIHdobcdENC0uutE');
assert.ok(phoneConversion, 'The active Ads account receives the phone-click conversion');
assert.equal(phoneConversion[2].value, 1);
assert.equal(phoneConversion[2].currency, 'RON');
assert.deepEqual(Object.keys(phoneConversion[2]).sort(), ['currency', 'send_to', 'transport_type', 'value']);
const contacts = state.calls.filter(call => call[0] === 'event' && call[1] === 'contact_click');
assert.equal(contacts.length, 2);
assert.equal(contacts.map(call => call[2].contact_method).join(','), 'phone,whatsapp');
for (const contact of contacts) {
  assert.equal(contact[2].send_to, 'G-E0L7GVF1B2');
  assert.deepEqual(Object.keys(contact[2]).sort(), ['contact_method', 'send_to', 'transport_type']);
}
const channelEvents = state.calls.filter(call => call[0] === 'event' && ['phone_click', 'whatsapp_click'].includes(call[1]));
assert.equal(channelEvents.map(call => call[1]).join(','), 'phone_click,whatsapp_click');
for (const channelEvent of channelEvents) {
  assert.equal(channelEvent[2].send_to, 'G-E0L7GVF1B2');
  assert.deepEqual(Object.keys(channelEvent[2]).sort(), ['send_to', 'transport_type']);
}
state.events.click({isTrusted:false,target:{closest:() => ({})}});
assert.equal(state.calls.filter(call => call[1] === 'booking_click').length, 0, 'Synthetic clicks are not counted');
state.events.click({isTrusted:true,target:{closest:selector => selector === '[data-book]' ? {} : null}});
const bookingEvents = state.calls.filter(call => call[1] === 'booking_click');
assert.equal(bookingEvents.length, 1);
assert.equal(bookingEvents[0][2].send_to, 'G-E0L7GVF1B2');
assert.deepEqual(Object.keys(bookingEvents[0][2]).sort(), ['send_to', 'transport_type']);
assert.equal(state.calls.filter(call => call[1] === 'conversion').length, 3, 'Opening the form does not create an Ads conversion');
assert.equal(load('alinbughius.ro', '/servicii/masaj-terapeutic/').scripts.length, 1);
const serviceTitle = 'Masaj terapeutic la domiciliu în București și Ilfov | Alin Bughiuș';
const serviceState = load('alinbughius.ro', '/servicii/masaj-terapeutic/', '?email=private@example.com', serviceTitle);
const serviceConfig = serviceState.calls.find(call => call[0] === 'config' && call[1] === 'G-E0L7GVF1B2')[2];
assert.equal(serviceConfig.page_title, serviceTitle, 'Organic landing pages keep their own public title in GA4');
assert.equal(serviceConfig.page_location, 'https://alinbughius.ro/servicii/masaj-terapeutic/', 'Attribution does not expose arbitrary query fields');
assert.equal(load('alinbughius.ro', '/servicii/unknown/').scripts.length, 0);
const debugState = load('alinbughius.ro', '/', '?measurement_debug=1');
let debugNavigationPrevented = false;
debugState.events.click({isTrusted:true,preventDefault:() => { debugNavigationPrevented = true; },target:{closest:selector => selector === '[data-book]' ? null : ({href:'tel:+40773919071'})}});
assert.equal(debugState.calls.filter(call => call[1] === 'conversion').length, 0, 'Debug checks never count as Ads conversions');
assert.equal(debugState.calls.find(call => call[1] === 'phone_click')[2].debug_mode, true);
assert.equal(debugNavigationPrevented, true, 'Debug contact checks do not place a call or open WhatsApp');
console.log('PASS: phone_click, whatsapp_click and booking_click; production/public-page guards, sanitized metadata, no duplicate loader, no Ads booking conversion, and isolated debug checks. No Google requests sent.');
