// A polite bot: it reads robots.txt, starts at the shop, and opens every shop and product link it may open. For your own test site only. Usage: node shop-bot.mjs <max pages>
process.env.NODE_TLS_REJECT_UNAUTHORIZED = '0'; process.removeAllListeners('warning');
const SITE = 'https://performance-demo.local', MAX = Number(process.argv[2] || 40);
const get = async path => { const r = await fetch(SITE + path, { headers: { 'user-agent': 'LessonBot/1.0 (test bot for the lab site)' } }); return r.text(); };
const rules = (await get('/robots.txt')).split(/\r?\n/).filter(l => /^Disallow: \S/.test(l)).map(l => new RegExp('^' + l.slice(10).replace(/[.+?^${}()|[\]\\]/g, '\\$&').replace(/\*/g, '.*')));
const seen = new Set(['/shop/']), refused = new Set(), queue = ['/shop/']; let opened = 0, filters = 0;
while (queue.length && opened < MAX) {
  const path = queue.shift(), html = await get(path); opened++; if (/[?&]filter_/.test(path)) filters++;
  for (const m of html.matchAll(/<a\s[^>]*href="([^"]+)"/g)) {
    const link = m[1].replace(/&#0?38;|&amp;/g, '&').split('#')[0].replace(SITE, '');
    if (!/^\/(shop|product)\//.test(link) || seen.has(link)) continue;
    if (rules.some(r => r.test(link))) { refused.add(link); continue; }
    seen.add(link); queue.push(link);
  }
}
console.log(`pages opened:            ${opened}\nof them, filter addresses: ${filters}\nstill waiting:           ${queue.length}\nnot allowed by robots.txt: ${refused.size}`);
