import { createRequire } from 'node:module';
import path from 'node:path';
import fs from 'node:fs';
import { journey, host } from './journey.mjs';
const require = createRequire(import.meta.url);
const { chromium } = require('playwright-core');
const log='lab-results/motion.jsonl';
if(fs.existsSync(log)) throw Error('Archive the earlier run first');
process.env.TEMP=process.env.TMP=path.resolve('work');
const browser=await chromium.launch({channel:'chrome'});
try {
  for(const key of 'NRRNNRRN') {
    const reducedMotion = key === 'R' ? 'reduce' : 'no-preference';
    const ctx=await browser.newContext({reducedMotion,ignoreHTTPSErrors:true});
    const page=await ctx.newPage();
    await page.route('**/*',r=>r.request().url().startsWith(host+'/') ?
      r.continue() : r.abort());
    const row=await journey(page,'old',false);
    const reduced=await page.evaluate(() =>
      matchMedia('(prefers-reduced-motion: reduce)').matches
    );
    if(reduced !== (key === 'R')) throw Error('Media mismatch');
    console.log(reducedMotion, 'response',row.split.end,'DOM',row.action);
    fs.appendFileSync(log,JSON.stringify({reduced,...row})+'\n');
    await ctx.close();
  }
} finally {await browser.close()}
