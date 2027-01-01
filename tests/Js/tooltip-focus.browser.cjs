const { chromium } = require(process.env.PLAYWRIGHT_MODULE || 'playwright');
const { execFileSync } = require('node:child_process');
const assert = require('node:assert/strict');
const fs = require('node:fs');

const root = require('node:path').resolve(__dirname, '../..');
process.chdir(root);

const markup = execFileSync('php', ['-r', String.raw`
    require 'tests/bootstrap.php';
    $app = require 'bootstrap/app.php';
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    $steps = (new Gunreip\TranslationWorkbench\Generation\WorkflowProgress)->steps(
        ['status' => 'active', 'key_id' => 8], [], true, false
    );
    echo Illuminate\Support\Facades\Blade::render(<<<'BLADE'
        <button id="start">Start</button>
        <x-translation-workbench::ui.common.language-flag locale="de" country="DE" />
        <x-translation-workbench::ui.common.language-flag locale="en" country="GB" />
        <flux:tooltip content="Delayed" :delay="250"><button id="delayed">Edit</button></flux:tooltip>
        <button id="end">End</button>
        <flux:tooltip toggleable content="Details"><button id="toggle">Details</button></flux:tooltip>
        <x-translation-workbench::ui.common.workflow-timeline :steps="$steps" />
        BLADE, compact('steps'));
`], { encoding: 'utf8' });

(async () => {
    const browser = await chromium.launch();
    try {
        const page = await browser.newPage();
        const errors = [];
        page.on('pageerror', error => errors.push(error.message));
        await page.route('**/*', route => route.abort());
        await page.setContent('<main style="padding:140px">' + markup + '</main>');
        await page.addScriptTag({ path: 'vendor/livewire/flux-pro/dist/flux.js' });
        const livewire = fs.readFileSync('vendor/livewire/livewire/dist/livewire.esm.js', 'utf8');
        await page.addScriptTag({ type: 'module', content: livewire + '\nwindow.Alpine.start()' });
        await page.waitForFunction(() => window.Alpine && document.querySelector('ui-tooltip')._x_dataStack);
        // Keep the first Tab inside Flux's deferred focus-listener setup window.
        await page.clock.install({ time: new Date('2026-01-01T00:00:00Z') });
        await page.clock.pauseAt(new Date('2026-01-01T00:00:01Z'));
        const flags = page.locator('ui-tooltip [role="img"]');
        const tab = () => page.keyboard.press('Tab');
        const active = locator => locator.evaluate(el => el === document.activeElement);
        const open = () => page.locator('ui-tooltip :popover-open').count();
        await page.locator('#start').focus();
        await tab();
        assert.ok(await active(flags.first()));
        assert.equal(await open(), 1);
        await tab();
        assert.ok(await active(flags.last()), 'Tab must reach the second flag');
        await page.keyboard.press('Shift+Tab');
        assert.ok(await active(flags.first()), 'Shift+Tab must return to the first flag');
        await page.clock.runFor(500);
        await tab();
        assert.ok(await active(flags.last()));
        await tab();
        assert.ok(await active(page.locator('#delayed')));
        await tab();
        await page.clock.runFor(500);
        assert.ok(await active(page.locator('#end')));
        assert.equal(await open(), 0, 'No stale tooltip after leaving during the delay');
        await page.keyboard.press('Shift+Tab');
        await page.clock.runFor(500);
        assert.equal(await open(), 1);
        await tab();
        assert.ok(await active(page.locator('#end')));
        assert.equal(await open(), 0);
        await page.clock.resume();
        await page.locator('#delayed').hover();
        await page.locator('ui-tooltip :popover-open').waitFor({ timeout: 2000 });
        await page.mouse.move(1, 1);
        await page.locator('#toggle').click();
        await page.locator('ui-dropdown :popover-open').waitFor({ timeout: 2000 });
        // Flux attaches the Escape listener on the next task.
        await page.evaluate(() => new Promise(resolve => setTimeout(resolve, 0)));
        await page.keyboard.press('Escape');
        assert.equal(await page.locator('ui-dropdown :popover-open').count(), 0);
        // Copying from a nested tooltip must leave the command list open.
        await page.evaluate(() => {
            window.copies = [];
            Object.defineProperty(navigator, 'clipboard', {
                value: { writeText: async text => window.copies.push(text) },
            });
        });
        const commands = page.locator('ui-dropdown:has(button[aria-label="Copy command"])');
        await commands.locator(':scope > button').click();
        const buttons = commands.locator('button[aria-label="Copy command"]');
        for (const button of await buttons.all()) {
            await button.hover();
            await button.locator('..').locator('[data-flux-tooltip-content]').waitFor({ state: 'visible', timeout: 3000 });
            await button.click();
            assert.ok(await button.isVisible());
        }
        assert.deepEqual(await page.evaluate(() => window.copies), [
            'php artisan translation-workbench:generation-scan',
            'php artisan translation-workbench:generation-scan --apply',
        ]);
        assert.deepEqual(errors, []);
        console.log('Tooltip focus, timing, hover and toggle checks passed.');
    } finally {
        await browser.close();
    }
})();
