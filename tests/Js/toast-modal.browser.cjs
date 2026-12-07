// Isolated browser regression: actual Flux markup and CSS, no database writes.
// Run after npm run build; set PLAYWRIGHT_MODULE if Playwright is installed elsewhere.
const {chromium}=require(process.env.PLAYWRIGHT_MODULE || 'playwright');const fs=require('fs');const assert=require('assert/strict');const root=require('path').resolve(__dirname, '../..');
const {execFileSync}=require('child_process');
const markup=execFileSync('php',['-r',`require 'vendor/autoload.php'; $app=require 'bootstrap/app.php'; $app->make(Illuminate\\Contracts\\Console\\Kernel::class)->bootstrap(); echo Illuminate\\Support\\Facades\\Blade::render('<flux:modal name="editor-test"><input id="reason"><flux:modal.close><flux:button id="close">Close</flux:button></flux:modal.close></flux:modal><flux:toast.group position="top end" expanded><flux:toast /></flux:toast.group>');`],{cwd:root,encoding:'utf8'});
const workbenchMarkup = execFileSync('php', ['-r', `
    require 'vendor/autoload.php';
    $app = require 'bootstrap/app.php';
    $app->make(Illuminate\\Contracts\\Console\\Kernel::class)->bootstrap();
    Illuminate\\Support\\Facades\\View::share('errors', new Illuminate\\Support\\ViewErrorBag);
    echo Illuminate\\Support\\Facades\\Blade::render(
        '@include("translation-workbench::livewire.translation-workbench.page.header")
         @include("translation-workbench::livewire.translation-workbench.tabs.findings.index")
         <x-common.toasts />',
        [
            'scanAction' => ['reusable' => false],
            'testToken' => '',
            'rows' => new Illuminate\\Pagination\\LengthAwarePaginator([], 0, 25),
            'findingsSort' => 'id',
            'findingsDirection' => 'asc',
            'status' => 'open',
            'includeArchived' => false,
            'unassignedOnly' => false,
            'searchCaseSensitive' => false,
            'searchWholeWord' => false,
            'searchWholeLiteral' => false,
            'pageSize' => 25,
        ]
    );
`], {cwd: root, encoding: 'utf8'});
(async()=>{const browser=await chromium.launch({headless:true});try {const page=await browser.newPage();page.setDefaultTimeout(4000);const errors=[];page.on('pageerror',e=>errors.push(e.message));
const manifest=JSON.parse(fs.readFileSync(root+'/public/build/manifest.json'));const css=manifest['resources/css/app.css'].file;
await page.route('https://notice.test/**',r=>{const p=new URL(r.request().url()).pathname;const paths={'/flux.js':'vendor/livewire/flux-pro/dist/flux.js','/livewire.js':'vendor/livewire/livewire/dist/livewire.js','/core.js':'resources/js/notices/notice-core.js','/app.css':'public/build/'+css};if(paths[p])return r.fulfill({contentType:p.endsWith('.css')?'text/css':'text/javascript',body:fs.readFileSync(root+'/'+paths[p],'utf8')});return r.fulfill({contentType:'text/html',body:`<html><head><link rel="stylesheet" href="/app.css"></head><body>${p === '/workbench' ? `<main class="p-8">${workbenchMarkup}</main>` : markup}<script type="module" src="/core.js"></script><script src="/flux.js"></script><script src="/livewire.js" data-csrf="fixture" data-update-uri="/update"></script></body></html>`});});
await page.goto('https://notice.test/');await page.waitForFunction(()=>document.querySelector('ui-toast-group')?.showToast);
await page.evaluate(()=>{document.querySelector('dialog').showModal();window.addEventListener('test-focus',()=>document.querySelector('#reason').focus());document.dispatchEvent(new CustomEvent('toast-show',{detail:{duration:0,slots:{heading:'Reason required',text:'Select a reason.'},dataset:{noticeScope:'editor:1'},action:{label:'Go to field',event:'test-focus'}}}));});
// Simulate a modal DOM update detaching the relocated host while a toast is open.
await page.waitForTimeout(400);
const beforeDetach = await page.locator('[data-flux-toast-dialog]').boundingBox();
await page.locator('ui-toast-group').evaluate(el => el.remove());
await page.waitForFunction(()=>document.querySelector('ui-toast-group')?.matches(':popover-open'));
assert.equal(await page.locator('ui-toast-group').evaluate(el=>!!el.closest('dialog')),true);
const afterDetach = await page.locator('[data-flux-toast-dialog]').boundingBox();
assert.ok(Math.abs(beforeDetach.x-afterDetach.x)<2 && Math.abs(beforeDetach.y-afterDetach.y)<2, 'Toast must keep its viewport position after host restoration');
await page.locator('[data-flux-toast-action-button]').click();await page.waitForFunction(()=>document.activeElement.id==='reason');assert.equal(await page.locator('dialog').evaluate(el=>el.open),true);
await page.evaluate(() => document.dispatchEvent(new CustomEvent('toast-show', {detail: {
    duration: 0, slots: {heading: 'Dismiss this field error'}, dataset: {variant: 'danger', noticeId: 'dismiss-test'},
}})));
const dismissToast = page.locator('[data-notice-id="dismiss-test"]');
await dismissToast.locator('ui-close button').click();
await dismissToast.waitFor({state: 'detached'});
assert.equal(await page.locator('dialog').evaluate(el => el.open), true, 'Dismissing a toast must leave the modal open');
await page.locator('#close').click();await page.waitForTimeout(200);assert.equal(await page.locator('ui-toast-group').evaluate(el=>!!el.closest('dialog')),false);assert.deepEqual(errors,[]);console.log('PASS: physical toast click focuses input, modal stays open, host restored on close');

await page.evaluate(() => document.querySelector('dialog').showModal());
await page.mouse.click(10, 10);
await page.locator('dialog').waitFor({state: 'hidden'});

await page.evaluate(() => {
    const dialog = document.querySelector('dialog');
    dialog.showModal();
    document.dispatchEvent(new CustomEvent('toast-show', {detail: {
        duration: 0,
        slots: {heading: 'Still visible'},
    }}));
    document.dispatchEvent(new CustomEvent('toast-show', {detail: {
        duration: 700,
        slots: {heading: 'Translation drafts saved'},
    }}));
    const toast = document.querySelector('[data-flux-toast-dialog]:last-child');
    toast.firstElementChild.addEventListener('transitionrun', event => {
        if (event.currentTarget.style.opacity === '0') dialog.close();
    });
});
const fadingToast = page.locator('[data-flux-toast-dialog]').filter({hasText: 'Translation drafts saved'});
await page.locator('dialog').waitFor({state: 'hidden'});
await fadingToast.waitFor({state: 'detached'});
await page.locator('[data-flux-toast-dialog]').filter({hasText: 'Still visible'}).waitFor();
console.log('PASS: closing the editor during the fade removes the departing toast');

await page.goto('https://notice.test/workbench');
await page.waitForFunction(() => window.Livewire && document.querySelector('ui-toast-group')?.showToast);
assert.equal(await page.locator('ui-toast-group').getAttribute('position'), 'top end');
const scanButton = page.locator('button[wire\\:click="openNewSourceScan"]').last();
const scanPosition = await scanButton.boundingBox();
const tablePosition = await page.locator('table').boundingBox();
assert.ok(scanPosition.y + scanPosition.height <= tablePosition.y, 'Scan action must appear above the Findings table');
await scanButton.evaluate(button => {
    button.addEventListener('click', () => {
        button.dataset.clicks = String(Number(button.dataset.clicks ?? 0) + 1);
    });
});
for (const key of [11, 12]) {
    await page.evaluate(key => {
        document.dispatchEvent(new CustomEvent('toast-show', {detail: {
            duration: 0,
            slots: {
                heading: 'Translation drafts saved',
                text: `Key record #${key} · Languages: en, de. Publication is a separate step.`,
            },
            dataset: {variant: 'success'},
        }}));
    }, key);
    await page.waitForFunction(count => document.querySelectorAll('[data-flux-toast-dialog]').length === count, key - 10);
    await scanButton.click();
    assert.equal(await scanButton.getAttribute('data-clicks'), String(key - 10));
}
await page.locator('[data-flux-toast-dialog] ui-close button').last().click();
assert.equal(await page.locator('[data-flux-toast-dialog]').count(), 1);
assert.deepEqual(errors, []);
console.log('PASS: stacked Workbench notices leave the Findings scan button clickable');
}finally{await browser.close()}})().catch(e=>{console.error(e.message);process.exit(1)});
