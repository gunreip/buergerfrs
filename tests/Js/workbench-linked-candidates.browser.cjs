// Exercise the real Flux controls on an isolated Livewire snapshot without a database.
const { chromium } = require(process.env.PLAYWRIGHT_MODULE || 'playwright');
const { execFileSync } = require('node:child_process');
const assert = require('node:assert/strict');
const build = process.env.WORKBENCH_BUILD || 'public/build';
const manifest = JSON.parse(require('node:fs').readFileSync(build + '/manifest.json'));
const [markup, details] = JSON.parse(execFileSync('php', ['-r', String.raw`
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$app->setLocale('en');
view()->share('errors', new Illuminate\Support\ViewErrorBag);
$row = ['id'=>11,'literal'=>'Preview','raw_expression'=>"__('Preview')",'key_id'=>8,'full_name'=>'ui.labels.preview',
    'linked'=>1,'source_line'=>273,'source_column'=>49,'path'=>'count.blade.php'];
$markup = view('translation-workbench::livewire.translation-workbench.modals.linked-candidates', [
    'linkedCandidatesOpen'=>true,'linkedCandidateLocale'=>'de',
    'linkedCandidateRows'=>[$row,['id'=>12,'path'=>'lengths.blade.php']+$row,
        ['id'=>13,'linked'=>40,'literal'=>'Save','raw_expression'=>"__('Save')",'key_id'=>9,'full_name'=>'ui.button.save']+$row],
])->render();
$details = view('translation-workbench::livewire.translation-workbench.modals.linked-candidate-details', [
    'details'=>['source'=>'Preview','target'=>'Vorschau','linked'=>[['id'=>4,'path'=>'existing.php']+$row]],
    'additional'=>collect([$row,['id'=>12,'path'=>'lengths.blade.php']+$row]),
    'locale'=>'de','flags'=>['en'=>'GB','de'=>'DE'],
])->render();
echo json_encode([$markup, $details]);
`], { encoding: 'utf8' }));

(async () => {
    const browser = await chromium.launch({ headless: true });
    try {
        const page = await browser.newPage();
        const errors = [];
        const loaded = [];
        const confirmations = [];
        let releaseConfirmation;
        const pendingConfirmation = new Promise(resolve => { releaseConfirmation = resolve; });
        page.on('pageerror', error => errors.push(error.message));
        page.setDefaultTimeout(3000);
        const snapshot = JSON.stringify({ data: { linkedCandidatesOpen: true, linkedCandidateIds: [],
            linkedCandidateRows: [{ id: 11, key_id: 8 }, { id: 12, key_id: 8 }, { id: 13, key_id: 9 }] },
            memo: { id: 'fixture', name: 'fixture', children: [] } });
        await page.route('https://fixture.test/**', async route => {
            const path = new URL(route.request().url()).pathname;
            if (path === '/app.css') return route.fulfill({ path: build + '/' + manifest['resources/css/app.css'].file });
            if (path === '/flux.js') return route.fulfill({ path: 'vendor/livewire/flux-pro/dist/flux.js' });
            if (path === '/livewire.js') return route.fulfill({ path: 'vendor/livewire/livewire/dist/livewire.js' });
            if (path === '/') return route.fulfill({ contentType: 'text/html', body:
                `<link rel="stylesheet" href="/app.css"><main wire:id="fixture" wire:snapshot='${snapshot}' wire:effects="{}">${markup}</main>
                <script src="/flux.js"></script><script src="/livewire.js" data-csrf="test" data-update-uri="/update"></script>` });
            if (path === '/update') {
                // Opening the live modal can send an empty model commit.
                const { components } = route.request().postDataJSON();
                if (components.some(c => c.calls.some(call => call.method === 'confirmLinkedCandidates'))) {
                    await pendingConfirmation;
                }
                return route.fulfill({ json: { components: components.map(c => {
                    const returns = c.calls.map(call => {
                        if (call.method === 'loadLinkedCandidateDetails') {
                            loaded.push(call.params[0]);
                            return details;
                        }
                        if (call.method === 'confirmLinkedCandidates') {
                            confirmations.push(c.updates.linkedCandidateIds);
                            return null;
                        }
                        if (call.method !== '$commit') errors.push(call);
                        return null;
                    });
                    const state = JSON.parse(c.snapshot);
                    Object.assign(state.data, c.updates);
                    return { snapshot: JSON.stringify(state), effects: { returns } };
                }) } });
            }
            return route.abort();
        });
        await page.goto('https://fixture.test/');
        const ids = () => page.evaluate(() => Livewire.find('fixture').linkedCandidateIds.map(String).sort());
        const grid = page.locator('[data-candidate-accordion]');
        const items = grid.locator('ui-disclosure');
        const headings = items.locator('button[data-flux-accordion-heading]');
        const header = grid.locator('.tw-candidate-grid').first();
        const positions = elements => elements.map(el => el.getBoundingClientRect().left);
        await header.waitFor();
        await page.evaluate(() => Promise.all(document.getAnimations().filter(a => a.effect.getTiming().iterations !== Infinity).map(animation => animation.finished)));
        const columns = await header.locator(':scope > span').evaluateAll(positions);
        assert.equal(columns.length, 3);
        // The individual callouts inset their grids relative to the sticky header.
        const rowColumns = heading => heading.locator(':scope > span > *').evaluateAll(positions);
        const firstColumns = await rowColumns(headings.first());
        assert.equal(firstColumns.length, columns.length);
        assert.equal(firstColumns[1] - firstColumns[0], columns[1] - columns[0]);
        for (const heading of await headings.all()) {
            assert.deepEqual(await rowColumns(heading), firstColumns);
        }
        const first = items.first();
        const check = first.locator('.tw-candidate-selection ui-checkbox');
        const confirm = page.locator('button[wire\\:click="confirmLinkedCandidates"]');
        assert.equal(await confirm.count(), 1);
        const assertSummary = async (keys, findings, overall) => {
            assert.equal(await confirm.isDisabled(), findings === 0);
            assert.equal(await page.locator('[x-text="selectedKeys.size"]').innerText(), String(keys));
            assert.equal(await page.locator('[x-text="$wire.linkedCandidateIds.length"]').innerText(), String(findings));
            assert.equal(await page.locator('[x-text="findingsOverall"]').innerText(), String(overall));
            assert.equal(await header.locator('span[x-text]').innerText(), '(' + findings + ')');
        };
        assert.equal(await page.locator('dt ui-tooltip').count(), 6);
        assert.equal(await header.locator('ui-tooltip').count(), 4);
        await page.locator('dt ui-tooltip [tabindex="0"]').last().hover();
        await page.getByText('Findings already linked to the selected keys plus the newly selected findings.').waitFor();
        await assertSummary(0, 0, 0);
        await check.click();
        assert.equal(await headings.first().getAttribute('aria-expanded'), 'false');
        assert.deepEqual(await ids(), ['11', '12']);
        await assertSummary(1, 2, 3);
        assert.deepEqual(loaded, []);
        await headings.first().click();
        await headings.last().click();
        await first.getByTitle('lengths.blade.php').waitFor();
        await first.getByText('Vorschau').waitFor();
        for (const [index, label] of ['Linked findings · 1', 'Additional findings · 2'].entries()) {
            const headers = first.locator('table').nth(index).locator('thead th');
            assert.equal(await headers.locator('[data-slot="heading"]').count(), 4);
            for (const dark of [true, false]) {
                await page.evaluate(enabled => document.documentElement.classList.toggle('dark', enabled), dark);
                assert.ok(await headers.evaluateAll(cells => cells.every(cell =>
                    getComputedStyle(cell).backgroundColor === 'rgba(0, 0, 0, 0)')));
            }
            const column = headers.nth(1);
            assert.equal(await headers.locator('ui-tooltip').count(), 4 + index);
            await column.locator('span[tabindex="0"]').filter({ hasText: 'Captured source expression' }).waitFor();
            await column.getByText(label).waitFor();
        }
        for (const locale of ['en', 'de']) {
            assert.ok(!(await first.innerText()).includes('(' + locale + ')'));
            const flag = first.getByRole('img', { name: locale, exact: true });
            await flag.hover();
            await first.getByText(locale, { exact: true }).waitFor();
        }
        assert.equal(await first.locator('table').first().locator('ui-checkbox').count(), 0);
        await first.locator('tbody ui-checkbox').first().click();
        assert.deepEqual(await ids(), ['12']);
        await assertSummary(1, 1, 2);
        assert.ok(await check.evaluate(el => el.indeterminate));
        await header.locator('ui-checkbox').click();
        assert.deepEqual(await ids(), ['11', '12', '13']);
        await assertSummary(2, 3, 44);
        await header.locator('ui-checkbox').click();
        assert.deepEqual(await ids(), []);
        await assertSummary(0, 0, 0);
        await items.last().locator('.tw-candidate-selection ui-checkbox').click();
        await assertSummary(1, 1, 41);
        await headings.first().click();
        await headings.first().click();
        assert.deepEqual(loaded, [8, 9]);
        await confirm.click();
        await confirm.and(page.locator('[inert]')).waitFor();
        await page.keyboard.press('Enter');
        await header.locator('ui-checkbox').click();
        await header.locator('ui-checkbox').click();
        await assertSummary(0, 0, 0);
        releaseConfirmation();
        await confirm.and(page.locator('[inert]')).waitFor({ state: 'detached' });
        await assertSummary(0, 0, 0);
        assert.deepEqual(confirmations, [['13']]);
        assert.deepEqual(errors, []);
    } finally {
        await browser.close();
    }
})();
