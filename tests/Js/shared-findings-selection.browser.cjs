// Runs Flux/Livewire selection against an isolated fixture; no application server or database.
const { chromium } = require(process.env.PLAYWRIGHT_MODULE || 'playwright');
const fs = require('fs');
const assert = require('assert/strict');
const path = require('path');
const root = path.resolve(__dirname, '../..');

async function checkAutomaticWorkflowReset(browser) {
 const page = await browser.newPage();
 const errors = [];
 page.on('pageerror', error => errors.push(error.message));
 const field = 'automaticWorkflowKeys';
 let rows = ['11', '12'];
 const snapshot = {
  data: { [field]: [[], { s: 'arr' }] },
  memo: { id: 'workflow-test', name: 'workflow-test', path: '/', method: 'GET', children: [], scripts: [], assets: [], errors: [], locale: 'en' },
  checksum: 'fixture',
 };
 const render = (state, initial = false) => {
  const serialized = JSON.stringify(state).replaceAll('&', '&amp;').replaceAll('"', '&quot;');
  return `<div wire:id="workflow-test" ${initial ? `wire:snapshot="${serialized}" wire:effects="{}"` : ''}>
   <ui-checkbox-group wire:key="workflow-selection-${rows.join('-')}" wire:model.live.self="${field}">
    <table><thead><tr><th><ui-checkbox all id="all" ${rows.length ? '' : 'disabled'}></ui-checkbox></th></tr></thead>
    <tbody>${rows.map(id => `<tr wire:key="work-${id}"><td><ui-checkbox value="${id}"></ui-checkbox></td></tr>`).join('')}</tbody></table>
   </ui-checkbox-group>
   <button id="start" wire:click="startAutomaticWorkflow">Start</button>
   <button id="reload" wire:click="reloadWork">Reload work</button>
  </div>`;
 };
 await page.route('https://checkbox.test/**', async route => {
  const pathname = new URL(route.request().url()).pathname;
  if (pathname === '/flux.js') return route.fulfill({ contentType: 'application/javascript', path: path.join(root, 'vendor/livewire/flux-pro/dist/flux.js') });
  if (pathname === '/livewire.js') return route.fulfill({ contentType: 'application/javascript', path: path.join(root, 'vendor/livewire/livewire/dist/livewire.js') });
  if (pathname === '/update') {
   const components = route.request().postDataJSON().components.map(commit => {
    const state = JSON.parse(commit.snapshot);
    if (commit.updates[field]) state.data[field][0] = commit.updates[field];
    for (const { method } of commit.calls) {
     if (method === 'startAutomaticWorkflow') {
      state.data[field][0] = [];
      if (rows.length === 2) rows = [];
     }
     if (method === 'reloadWork') rows = ['13'];
    }
    return { snapshot: JSON.stringify(state), effects: { html: render(state) } };
   });
   return route.fulfill({ json: { components, assets: [] } });
  }
  return route.fulfill({ contentType: 'text/html', body: `<html><head><style>ui-checkbox { display: block; width: 18px; height: 18px; }</style></head><body>${render(snapshot, true)}<script src="/flux.js"></script><script src="/livewire.js" data-csrf="fixture" data-update-uri="/update"></script></body></html>` });
 });
 const act = async selector => {
  await Promise.all([
   page.waitForResponse('https://checkbox.test/update'),
   page.locator(selector).click(),
  ]);
 };
 const expectChecked = async (selector, checked) => {
  await page.waitForFunction(([selector, checked]) => document.querySelector(selector)?.getAttribute('aria-checked') === String(checked), [selector, checked]);
 };
 const state = () => page.evaluate(field => Array.from(Livewire.first().get(field)).sort(), field);

 await page.goto('https://checkbox.test/');
 await page.waitForFunction(() => window.Livewire?.first());
 await act('#all');
 assert.deepEqual(await state(), ['11', '12']);
 await expectChecked('#all', true);
 await act('#start');
 await page.waitForSelector('#all[disabled]');
 await expectChecked('#all', false);
 assert.deepEqual(await state(), []);

 await act('#reload');
 await page.waitForSelector('#all:not([disabled])');
 await expectChecked('#all', false);
 await expectChecked('ui-checkbox[value="13"]', false);
 await act('#all');
 await expectChecked('ui-checkbox[value="13"]', true);
 assert.deepEqual(await state(), ['13']);

 // A blocked item can stay on the page even though the workflow consumes the selection.
 await act('#start');
 await expectChecked('#all', false);
 await expectChecked('ui-checkbox[value="13"]', false);
 assert.deepEqual(await state(), []);
 assert.deepEqual(errors, []);
 await page.close();
 console.log('automaticWorkflowKeys: PASS: resets after the run, with an empty list, new rows, and retained rows');
}

(async () => {
 const browser = await chromium.launch({headless:true});
 try {
  for (const selectionField of ['sharedSelection', 'selectedReviewRevisions', 'reviewLocales', 'publicationLocales']) {
  const page = await browser.newPage();
  const errors=[];page.on('pageerror',e=>errors.push(e.message));
  const snapshot=JSON.stringify({data:{[selectionField]:[['99','12'],{s:'arr'}]},memo:{id:'shared-test',name:'shared-test',path:'/',method:'GET',children:[],scripts:[],assets:[],errors:[],locale:'en'},checksum:'fixture'}).replaceAll('&','&amp;').replaceAll('"','&quot;');
  await page.route('https://checkbox.test/**', async route=>{
   const pathname=new URL(route.request().url()).pathname;
   if(pathname==='/flux.js')return route.fulfill({contentType:'application/javascript',body:fs.readFileSync(path.join(root, 'vendor/livewire/flux-pro/dist/flux.js'),'utf8')});
   if(pathname==='/livewire.js')return route.fulfill({contentType:'application/javascript',body:fs.readFileSync(path.join(root, 'vendor/livewire/livewire/dist/livewire.js'),'utf8')});
   if(pathname==='/update') {
    const req=route.request().postDataJSON();
    return route.fulfill({json:{components:req.components.map(c=>{const s=JSON.parse(c.snapshot);if(c.updates[selectionField])s.data[selectionField]=[c.updates[selectionField],{s:'arr'}];return {snapshot:JSON.stringify(s),effects:{}}}),assets:[]}});
   }
   return route.fulfill({contentType:'text/html',body:`<html><body><div wire:id="shared-test" wire:snapshot="${snapshot}" wire:effects="{}"><ui-checkbox-group><table><thead><tr><th><ui-checkbox all id="all"></ui-checkbox></th></tr></thead><tbody>${['11','12','13','14'].map(id=>`<tr><td><ui-checkbox value="${id}" wire:model.live="${selectionField}" ${['11','14'].includes(id)?'disabled':''}></ui-checkbox></td></tr>`).join('')}</tbody></table></ui-checkbox-group></div><script src="/flux.js"></script><script src="/livewire.js" data-csrf="fixture" data-update-uri="/update"></script></body></html>`});
  });
  await page.goto('https://checkbox.test/');
  await page.waitForFunction(()=>window.Livewire?.first());
  const state=()=>page.evaluate(field=>Array.from(Livewire.first().get(field)).sort(), selectionField);
  assert.deepEqual(await state(),['12','99']);
  assert.equal(await page.locator('#all').evaluate(el=>el.indeterminate),true);
  await page.locator('#all').evaluate(el=>el.click());
  await page.waitForTimeout(400);
  assert.deepEqual(await state(),['12','13','99']);
  assert.equal(await page.locator('#all').getAttribute('aria-checked'),'true');
  assert.equal(await page.locator('ui-checkbox[value="11"]').getAttribute('aria-checked'),'false');
  await page.locator('#all').evaluate(el=>el.click());
  await page.waitForTimeout(400);
  assert.deepEqual(await state(),['99']);
  assert.equal(await page.locator('#all').getAttribute('aria-checked'),'false');
  assert.deepEqual(errors,[]);
  await page.close();
  console.log(selectionField + ': PASS: partial selection, select all, disabled exclusions, clear page, retained off-page selection with Flux and Livewire');
  }
 await checkAutomaticWorkflowReset(browser);
 } finally {await browser.close();}
})().catch(e=>{console.error(e);process.exit(1)});
