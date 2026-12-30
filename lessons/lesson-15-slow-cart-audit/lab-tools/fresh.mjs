import {createRequire} from 'node:module';
import assert from 'node:assert/strict';
import {execFileSync} from 'node:child_process';
const {request}=createRequire(import.meta.url)('playwright-core');
const base='https://performance-demo.local';
const cart=await request.newContext({baseURL:base,ignoreHTTPSErrors:true});
function tag(action){
  const args=['-NoProfile','-File','lab-tools/wp.ps1','post','term',action,
              '43','product_tag','lesson-wrap','--by=slug'];
  console.log('pwsh',...args);
  execFileSync('pwsh',args,{stdio:'inherit'});
}
async function check(expected){
  const res=await cart.get('/wp-json/wc/store/v1/cart');
  const body=await res.json();
  assert.equal(body.items[0].id,43);
  const units=body.extensions['course-wrap'].units;
  console.log('Beanie expected',expected,'got',units);
  assert.equal(units,expected);
}
await cart.get('/?add-to-cart=43');
await check(1);
try {
  tag('remove');
  await check(0);
} finally {
  tag('add');
  await check(1);
  await cart.dispose();
}
