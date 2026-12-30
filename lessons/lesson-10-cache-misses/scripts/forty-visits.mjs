// 40 visits in 5 seconds, spread over the pages in the sitemap. For your own test site only. Usage: node forty-visits.mjs
process.env.NODE_TLS_REJECT_UNAUTHORIZED = '0'; process.removeAllListeners('warning');
const SITE = 'https://performance-demo.local', UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/143.0 forty-visits';
const get = async url => { const t = performance.now(), r = await fetch(url, { headers: { 'user-agent': UA }, signal: AbortSignal.timeout(20000) }), ms = performance.now() - t; return { ms, text: await r.text() }; };
const links = async url => [...(await get(url)).text.matchAll(/<loc>([^<]*)/g)].map(m => m[1]);
const pages = []; for (const map of await links(SITE + '/wp-sitemap.xml')) pages.push(...await links(map));
const use = pages.filter(p => !/\/(cart|checkout|my-account)\//.test(p));
const times = await Promise.all(Array.from({ length: 40 }, async (_, i) => { await new Promise(r => setTimeout(r, i * 125)); return (await get(use[(i * 7) % use.length])).ms; }));
times.sort((a, b) => a - b);
console.log(`middle visit:     ${Math.round(times[20])} ms\nslowest visit:    ${Math.round(times[39])} ms\nover one second:  ${times.filter(t => t > 1000).length} of 40`);
