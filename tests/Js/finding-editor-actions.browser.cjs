// Tests actual editor focus handler and submit bindings with isolated Alpine state and Flux markup.
// No application requests or database writes. Run after npm run build.
const {chromium}=require(process.env.PLAYWRIGHT_MODULE || 'playwright');const fs=require('fs');const {execFileSync}=require('child_process');const assert=require('assert/strict');const root=require('path').resolve(__dirname, '../..');
const markup = execFileSync('php', ['-r', `
    require 'vendor/autoload.php';
    $app=require 'bootstrap/app.php';
    $app->make(Illuminate\\Contracts\\Console\\Kernel::class)->bootstrap();
    echo Illuminate\\Support\\Facades\\Blade::render(<<<'BLADE'
<div id="workbench-fixture">
<flux:modal name="editor">
    <flux:select data-editor-error-target="reason" variant="listbox" searchable>
        <flux:select.option value="test">Test reason</flux:select.option>
    </flux:select>
    @include("translation-workbench::livewire.translation-workbench.shared.submit-drafts")
    <div id="source-placeholders">
        @include("translation-workbench::livewire.translation-workbench.shared.translation-placeholders", ["field" => "sourceLanguageValue"])
        <flux:textarea x-model="state.sourceLanguageValue" />
        @include("translation-workbench::livewire.translation-workbench.shared.translation-character-count", ["field" => "sourceLanguageValue"])
    </div>
    <div id="target-placeholders">
        @include("translation-workbench::livewire.translation-workbench.shared.translation-placeholders", ["field" => "value"])
        <flux:textarea data-editor-error-target="value" x-model="state.value" />
        @include("translation-workbench::livewire.translation-workbench.shared.translation-character-count", ["field" => "value"])
    </div>
</flux:modal>
<flux:modal name="generation-assignment-confirmation"><button>Confirm assignment</button></flux:modal>
<flux:modal name="workbench-shared-findings"><button>Review shared assignment</button></flux:modal>
<flux:modal name="workbench-shared-assignment-confirmation"><button>Confirm shared assignment</button></flux:modal>
<flux:toast.group><flux:toast /></flux:toast.group>
</div>
BLADE, ['selected'=>11,'context'=>['sourceRevision'=>1,'sourceText'=>'Save','revision'=>['id'=>2,'value'=>'Speichern']]]);
`], {cwd: root, encoding: 'utf8'});
const view=fs.readFileSync(root+'/packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/modals/finding-editor.blade.php','utf8');const handler=view.match(/x-on:workbench-editor-error-focus.window="([\s\S]*?)"/)[1].replaceAll('$wire','state');
const draftHandler = view.match(/x-on:workbench-select-translation-draft.window="([\s\S]*?)"/)[1].replaceAll('$wire', 'state');
const state={$id:'fixture',selected:11,editorOpen:true,confirmOpen:false,locale:'de',loadedLocale:'de',sourceLanguageValue:'Save',value:'Speichern',selectedSubLanguages:[],subLanguageRevisions:{},subLanguageSavedValues:{},subLanguageValues:{}};
const html=markup.replace('<ui-modal ',`<ui-modal x-data='${JSON.stringify({state})}' x-on:workbench-editor-error-focus.window="${handler}" x-on:workbench-select-translation-draft.window="${draftHandler}" `)
    .replaceAll('this.$wire.$get(', '((field) => state[field])(')
    .replaceAll('this.$wire.sourceLanguageValue', 'state.sourceLanguageValue')
    .replaceAll('$wire.', 'state.');
(async()=>{const browser=await chromium.launch({headless:true});try{const page=await browser.newPage();page.setDefaultTimeout(5000);const errors=[];page.on('pageerror',e=>errors.push(e.message));const css=JSON.parse(fs.readFileSync(root+'/public/build/manifest.json'))['resources/css/app.css'].file;
await page.route('https://actions.test/**',r=>{const p=new URL(r.request().url()).pathname;const paths={'/flux.js':'vendor/livewire/flux-pro/dist/flux.js','/livewire.js':'vendor/livewire/livewire/dist/livewire.js','/core.js':'resources/js/notices/notice-core.js','/app.css':'public/build/'+css};if(paths[p])return r.fulfill({contentType:p.endsWith('.css')?'text/css':'text/javascript',body:fs.readFileSync(root+'/'+paths[p],'utf8')});return r.fulfill({contentType:'text/html',body:`<html><head><link rel="stylesheet" href="/app.css"></head><body>${html}<script type="module" src="/core.js"></script><script src="/flux.js"></script><script src="/livewire.js" data-csrf="fixture" data-update-uri="/update"></script></body></html>`});});await page.goto('https://actions.test/');
await page.waitForFunction(()=>window.Alpine);
const editorDialog = page.locator('dialog[data-modal="editor"]');
await editorDialog.evaluate(dialog => {
    Alpine.$data(dialog.closest('ui-modal')).state.$el = document.getElementById('workbench-fixture');
    dialog.showModal();
});
const enabled=()=>page.locator('button[wire\\:click="submitForReview"]').first().isEnabled();assert.equal(await enabled(),true);
async function change(values){await page.evaluate(values=>Object.assign(Alpine.$data(document.querySelector('ui-modal')).state,values),values);await page.waitForTimeout(30);}
await page.evaluate(()=>{ Alpine.$data(document.querySelector('[data-flux-button-group]')).hasSavedBase=false; });await page.waitForTimeout(30);assert.equal(await enabled(),false);
await page.evaluate(()=>{ Alpine.$data(document.querySelector('[data-flux-button-group]')).hasSavedBase=true; });
await change({sourceLanguageValue:'Changed source'});assert.equal(await enabled(),false);await change({sourceLanguageValue:'Save'});
await change({value:'   '});assert.equal(await enabled(),false);
await change({sourceLanguageValue:'',value:'Speichern'});assert.equal(await enabled(),false);
await change({sourceLanguageValue:'Save'});
await change({value:'Changed'});assert.equal(await enabled(),false);await change({value:'Speichern',selectedSubLanguages:['de-AT']});assert.equal(await enabled(),false);
await change({subLanguageRevisions:{'de-AT':3},subLanguageValues:{'de-AT':'Speichern'},subLanguageSavedValues:{'de-AT':'Speichern'}});assert.equal(await enabled(),true);
await change({subLanguageValues:{'de-AT':'Changed'}});assert.equal(await enabled(),false);
await page.evaluate(()=>document.dispatchEvent(new CustomEvent('toast-show',{detail:{duration:0,slots:{text:'Reason required'},action:{label:'Go to field',event:'workbench-editor-error-focus',params:{component:'fixture',finding:11,target:'reason'}}}})));
await page.locator('[data-flux-toast-action-button]').click();await page.waitForFunction(()=>document.activeElement.closest('[data-flux-select-search]'));assert.equal(await editorDialog.evaluate(e=>e.open),true);assert.deepEqual(errors,[]);console.log('PASS: real select opens and focuses search; main/variant edits disable submission');

await page.keyboard.press('Escape');
const assignmentScope = 'finding-editor:fixture';
const showAssignmentError = (field, text) => page.evaluate(({scope, field, text}) => {
    const id = scope + ':' + field;
    document.dispatchEvent(new CustomEvent('toast-show', {detail: {
        duration: 0,
        slots: {text},
        dataset: {variant: 'danger', noticeScope: scope, noticeId: id, replaceNoticeId: id},
    }}));
}, {scope: assignmentScope, field, text});
const keyToast = page.locator(`[data-notice-id="${assignmentScope}:assignmentKey"]`);
const reasonToast = page.locator(`[data-notice-id="${assignmentScope}:assignmentReason"]`);
await showAssignmentError('assignmentKey', 'Choose a translation key');
await showAssignmentError('assignmentReason', 'Choose a reason');
await keyToast.waitFor();
await reasonToast.waitFor();
await showAssignmentError('assignmentReason', 'Select a reason to continue');
assert.equal(await reasonToast.count(), 1);
assert.match(await reasonToast.textContent(), /Select a reason to continue/);
await editorDialog.evaluate((dialog, id) => {
    dialog.dispatchEvent(new CustomEvent('buergerfrs:remove-notice', {bubbles: true, detail: {id}}));
}, assignmentScope + ':assignmentKey');
await keyToast.waitFor({state: 'detached'});
await reasonToast.waitFor();
assert.deepEqual(errors, []);
console.log('PASS: replacing and clearing assignment notices preserves the other field notice');

await change({
    sourceLanguageValue: 'See Path::name at :line::column (:reason).',
    value: 'Bei :line (:reason).',
});
const badges = (scope, title) => page.locator('#' + scope + '-placeholders')
    .locator('[data-flux-tooltip]').filter({has: page.getByText(title, {exact: true})})
    .locator('[x-text="name"]').allTextContents();
assert.deepEqual(await badges('source', 'Source placeholder'), [':line', ':column', ':reason']);
assert.deepEqual(await badges('target', 'Matching placeholder'), [':line', ':reason']);
assert.deepEqual(await badges('target', 'Missing source placeholder'), [':column']);
const missing = page.locator('#target-placeholders [data-flux-tooltip]').filter({hasText: 'Missing source placeholder'});
await missing.locator('[x-text="name"]').hover();
await missing.locator('[data-flux-tooltip-content]:popover-open').waitFor({timeout: 3000});
assert.equal(await page.locator('[id$="-placeholders"] [title]').count(), 0);
await change({value: 'Bei :line::column (:reason) :extra.'});
assert.deepEqual(await badges('target', 'Unexpected target placeholder'), [':extra']);
assert.deepEqual(await badges('target', 'Matching placeholder'), [':line', ':column', ':reason']);
assert.deepEqual(await badges('target', 'Missing source placeholder'), []);
assert.deepEqual(errors, []);
console.log('PASS: adjacent placeholders render individually and missing badges clear after editing');

const sourceCount = page.locator('[data-translation-character-count="sourceLanguageValue"]');
const targetCount = page.locator('[data-translation-character-count="value"]');
await page.locator('#source-placeholders textarea').fill('e\u0301👩🏽‍💻\nA');
assert.equal(await sourceCount.textContent(), '4');
await page.locator('#target-placeholders textarea').fill('');
assert.equal(await targetCount.textContent(), '0');
await change({value: 'e\u0301👩🏽‍💻\nA'});
assert.equal(await targetCount.textContent(), '4');
assert.equal(await sourceCount.textContent(), '4');
assert.deepEqual(errors, []);
console.log('PASS: character counts react to input and draft updates and count combined Unicode characters');

const target = page.locator('#target-placeholders textarea');
await target.fill('No active usage recorded');
const confirmation = page.locator('dialog[data-modal="generation-assignment-confirmation"]');
await confirmation.evaluate(dialog => dialog.showModal());
await confirmation.getByRole('button', {name: 'Confirm assignment'}).focus();
const selectDraft = () => page.locator('#workbench-fixture').evaluate(root => {
    root.dispatchEvent(new CustomEvent('workbench-select-translation-draft', {bubbles: true}));
});
await selectDraft();
assert.equal(await confirmation.evaluate(dialog => dialog.contains(document.activeElement)), true);
await confirmation.evaluate(dialog => dialog.close());
const draftIsSelected = () => page.waitForFunction(() => {
    const textarea = document.querySelector('#target-placeholders textarea');
    return document.activeElement === textarea && textarea.selectionStart === 0 && textarea.selectionEnd === textarea.value.length;
});
await draftIsSelected();
await page.keyboard.type('Keine aktive Verwendung');
assert.equal(await target.inputValue(), 'Keine aktive Verwendung');
await selectDraft();
await draftIsSelected();
const sharedFindings = page.locator('dialog[data-modal="workbench-shared-findings"]');
const sharedConfirmation = page.locator('dialog[data-modal="workbench-shared-assignment-confirmation"]');
await sharedFindings.evaluate(dialog => dialog.showModal());
await sharedConfirmation.evaluate(dialog => dialog.showModal());
await sharedConfirmation.getByRole('button', {name: 'Confirm shared assignment'}).focus();
await change({value: 'Project translation files'});
await selectDraft();
await sharedConfirmation.evaluate(dialog => dialog.close());
await sharedFindings.getByRole('button', {name: 'Review shared assignment'}).focus();
await page.evaluate(() => new Promise(resolve => requestAnimationFrame(() => requestAnimationFrame(resolve))));
await sharedFindings.evaluate(dialog => dialog.close());
await draftIsSelected();
await page.keyboard.type('Projektübersetzungsdateien');
assert.equal(await target.inputValue(), 'Projektübersetzungsdateien');
assert.deepEqual(errors, []);
console.log('PASS: the draft is selected after individual and shared confirmation dialogs close and on direct copy');
}finally{await browser.close()}})().catch(e=>{console.error(e);process.exit(1)});
