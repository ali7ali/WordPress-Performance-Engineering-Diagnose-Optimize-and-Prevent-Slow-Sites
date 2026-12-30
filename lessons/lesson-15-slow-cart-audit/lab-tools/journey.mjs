import assert from 'node:assert/strict';
export const host = 'https://performance-demo.local';
const total = '.wc-block-components-totals-footer-item .wc-block-components-formatted-money-amount';
const plus = '.wc-block-components-quantity-selector__button--plus';

async function open(page, path) {
  const response = await page.goto(host + path, {timeout: 60000});
  assert.equal(response.status(), 200);
  assert.equal(new URL(page.url()).pathname, path);
  await page.waitForTimeout(550);
  return page.evaluate(() => {
    const nav = performance.getEntriesByType('navigation')[0];
    return {
      wait: nav.responseStart - nav.requestStart,
      lcp: window.lastLCP ?? null
    };
  });
}

export async function journey(page, mode, full = true) {
  const pages = {};
  await page.addInitScript(() => {
    new PerformanceObserver(list => {
      window.lastLCP = list.getEntries().at(-1).startTime;
    }).observe({type: 'largest-contentful-paint', buffered: true});
  });
  if (full) {
    for (const path of ['/', '/shop/', '/product/beanie/']) {
      pages[path] = await open(page, path);
    }
  }
  const add = await page.request.get(host + '/?add-to-cart=43');
  assert.equal(add.status(), 200);
  pages.cart = await open(page, '/cart/');
  const button = page.locator(plus).first();
  await button.waitFor();
  const amount = page.locator(total).last();
  await amount.filter({hasText:"$18.00"}).waitFor();
  await button.scrollIntoViewIfNeeded();
  await page.waitForTimeout(450);
  const reply = page.waitForResponse(r =>
    new URL(r.url()).pathname.endsWith('/wc/store/v1/cart/update-item') &&
    r.request().method() === 'POST'
  );
  await button.evaluate(el => el.addEventListener('click', () => {
    performance.mark('change');
  }, {once:true, capture:true}));
  await button.click();
  const updated = page.waitForFunction(selector => {
    const value = [...document.querySelectorAll(selector)].at(-1);
    if (value?.textContent.trim() === '$36.00') {
      return performance.measure('total visible in DOM','change').duration;
    }
  }, total);
  const response = await reply;
  assert.equal(response.status(), 200);
  const cart = await response.json();
  assert.equal(cart.items.length, 1);
  assert.equal(cart.items[0].id, 43);
  assert.equal(cart.items[0].quantity, 2);
  assert.equal(cart.totals.total_items, '3600');
  assert.equal(cart.totals.total_price, '3600');
  const units = cart.extensions['course-wrap']?.units;
  if (mode !== 'shared') assert.equal(units, mode === 'off' ? undefined : 2);
  const action = await (await updated).jsonValue();
  const split = await page.evaluate(() => {
    const click = performance.getEntriesByName('change')[0].startTime;
    const post = performance.getEntriesByType('resource')
      .find(r => r.name.includes('/cart/update-item'));
    return post ? {send: post.startTime-click, end: post.responseEnd-click} : {};
  });
  const timing = response.request().timing();
  const wait = timing.responseStart - timing.requestStart;
  const trace = response.headers()['server-timing'] ?? '';
  if (full) {
    pages.checkout = await open(page, '/checkout/');
    await page.locator('.wc-block-components-order-summary-item').filter({hasText:'Beanie'}).first().waitFor({state:'attached'});
    await page.getByText('$36.00',{exact:true}).filter({visible:true}).first().waitFor();
  }
  return {mode, pages, action, wait, units, trace, split};
}




