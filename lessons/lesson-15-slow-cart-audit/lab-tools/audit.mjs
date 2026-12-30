import { createRequire } from 'node:module';
import fs from 'node:fs';
import path from 'node:path';
import { journey, host } from './journey.mjs';
const require = createRequire(import.meta.url);
const { chromium, devices } = require('playwright-core');
const dir = '../../../lab-sites/perf-demo/app/public/wp-content/plugins/course-wrap/';
const job = process.argv[2];
const orders = {
  probe: ['old update off fix'],
  phone: ['old update fix'],
  warm: ['old update fix'],
  baseline: ['old old','old old','old old'],
  compare: ['old update fix','fix update old','update fix old',
            'old fix update','fix old update','update old fix']
};
const rounds = job === 'compare' ? orders.compare.concat(orders.compare) : orders[job];
const log = 'lab-results/' + process.argv[3] + '.jsonl';
if (fs.existsSync(log)) throw Error('Choose a fresh output name');
process.env.TEMP = process.env.TMP = path.resolve('work');
const browser = await chromium.launch({
  channel:'chrome', args:['--no-proxy-server','--host-resolver-rules=MAP performance-demo.local 127.0.0.1']
});
try {
  for (const [index, order] of rounds.entries()) {
    for (const mode of order.split(' ')) {
      fs.writeFileSync(dir+'release.txt',mode);
      const viewport = job === 'phone' ? devices['iPhone 16'] : {};
      if (!viewport) throw Error('Check device preset');
      const ctx = await browser.newContext({...viewport,ignoreHTTPSErrors:true});
      try {
        const page = await ctx.newPage();
        page.setDefaultTimeout(18000);
        await page.route('**/*', r => r.request().url().startsWith(host+'/') ?
          r.continue() : r.abort());
        const row = await journey(page,mode,job !== 'probe');
        fs.appendFileSync(log,JSON.stringify({round:index+1,...row})+'\n');
        console.log(index+1,mode,row.action,row.wait,row.units,row.trace);
      } catch (error) {
        fs.appendFileSync(log,JSON.stringify({round:index+1,mode,error:error.message.slice(0,140)})+'\n');
        throw error;
      } finally {await ctx.close()}
    }
  }
} finally {
  fs.writeFileSync(dir+'release.txt','old');
  await browser.close();
}
