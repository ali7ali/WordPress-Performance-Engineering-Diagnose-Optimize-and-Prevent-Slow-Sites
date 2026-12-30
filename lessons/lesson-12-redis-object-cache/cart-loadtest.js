// The Lesson 4 load test, but every visitor has a cart of their own.
// k6 run cart-loadtest.js
import http from 'k6/http';
import { check } from 'k6';

const BASE = 'https://shop-copy.local';
const PRODUCTS = [43, 44, 45, 46, 50]; // beanie, belt, cap, sunglasses, polo
export const options = {
  insecureSkipTLSVerify: true, noCookiesReset: true, // a visitor keeps the same cart
  stages: [ // 10, then 30, then 50 visitors at the same time, as in Lesson 4
    { duration: '10s', target: 10 }, { duration: '20s', target: 10 },
    { duration: '10s', target: 30 }, { duration: '20s', target: 30 },
    { duration: '10s', target: 50 }, { duration: '20s', target: 50 }, { duration: '5s', target: 0 },
  ],
};
let mine = 0;
export default function () {
  if (!mine) { // first visit: put one product into the cart
    mine = PRODUCTS[__VU % PRODUCTS.length];
    http.get(`${BASE}/?add-to-cart=${mine}`);
  }
  const page = http.get(`${BASE}/cart/`);
  // Which product does the page show? (The cart data lies in the page, URL-encoded.)
  const found = String(page.body).match(/%22items%22%3A%5B%7B%22key%22.{0,130}?%22id%22%3A(\d+)/);
  check(page, { 'page opens': (r) => r.status === 200 });
  check(page, { 'my own product': () => found !== null && Number(found[1]) === mine });
}
