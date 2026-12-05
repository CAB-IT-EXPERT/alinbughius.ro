import assert from 'node:assert/strict';

const origin = process.env.SEO_TEST_ORIGIN || 'http://127.0.0.1:8077';
const production = 'https://alinbughius.ro';
const response = await fetch(origin + '/sitemap.xml');
assert.equal(response.status, 200);
const sitemap = await response.text();
const urls = [...sitemap.matchAll(/<loc>(.*?)<\/loc>/g)].map(match => match[1]);
assert.equal(urls.length, 9);
assert.equal(new Set(urls).size, urls.length);
assert.ok(urls.every(url => url.startsWith(production + '/') && !url.includes('#') && !url.includes('?')));
const titles = new Set(), descriptions = new Set();
for (const url of urls) {
  const path = new URL(url).pathname;
  const page = await fetch(origin + path);
  assert.equal(page.status, 200, path);
  assert.ok(!/noindex/i.test(page.headers.get('x-robots-tag') || ''), path);
  assert.ok(page.headers.get('content-security-policy').includes('https://*.analytics.google.com'), 'Regional GA4 collection is permitted on public pages');
  const html = await page.text();
  assert.equal((html.match(/<h1(?:\s|>)/g) || []).length, 1, path + ' has one main heading');
  assert.ok(html.includes('rel="canonical" href="' + url + '"'), path + ' canonical');
  assert.ok(html.includes('property="og:url" content="' + url + '"'), path + ' social URL');
  const title = html.match(/<title>(.*?)<\/title>/s)?.[1];
  const description = html.match(/name="description" content="([^"]+)"/)?.[1];
  assert.ok(title && description && !titles.has(title) && !descriptions.has(description), path + ' unique metadata');
  titles.add(title); descriptions.add(description);
  const graph = JSON.parse(html.match(/<script type="application\/ld\+json">(.*?)<\/script>/s)[1])['@graph'];
  assert.ok(graph.some(node => node['@type'] === 'Organization'));
  assert.ok(graph.some(node => node['@type'] === 'Person'));
  const webPage = graph.find(node => node['@type'] === 'WebPage');
  assert.equal(webPage.url, url);
  const faq = graph.find(node => node['@type'] === 'FAQPage');
  assert.equal(faq.mainEntity.length, 6);
  for (const question of faq.mainEntity) assert.ok(html.includes(question.name), 'Structured FAQ is visible in the page');
  assert.ok(!graph.some(node => node.aggregateRating || node.review), 'No self-serving review markup');
  if (path !== '/') {
    const service = graph.find(node => node['@type'] === 'Service');
    assert.equal(service.url, url);
    assert.ok(html.includes('<h1>' + service.name + '</h1>'));
    assert.ok(html.includes(service.description));
    assert.ok(html.includes(service.offers.price + ' lei'));
    assert.ok(graph.some(node => node['@type'] === 'BreadcrumbList'));
    assert.ok(/data-book="[a-z-]+"/.test(html));
  } else {
    for (const serviceUrl of urls.slice(1)) assert.ok(html.includes('href="' + new URL(serviceUrl).pathname + '"'));
    assert.ok(html.includes('class="hero-services-button" href="#servicii"'));
  }
  console.log('PASS page, canonical, H1, metadata, structured data and public service links:', path);
}
const robots = await (await fetch(origin + '/robots.txt')).text();
assert.match(robots, /User-agent: \*\s+Allow: \//);
assert.match(robots, /Disallow: \/admin\//);
assert.match(robots, /Disallow: \/api\//);
assert.match(robots, /Disallow: \/confirmare.php/);
assert.ok(robots.includes('Sitemap: ' + production + '/sitemap.xml'));
for (const path of ['/agents.md', '/llms.txt']) {
  const guide = await fetch(origin + path);
  assert.equal(guide.status, 200);
  const text = await guide.text();
  for (const url of urls.slice(1)) assert.ok(text.includes(url), 'Discovery guide links to every canonical service');
  assert.ok(!/password|ftp-access|cpsess|request_id/i.test(text), 'No private implementation data in public guides');
}
const legal = await fetch(origin + '/confidentialitate.php');
assert.match(legal.headers.get('x-robots-tag') || '', /noindex/);
assert.ok(!legal.headers.get('content-security-policy').includes('analytics.google.com'), 'Private/legal pages cannot collect Analytics');
console.log('PASS sitemap, public AI guides, all-crawler access and private-page exclusion. No browser scripts or Google events executed.');
