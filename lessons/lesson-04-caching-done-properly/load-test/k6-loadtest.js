// Lessons 2 and 4 — load test: how one URL behaves as more requests arrive at the SAME TIME.
// -----------------------------------------------------------------------------
// Lesson 4 uses it for three runs against the local site:
//     1) the home page, page cache OFF  -> WordPress builds every response (full PHP)
//     2) the home page, page cache ON   -> stored HTML served for logged-out visitors
//     3) the WooCommerce cart, cache ON -> a page a page cache must NOT store
//
// HOW TO RUN (PowerShell, from the folder containing this file):
//   k6 run -e TARGET=https://performance-demo.local/      k6-loadtest.js
//   k6 run -e TARGET=https://performance-demo.local/cart/ k6-loadtest.js
//
// Read in the end-of-run summary:
//   http_req_duration .... p(95)   = 95 out of 100 responses were faster than this
//   http_reqs ............ .../s   = requests per second
//   http_req_failed ...... %       = share of failed or timed-out requests
//
// k6 always acts as a logged-out visitor (no cookies), so it gets cached pages
// whenever the page cache is allowed to serve them.
// -----------------------------------------------------------------------------

import http from 'k6/http';
import { check, sleep } from 'k6';

// Target URL is passed on the command line with -e TARGET=...
const TARGET = __ENV.TARGET || 'https://performance-demo.local/';

export const options = {
  // Local uses its own certificate; skip the check on this local test site only.
  insecureSkipTLSVerify: true,

  // A staircase: hold at 10, then 30, then 50 virtual users at the same time.
  // Each `target` is the number of virtual users (VUs) sending requests at once.
  stages: [
    { duration: '10s', target: 10 },  // ramp up to 10 concurrent users
    { duration: '20s', target: 10 },  // hold 10
    { duration: '10s', target: 30 },  // ramp to 30
    { duration: '20s', target: 30 },  // hold 30
    { duration: '10s', target: 50 },  // ramp to 50
    { duration: '20s', target: 50 },  // hold 50  <-- watch p95 here
    { duration: '5s',  target: 0 },   // ramp down
  ],

  // Pass/fail lines so the summary is easy to read at a glance.
  // (A failing threshold does NOT stop the test; it just flags the result.)
  thresholds: {
    http_req_failed: ['rate<0.01'],     // <1% errors is healthy
    http_req_duration: ['p(95)<800'],   // 95% of responses under 800ms is healthy
  },
};

export default function () {
  const res = http.get(TARGET);
  check(res, {
    'status is 200': (r) => r.status === 200,
  });
  // Optional pause after each page, like a visitor reading it: -e THINK=1 (seconds).
  // Default 0 = no pause, as in Lesson 2.
  const think = Number(__ENV.THINK || 0);
  if (think > 0) sleep(think);
}
