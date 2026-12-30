import {createRequire} from 'node:module';
import path from 'node:path';
import assert from 'node:assert/strict';
const {chromium}=createRequire(import.meta.url)('playwright-core');
const base='https://performance-demo.local';
process.env.TEMP=process.env.TMP=path.resolve('work');
const browser=await chromium.launch({channel:'chrome'});
const order=process.argv[2];
const mode=process.argv[3];
try {
  for (const name of order) {
    const id = name === 'A' ? 43 : 44;
    const ctx=await browser.newContext({ignoreHTTPSErrors:true});
    const request=ctx.request;
    await request.get(base+'/?add-to-cart='+id);
    const url=base+'/wp-json/wc/store/v1/cart';
    const res=await request.get(url);
    const cart=await res.json();
    const item=cart.items[0];
    assert.equal(item.id,id);
    const units=cart.extensions['course-wrap'].units;
    const expected=id===43 ? 1 : 0;
    console.log(name,item.name,'expected',expected,'got',units);
    if(mode==='fix') assert.equal(units,expected);
    const headers={Nonce:res.headers().nonce};
    const data={key:item.key,quantity:2};
    const update=await request.post(url+'/update-item',{headers,data});
    const body=await update.json();
    assert.equal(body.items[0].quantity,2);
    const count=body.extensions['course-wrap'].units;
    console.log(name,'quantity 2 expected',2*expected,'got',count);
    if(mode==='fix') assert.equal(count,2*expected);
    const remove=await request.post(url+'/remove-item',{
      headers:{Nonce:update.headers().nonce},data:{key:item.key}
    });
    const empty=await remove.json();
    assert.equal(empty.items.length,0);
    console.log(name,'empty expected 0 got',empty.extensions['course-wrap'].units);
    if(mode==='fix') assert.equal(empty.extensions['course-wrap'].units,0);
    await ctx.close();
  }
} finally {await browser.close()}
