// Isolated Flux modal layout check; no application database connection.
const { chromium } = require(process.env.PLAYWRIGHT_MODULE || 'playwright');
const fs = require('fs');
const assert = require('assert/strict');
const { execFileSync } = require('child_process');
const root = require('path').resolve(__dirname, '../..');
const markup = execFileSync('php', ['-r', `
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\\Contracts\\Console\\Kernel::class)->bootstrap();
$app->setLocale('en');
view()->share('errors', new Illuminate\\Support\\ViewErrorBag);
echo Illuminate\\Support\\Facades\\Blade::render(<<<'BLADE'
<flux:modal name="loading-test" class="w-full max-w-xl">
    <x-translation-workbench::ui.common.modal-loading :labels="$labels" :immediate="$immediate" />
    <div id="content" class="h-64">
        <flux:heading>Editor</flux:heading>
        <input id="reason" wire:model.live="reason">
        <flux:button id="save" wire:click="saveDraft">Save</flux:button>
        <flux:button id="review" wire:click="confirmAssignment">Review</flux:button>
        <flux:select x-data="{ reasonSearch: '' }" variant="listbox" searchable placeholder="Choose a reason">
            <x-slot name="search"><flux:select.search x-model="reasonSearch" /></x-slot>
            <flux:select.option.create wire:click="openWorkflowReason('sourcePositionReason', reasonSearch)" wire:target="openWorkflowReason">
                Create a reason
            </flux:select.option.create>
        </flux:select>
    </div>
    <flux:toast.group position="top end" expanded><flux:toast /></flux:toast.group>
</flux:modal>
<flux:modal name="fallback-test" wire:model="workflowReasonOpen">
    <x-translation-workbench::ui.common.modal-loading target="createWorkflowReason" />
</flux:modal>
@include('translation-workbench::livewire.translation-workbench.modals.short-track', ['shortTrackOpen' => false])
<flux:modal name="key-entry-test">
    @include('translation-workbench::livewire.translation-workbench.shared.key-segment-selector', [
        'assignmentKey' => '',
        'directAssignmentKeyPattern' => '^ui[.][a-z0-9_-]+[.][a-zA-Z0-9_-]+$',
    ])
</flux:modal>
BLADE, [
    'labels' => ['saveDraft' => 'Saving draft', 'confirmAssignment' => 'Checking assignment',
        'selectedSubLanguages' => 'Loading variants', 'openWorkflowReason' => 'Loading workflow reasons'],
    'immediate' => ['saveDraft', 'confirmAssignment', 'openWorkflowReason'],
]);
`], { cwd: root, encoding: 'utf8' });
async function expectRequest(requests) {
    for (let attempt = 0; attempt < 100 && !requests.length; attempt++) {
        await new Promise(resolve => setTimeout(resolve, 20));
    }
    assert.ok(requests.length, 'Expected a Livewire request');
}
(async () => {
    const browser = await chromium.launch({ headless: true });
    try {
        const page = await browser.newPage();
        page.setDefaultTimeout(6000);
        const manifest = JSON.parse(fs.readFileSync(root + '/public/build/manifest.json'));
        const requests = [];
        const snapshot = JSON.stringify({ data: { reason: '', workflowReasonOpen: false, shortTrackOpen: false, assignmentKey: '' }, memo: { id: 'loading-fixture', name: 'loading-fixture', children: [] } });
        const component = `<main x-data="{}" wire:id="loading-fixture" wire:snapshot='${snapshot}' wire:effects="{}">${markup}</main>`;
        await page.route('https://loading.test/**', async route => {
            const name = new URL(route.request().url()).pathname;
            if (name === '/update') {
                const payload = route.request().postDataJSON();
                await new Promise(resolve => requests.push({ payload, resolve }));
                return route.fulfill({ json: { components: payload.components.map(entry => {
                    const updated = JSON.parse(entry.snapshot);
                    Object.assign(updated.data, entry.updates);
                    if (entry.calls.some(call => call.method === 'openWorkflowReason')) {
                        updated.data.workflowReasonOpen = true;
                    }
                    const returns = entry.calls.map(call => call.method === 'searchAssignmentKeyOptions' && call.params[0] === 'ui.button.Save'
                        ? '<ui-option value="ui.button.Save">Save</ui-option>'
                        : null);
                    return { snapshot: JSON.stringify(updated), effects: { html: component, returns } };
                }), assets: [] } });
            }
            const files = { '/app.css': 'public/build/' + manifest['resources/css/app.css'].file, '/flux.js': 'vendor/livewire/flux-pro/dist/flux.js', '/livewire.js': 'vendor/livewire/livewire/dist/livewire.js' };
            return route.fulfill(files[name] ? { contentType: name.endsWith('.css') ? 'text/css' : 'text/javascript', body: fs.readFileSync(root + '/' + files[name], 'utf8') } : { contentType: 'text/html; charset=utf-8', body: `<html><head><link rel="stylesheet" href="/app.css"></head><body>${name === '/real-actions' ? component : markup}<script src="/flux.js"></script><script src="/livewire.js" data-csrf="test" data-update-uri="/update"></script>${name === '/real-actions' ? '' : '<script>Livewire.interceptMessage = callback => { (window.loadingInterceptors ??= []).push(callback); return () => {}; }; Livewire.interceptAction = callback => { window.trackAction = callback; return () => {}; };</script>'}</body></html>` });
        });
        await page.goto('https://loading.test/');
        const dialog = page.locator('dialog[data-modal="loading-test"]');
        const loader = dialog.locator('[data-workbench-modal-loading]');
        await dialog.evaluate(async el => {
            el.showModal();
            await Promise.allSettled(el.getAnimations().map(animation => animation.finished));
        });
        await page.waitForFunction(() => {
            const dialog = document.querySelector('dialog[data-modal="loading-test"]');
            return dialog.clientHeight > 0 && dialog.clientHeight === parseFloat(
                dialog.style.getPropertyValue('--workbench-modal-loading-height'));
        });
        const before = await page.locator('#content').boundingBox();
        // Apply precisely the classes toggled by wire:loading; avoid any server write.
        await loader.evaluate(el => { el.classList.remove('hidden'); el.classList.add('block'); });
        await page.waitForFunction(() => document.querySelector('#content').inert);
        assert.equal(await dialog.locator('ui-toast-group').evaluate(host => host.inert), false,
            'Loading must leave the toast controls available');
        const result = await loader.evaluate(el => {
            const overlay = el.getBoundingClientRect();
            const content = document.querySelector('#content').getBoundingClientRect();
            const top = document.elementFromPoint(content.x + content.width / 2, content.y + content.height / 2);
            return { inside: !!el.closest('dialog:modal'), covers: overlay.width >= content.width && overlay.height >= content.height, onTop: el.contains(top), targets: el.getAttribute('wire:target'),
                overlay: overlay.toJSON(), content: content.toJSON(), dialogStyle: el.closest('dialog').getAttribute('style'), style: el.getAttribute('style') };
        });
        assert.ok(result.inside && result.covers && result.onTop, JSON.stringify(result));
        assert.equal(result.targets, 'saveDraft, confirmAssignment, selectedSubLanguages, openWorkflowReason');
        assert.deepEqual(await page.locator('#content').boundingBox(), before, 'Loading must not shift content');
        const labels = await loader.evaluate(async overlay => {
            const label = overlay.querySelector('[x-text="loadingText"]');
            const dialog = overlay.closest('dialog');
            const send = (payload, el = dialog) => {
                const starts = [];
                const finishes = [];
                window.loadingInterceptors.forEach(intercept => intercept({
                    message: { component: { el } },
                    onSend: callback => starts.push(callback),
                    onFinish: callback => finishes.push(callback),
                }));
                starts.forEach(start => start({ payload }));
                return () => finishes.forEach(finish => finish());
            };
            const text = async () => {
                await Alpine.nextTick();
                return label.textContent.trim();
            };
            const seen = [await text()];
            const draft = send({ calls: [{ method: 'saveDraft' }], updates: {} });
            seen.push(await text());
            const variants = send({ calls: [], updates: { 'selectedSubLanguages.0': 'de-AT' } });
            seen.push(await text());
            send({ calls: [{ method: 'saveDraft' }], updates: {} }, document.createElement('div'))();
            seen.push(await text());
            variants();
            seen.push(await text());
            draft();
            seen.push(await text());
            return seen;
        });
        assert.deepEqual(labels, ['Loading…', 'Saving draft', 'Loading variants', 'Loading variants', 'Saving draft', 'Loading…']);
        const immediate = await loader.evaluate(async overlay => {
            overlay.classList.replace('block', 'hidden');
            const dialog = overlay.closest('dialog');
            const trigger = document.querySelector('#save');
            const label = overlay.querySelector('[x-text="loadingText"]');
            const fire = (name, el = trigger, isCancelled = () => false) => {
                let finish;
                window.trackAction({action: {name, origin: {el}, component: {el: dialog}, isCancelled},
                    onFinish: callback => { finish = callback; }});
                return finish;
            };
            const visibleText = async () => {
                await Alpine.nextTick();
                return getComputedStyle(overlay).display === 'none' ? null : label.textContent.trim();
            };
            const seen = [];
            for (const name of ['saveDraft', 'confirmAssignment']) {
                const finish = fire(name);
                seen.push(await visibleText()); // No message has been sent.
                finish();
                seen.push(await visibleText());
            }
            fire('selectedSubLanguages');
            fire('saveDraft', document.body);
            fire('saveDraft', trigger, () => true);
            seen.push(await visibleText());
            return seen;
        });
        assert.deepEqual(immediate, ['Saving draft', null, 'Checking assignment', null, null]);

        await dialog.evaluate(el => {
            const content = el.querySelector('#content');
            content.style.height = '1600px';
            content.style.position = 'relative';
            const bottom = document.createElement('button');
            bottom.id = 'bottom-action';
            bottom.textContent = 'Bottom action';
            Object.assign(bottom.style, { position: 'absolute', bottom: '0', left: '0' });
            bottom.addEventListener('click', () => bottom.dataset.clicked = 'true');
            content.append(bottom);
        });
        const bottomAction = dialog.locator('#bottom-action');
        await bottomAction.evaluate(el => { el.scrollIntoView({ block: 'end' }); el.focus(); });
        await page.waitForFunction(() => {
            const dialog = document.querySelector('dialog[data-modal="loading-test"]');
            return dialog.scrollTop > 0 && dialog.scrollTop === parseFloat(
                dialog.style.getPropertyValue('--workbench-modal-loading-top'));
        });

        // A Livewire morph can reapply the server's attributes while the dialog stays scrolled.
        const serverStyle = await page.evaluate(html => new DOMParser().parseFromString(html, 'text/html')
            .querySelector('[data-workbench-modal-loading]').getAttribute('style'), markup);
        await loader.evaluate((el, style) => {
            el.setAttribute('style', style);
            el.classList.replace('hidden', 'block');
        }, serverStyle);
        const expectCovered = async () => {
            const bounds = await bottomAction.boundingBox();
            const point = { x: bounds.x + bounds.width / 2, y: bounds.y + bounds.height / 2 };
            assert.equal(await loader.evaluate((el, point) => el.contains(document.elementFromPoint(point.x, point.y)), point), true);
            await page.mouse.click(point.x, point.y);
            assert.equal(await bottomAction.getAttribute('data-clicked'), null);
        };
        await expectCovered();
        assert.equal(await bottomAction.evaluate(el => el.closest('#content').inert), true);
        await bottomAction.evaluate(el => { el.closest('#content').removeAttribute('inert'); el.focus(); });
        await page.waitForFunction(() => document.querySelector('#content').inert);
        assert.notEqual(await page.evaluate(() => document.activeElement.id), 'bottom-action');
        await page.setViewportSize({ width: 1000, height: 560 });
        await bottomAction.evaluate(el => el.scrollIntoView({ block: 'end' }));
        await page.waitForFunction(() => {
            const dialog = document.querySelector('dialog[data-modal="loading-test"]');
            return dialog.clientHeight === parseFloat(dialog.style.getPropertyValue('--workbench-modal-loading-height'))
                && dialog.scrollTop === parseFloat(dialog.style.getPropertyValue('--workbench-modal-loading-top'));
        });
        await expectCovered();
        await loader.evaluate(el => el.classList.replace('block', 'hidden'));
        assert.equal(await bottomAction.evaluate(el => el.closest('#content').inert), false);
        await bottomAction.click();
        assert.equal(await bottomAction.getAttribute('data-clicked'), 'true');

        await dialog.evaluate(el => el.close());
        const fallbackModal = page.locator('dialog[data-modal="fallback-test"]');
        await fallbackModal.evaluate(el => el.showModal());
        const fallbackLoader = fallbackModal.locator('[data-workbench-modal-loading]');
        await fallbackLoader.evaluate(el => { el.classList.replace('hidden', 'block'); });
        const fallbackCard = fallbackLoader.locator('[data-lazy-indicator-card]');
        await fallbackCard.waitFor({ state: 'visible' });
        assert.equal(await fallbackCard.textContent().then(text => text.trim()), 'Loading…');
        const background = el => getComputedStyle(el).backgroundColor;
        const fallbackBackground = await fallbackCard.evaluate(background);
        assert.notEqual(fallbackBackground, 'rgba(0, 0, 0, 0)');
        assert.equal(fallbackBackground, await loader.locator('[data-lazy-indicator-card]').evaluate(background));
        await page.goto('https://loading.test/real-actions');
        await dialog.evaluate(el => el.showModal());
        const reason = dialog.locator('#reason');
        for (const [id, action, label] of [
            ['save', 'saveDraft', 'Saving draft'],
            ['review', 'confirmAssignment', 'Checking assignment'],
        ]) {
            await reason.fill(action);
            await expectRequest(requests);
            const update = requests.shift();
            assert.deepEqual(update.payload.components[0].updates, { reason: action });
            const button = dialog.locator('#' + id);
            await button.evaluate(el => {
                el.addEventListener('click', () => {
                    el.dataset.loadingAtClick = String(el.closest('dialog')
                        .hasAttribute('data-workbench-immediate-loading'));
                }, { capture: true, once: true });
            });
            await button.click();

            assert.equal(await button.getAttribute('data-loading-at-click'), 'true');
            await loader.waitFor({ state: 'visible', timeout: 1000 });
            assert.equal(await loader.locator('[x-text="loadingText"]').textContent(), label);
            assert.equal(requests.length, 0, 'The action must still be queued behind the live field update');
            update.resolve();

            await expectRequest(requests);
            const click = requests.shift();
            assert.equal(click.payload.components[0].calls[0].method, action);
            assert.equal(await loader.isVisible(), true, 'The loader must survive the preceding response morph');
            assert.equal(await loader.locator('[x-text="loadingText"]').textContent(), label);
            click.resolve();
            await loader.waitFor({ state: 'hidden' });
            assert.equal(await dialog.locator('#content').evaluate(el => el.inert), false);
        }
        await dialog.locator('[data-flux-select-button]').click();
        await dialog.locator('[data-flux-select-search] input, input[data-flux-select-search]').fill('Position verified');
        const create = dialog.getByText('Create a reason', { exact: true });
        await create.evaluate(el => {
            const option = el.closest('[data-flux-option-create]');
            option.addEventListener('click', () => {
                option.dataset.loadingAtClick = String(option.closest('dialog').hasAttribute('data-workbench-immediate-loading'));
            }, { capture: true, once: true });
        });
        await create.click();
        assert.equal(await create.evaluate(el => el.closest('[data-flux-option-create]').dataset.loadingAtClick), 'true');
        await expectRequest(requests);
        const opening = requests.shift();
        assert.deepEqual(opening.payload.components[0].calls[0].params, ['sourcePositionReason', 'Position verified']);
        await loader.waitFor({ state: 'visible' });
        assert.equal(await loader.locator('[x-text="loadingText"]').textContent(), 'Loading workflow reasons');
        assert.equal(await fallbackModal.isVisible(), false);
        opening.resolve();
        await fallbackModal.waitFor({ state: 'visible' });
        await loader.waitFor({ state: 'hidden' });

        await fallbackModal.evaluate(el => el.close());
        await dialog.evaluate(el => el.close());
        const shortTrack = page.locator('dialog[data-modal="workbench-short-track"]');
        const shortTrackLoader = shortTrack.locator('[data-workbench-modal-loading]');
        await shortTrack.evaluate(el => el.showModal());
        for (const [key, loadsTranslation] of [
            ['ui.', false],
            ['ui.button', false],
            ['ui.button.', false],
            ['not-configured.button.save', false],
            ['ui.Button.save', false],
            ['ui.button.' + 'x'.repeat(246), false],
            ['ui.button.Save', true],
            ['ui.button.actions.save', true],
        ]) {
            await page.evaluate(value => {
                Livewire.find('loading-fixture').$set('assignmentKey', value);
            }, key);
            await expectRequest(requests);
            const update = requests.shift();
            assert.equal(update.payload.components[0].updates.assignmentKey, key);
            await page.waitForFunction(() => document.querySelector('dialog[data-modal="workbench-short-track"] [data-workbench-modal-loading]').classList.contains('block'));
            assert.equal(await shortTrackLoader.isVisible(), loadsTranslation, key);
            if (loadsTranslation) {
                assert.equal(await shortTrackLoader.locator('[x-text="loadingText"]').textContent(), 'Loading translation …');
            }
            update.resolve();
            await page.waitForFunction(() => !document.querySelector('dialog[data-modal="workbench-short-track"] [data-workbench-modal-loading]').classList.contains('block'));
        }

        await shortTrack.evaluate(el => el.close());
        await expectRequest(requests);
        const close = requests.shift();
        assert.equal(close.payload.components[0].updates.shortTrackOpen, false);
        close.resolve();
        const keyEntry = page.locator('dialog[data-modal="key-entry-test"]');
        await keyEntry.evaluate(el => el.showModal());
        await keyEntry.locator('[data-flux-select-button]').first().click();
        const input = keyEntry.locator('[data-translation-key-input]');
        await input.fill('ui.button.');
        assert.equal(await keyEntry.locator('ui-option-create').isVisible(), true);
        assert.equal(await keyEntry.locator('[data-entered-key-label]').count(), 0);
        await input.fill('ui.button.BrandNew');
        await expectRequest(requests);
        const options = requests.shift();
        assert.equal(options.payload.components[0].calls[0].method, 'searchAssignmentKeyOptions');
        options.resolve();
        const enteredKey = keyEntry.getByRole('option', { name: 'Use entered key: ui.button.BrandNew' });
        await enteredKey.click();
        await expectRequest(requests);
        const selection = requests.shift();
        assert.equal(selection.payload.components[0].updates.assignmentKey, 'ui.button.BrandNew');
        assert.ok(selection.payload.components[0].calls.every(call => call.method === '$commit'));
        selection.resolve();

        await keyEntry.locator('[data-flux-select-button]').first().click();
        await input.fill('ui.button.Save');
        await expectRequest(requests);
        const existing = requests.shift();
        assert.equal(existing.payload.components[0].calls[0].method, 'searchAssignmentKeyOptions');
        existing.resolve();
        await keyEntry.getByRole('option', { name: 'Save', exact: true }).waitFor();
        assert.equal(await keyEntry.locator('ui-option[value="ui.button.Save"]').count(), 1);
        await input.fill('ui.');
        await keyEntry.locator('ui-option-create').click();
        await expectRequest(requests);
        const createKey = requests.shift();
        assert.equal(createKey.payload.components[0].calls[0].method, 'openTranslationKey');
        assert.deepEqual(createKey.payload.components[0].calls[0].params, ['ui.']);
        createKey.resolve();

        console.log('PASS: modal loading covers scrolled dialogs and real clicks show feedback before queued Livewire actions are sent');
        console.log('PASS: Short Track shows translation loading only for valid key updates');
        console.log('PASS: Short Track offers direct key entry and opens the key dialog with the entered prefix');
    } finally { await browser.close(); }
})().catch(error => { console.error(error.message); process.exit(1); });
