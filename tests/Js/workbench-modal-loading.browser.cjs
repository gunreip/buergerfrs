// Isolated Flux modal layout check; no application database connection.
const { chromium } = require(process.env.PLAYWRIGHT_MODULE || 'playwright');
const fs = require('fs');
const assert = require('assert/strict');
const { execFileSync } = require('child_process');
const root = require('path').resolve(__dirname, '../..');
const markup = execFileSync('php', ['-r', `require 'vendor/autoload.php'; $app=require 'bootstrap/app.php'; $app->make(Illuminate\\Contracts\\Console\\Kernel::class)->bootstrap(); echo Illuminate\\Support\\Facades\\Blade::render('<flux:modal name="loading-test" class="w-full max-w-xl"><x-translation-workbench::ui.common.modal-loading :labels="$labels" :immediate="$immediate" /><div id="content" class="h-64"><flux:heading>Editor</flux:heading><flux:button id="save">Save</flux:button></div></flux:modal><flux:modal name="fallback-test"><x-translation-workbench::ui.common.modal-loading target="createWorkflowReason" /></flux:modal>', ['labels' => ['saveDraft' => 'Saving draft', 'confirmAssignment' => 'Checking assignment', 'selectedSubLanguages' => 'Loading variants'], 'immediate' => ['saveDraft', 'confirmAssignment']]);`], { cwd: root, encoding: 'utf8' });
(async () => {
    const browser = await chromium.launch({ headless: true });
    try {
        const page = await browser.newPage();
        const manifest = JSON.parse(fs.readFileSync(root + '/public/build/manifest.json'));
        await page.route('https://loading.test/**', route => {
            const name = new URL(route.request().url()).pathname;
            const files = { '/app.css': 'public/build/' + manifest['resources/css/app.css'].file, '/flux.js': 'vendor/livewire/flux-pro/dist/flux.js', '/livewire.js': 'vendor/livewire/livewire/dist/livewire.js' };
            return route.fulfill(files[name] ? { contentType: name.endsWith('.css') ? 'text/css' : 'text/javascript', body: fs.readFileSync(root + '/' + files[name], 'utf8') } : { contentType: 'text/html; charset=utf-8', body: `<html><head><link rel="stylesheet" href="/app.css"></head><body>${markup}<script src="/flux.js"></script><script src="/livewire.js" data-csrf="test" data-update-uri="/update"></script><script>Livewire.interceptMessage = callback => { window.trackLoading = callback; return () => {}; }; Livewire.interceptAction = callback => { window.trackAction = callback; return () => {}; };</script></body></html>` });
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
        const result = await loader.evaluate(el => {
            const overlay = el.getBoundingClientRect();
            const content = document.querySelector('#content').getBoundingClientRect();
            const top = document.elementFromPoint(content.x + content.width / 2, content.y + content.height / 2);
            return { inside: !!el.closest('dialog:modal'), covers: overlay.width >= content.width && overlay.height >= content.height, onTop: el.contains(top), targets: el.getAttribute('wire:target'),
                overlay: overlay.toJSON(), content: content.toJSON(), dialogStyle: el.closest('dialog').getAttribute('style'), style: el.getAttribute('style') };
        });
        assert.ok(result.inside && result.covers && result.onTop, JSON.stringify(result));
        assert.equal(result.targets, 'saveDraft, confirmAssignment, selectedSubLanguages');
        assert.deepEqual(await page.locator('#content').boundingBox(), before, 'Loading must not shift content');
        const labels = await loader.evaluate(async overlay => {
            const label = overlay.querySelector('[x-text="loadingText"]');
            const dialog = overlay.closest('dialog');
            const send = (payload, el = dialog) => {
                let start;
                let finish;
                window.trackLoading({
                    message: { component: { el } },
                    onSend: callback => { start = callback; },
                    onFinish: callback => { finish = callback; },
                });
                start?.({ payload });
                return () => finish?.();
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
        console.log('PASS: modal loading labels and scroll/resize coverage, including click blocking after a morph');
    } finally { await browser.close(); }
})().catch(error => { console.error(error.message); process.exit(1); });
