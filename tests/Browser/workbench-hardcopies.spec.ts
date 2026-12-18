import { expect, test, type Locator } from '@playwright/test';
import { mkdir, readFile, writeFile } from 'node:fs/promises';
import path from 'node:path';
import { writeHardcopyGallery } from './support/hardcopy-gallery.mjs';

test('Translation Workbench – Hardcopys', async ({ page }) => {
    test.setTimeout(600_000);
    page.setDefaultTimeout(25_000);
    page.setDefaultNavigationTimeout(60_000);
    const unavailable: string[] = [];
    const directory = path.resolve('storage/app/private/playwright-outputs/hardcopies');
    await mkdir(directory, { recursive: true });
    const shots: string[] = [];

    async function capture(name: string) {
        console.log('Capture:', name);
        await page.mouse.move(0, 0);
        await page.evaluate(() => document.fonts.ready.then(() => undefined));
        await expect(page.locator('[data-workbench-page-loading]:visible, [data-workbench-modal-loading]:visible, [data-flux-tab-panel][data-selected] [role="status"]:visible').filter({ has: page.locator('svg') })).toHaveCount(0);
        const file = test.info().outputPath(name + '.png');
        await page.screenshot({ path: file, animations: 'disabled' });
        shots.push(name);
        await test.info().attach(name, { path: file, contentType: 'image/png' });
    }

    async function captureDialog(name: string, dialog: Locator) {
        await test.step(name, async () => {
            await expect(dialog).toBeVisible();
            await capture(name);
            await page.keyboard.press('Escape');
            await expect(dialog).toBeHidden();
        });
    }

    async function openCreateOption(select: Locator) {
        await select.locator('[data-flux-select-button]').click();
        await select.locator('[data-flux-option-create]').click();
    }

    async function chooseReason(select: Locator) {
        await select.locator('[data-flux-select-button]').click();
        await select.locator('ui-option[value]').first().click();
    }

    const dialog = (name: string) => page.locator(`dialog[data-modal="${name}"]`);
    // Opening read-only views through the component also works when overview accordions are collapsed.
    async function openView(method: string, ...args: unknown[]) {
        console.log('Open view:', method);
        await page.locator('[data-flux-tab]').first().evaluate(async (el, payload) => {
            const id = el.closest('[wire\\:id]')?.getAttribute('wire:id');
            if (!id) throw new Error('Workbench component not found');
            const component = (window as any).Livewire.find(id);
            const request = payload.method === '$set' ? component.$set(...payload.args) : component.$call(payload.method, ...payload.args);
            let timer: ReturnType<typeof setTimeout>;
            try {
                await Promise.race([request, new Promise((_, reject) => {
                    timer = setTimeout(() => reject(new Error('View request did not finish: ' + payload.method)), 60_000);
                })]);
            } finally { clearTimeout(timer!); }
        }, { method, args });
    }

    const route = '/admin/translation-workbench';
    await page.goto(route + '?tab=findings');
    const header = page.locator('[data-workbench-testcase-available="true"]');
    await expect(header, 'Workbench-Anmeldung und lokale Testcase-Funktion erforderlich').toBeVisible();
    const sandbox = page.locator('[data-workbench-test-environment]');
    await expect(sandbox, 'Für den Lauf eine eigene Sitzung mit ausgeschaltetem Testcase verwenden').toHaveCount(0);
    // These views read existing working data. Never start or save a production scan here.
    await openView('openScanWorkflow');
    await captureDialog('run-scan', dialog('workbench-run-scan'));
    await openView('$set', 'overviewOpen', true);
    await expect(page.locator('#workbench-scan-results')).toBeAttached();
    const lastScan = await page.locator('button[wire\\:click^="openScan("]').evaluateAll(els => els[0]?.getAttribute('wire:click'));
    const scanId = lastScan?.match(/openScan\('([^']+)'/ )?.[1];
    if (scanId) {
        await openView('openScan', scanId, 'review_files');
        const scan = dialog('workbench-scan-results');
        await expect(scan).toBeVisible();
        await capture('scan-results');
        const captures = scan.locator('button[wire\\:click^="openScanCaptures("]:visible').first();
        if (await captures.count()) {
            await captures.click();
            await capture('captured-source-occurrences');
            const classify = scan.locator('button[wire\\:click^="openScanUsage("]:visible').first();
            if (await classify.count()) {
                await classify.click();
                await captureDialog('classify-source-usage', dialog('workbench-scan-usage'));
            } else unavailable.push('classify-source-usage: no classifiable capture in the latest scan');
        } else unavailable.push('captured-source-occurrences: no files requiring review in the latest scan');
        await openView('openScan', scanId, 'review_files');
        const preserved = scan.locator('button[wire\\:click^="openPreservedFindings("]:visible').first();
        if (await preserved.count()) {
            await preserved.click();
            await capture('preserved-findings');
        } else unavailable.push('preserved-findings: no preserved findings in the latest scan');
        if (!shots.includes('classify-source-usage')) {
            await openView('openScan', scanId, 'usage_decisions');
            const considered = scan.locator('button[wire\\:click^="openConsideredScanUsage("]:visible').first();
            if (await considered.count()) {
                await considered.click();
                await captureDialog('classify-source-usage', dialog('workbench-scan-usage'));
                const missingIndex = unavailable.findIndex(item => item.startsWith('classify-source-usage:'));
                if (missingIndex >= 0) unavailable.splice(missingIndex, 1);
            }
        }
        await page.goto(route + '?tab=findings');
    } else unavailable.push('scan-results: no saved scan available');
    await openView('toggleTestcase');
    await expect(sandbox).toBeVisible();

    try {
        const tabs = await page.locator('[data-flux-tab][name]').evaluateAll(elements => elements.map(el => el.getAttribute('name')!));
        for (const tab of tabs) {
            await test.step(tab, async () => {
                const trigger = page.locator(`[data-flux-tab][name="${tab}"]`);
                await page.goto(route + '?tab=' + tab);
                await expect(sandbox).toBeVisible();
                await expect(trigger).toHaveAttribute('aria-selected', 'true');
                const panel = page.locator(`[data-flux-tab-panel][name="${tab}"]`);
                await expect(panel.locator('table:visible').first()).toBeVisible();

                await trigger.evaluate(el => el.scrollIntoView({ block: 'start' }));
                await capture(tab);
            });
        }

        await page.goto(route + '?tab=source-usage');
        await expect(sandbox).toBeVisible();
        const usage = page.locator('[data-flux-tab-panel][name="source-usage"] tbody tr').first();
        await usage.locator('button[wire\\:click^="openUsageWorkflow("]').click();
        await captureDialog('source-usage-workflow', dialog('source-usage-workflow'));
        await usage.locator('button[wire\\:click^="open("]').last().click();
        const usageDecision = dialog('source-usage-decision');
        await expect(usageDecision.locator('textarea[readonly]')).toBeVisible();
        await capture('source-usage-decision');
        await openCreateOption(usageDecision.locator('ui-select[wire\\:model\\.live="reason"]'));
        await captureDialog('create-source-usage-reason', page.locator('dialog[data-modal^="workbench-create-workflow-reason-"]:visible'));

        await page.goto(route + '?tab=findings');
        await expect(sandbox).toBeVisible();
        const findings = page.locator('[data-flux-tab-panel][name="findings"]');
        await findings.locator('input[wire\\:model\\.live\\.debounce\\.500ms="search"]').fill('fixtures/shared-1.php');
        const row = findings.locator('tr').filter({ hasText: 'fixtures/shared-1.php' });
        await row.locator('button[wire\\:click^="open("]').last().click();
        const editor = page.locator('dialog[data-modal="generation-finding-editor"]');
        await expect(editor).toBeVisible();
        await capture('edit-finding');
        await editor.locator('button[wire\\:click^="openWorkflowStatus("]').last().click();
        await captureDialog('workflow-status', dialog('workbench-workflow-status'));
        await openCreateOption(editor.locator('[data-editor-error-target="assignmentKey"]'));
        await expect(dialog('workbench-create-translation-key')).toBeVisible();
        await expect(dialog('workbench-create-translation-key').locator('input[wire\\:model\\.live\\.debounce\\.200ms="newTranslationKey"]')).not.toHaveValue('');
        const fixtureKey = await dialog('workbench-create-translation-key').locator('input[wire\\:model\\.live\\.debounce\\.200ms="newTranslationKey"]').inputValue();
        await captureDialog('create-translation-key', dialog('workbench-create-translation-key'));
        await openCreateOption(editor.locator('[data-editor-error-target="reason"]'));
        await captureDialog('create-translation-reason', dialog('workbench-create-change-reason'));
        const shared = page.locator('dialog[data-modal="workbench-shared-findings"]');
        await editor.locator('button[wire\\:click^="openShared("]').last().click();
        await expect(shared.locator('tbody tr').first()).toBeVisible();
        await capture('shared-ui-candidates');
        const sharedReason = shared.locator('ui-select[wire\\:model\\.live="sharedReason"]');
        await shared.locator('tbody ui-checkbox:not([disabled])').first().click();
        await openCreateOption(sharedReason);
        await captureDialog('create-assignment-reason', dialog('workbench-create-assignment-reason'));
        await chooseReason(sharedReason);
        await shared.locator('button[wire\\:click="reviewSharedAssignment"]').last().click();
        await captureDialog('confirm-shared-key-assignment', dialog('workbench-shared-assignment-confirmation'));
        await page.keyboard.press('Escape');
        await expect(shared).toBeHidden();
        await expect(editor).toBeVisible();
        await editor.locator('button[wire\\:click="saveDraft"]').last().click();
        await expect(page.locator('[data-flux-toast-dialog][data-variant="danger"]:visible').last()).toBeVisible();
        await capture('edit-finding-validation-toast');

        await expect(sandbox).toBeAttached();
        const target = editor.locator('textarea[wire\\:model="value"]');
        const locale = await target.getAttribute('lang');
        const text = locale === 'de' ? 'Änderungen speichern' : await editor.locator('textarea[wire\\:model="sourceLanguageValue"]').inputValue();
        await target.fill(text);
        await chooseReason(editor.locator('[data-editor-error-target="reason"]'));
        await editor.locator('button[wire\\:click="saveDraft"]').last().click();
        await editor.locator('button[wire\\:click="confirmReview(true)"]').last().click();
        await captureDialog('confirm-revision-approval', dialog('generation-revision-confirmation'));
        await editor.locator('button[wire\\:click="submitForReview"]').last().click();
        await expect(editor).toBeHidden();
        const reviewPanel = page.locator('[data-flux-tab-panel][name="review"]');
        await reviewPanel.locator('thead ui-checkbox').click();
        await reviewPanel.locator('button[wire\\:click="openReviewBatch"]').last().click();
        const review = dialog('workbench-review-batch');
        await expect(review.locator('tbody tr').first()).toBeVisible();
        await capture('review-selected-revisions');
        const reviewReason = review.locator('ui-select[wire\\:model\\.live="reviewBatchReason"]');
        const reasonDialog = page.locator('dialog[data-modal^="workbench-create-workflow-reason-"]:visible');
        await openCreateOption(reviewReason);
        await captureDialog('create-review-reason', reasonDialog);
        await chooseReason(reviewReason);
        await review.locator('button[wire\\:click="decideReviewBatch(true)"]').last().click();
        await expect(review).toBeHidden();

        // The single-finding publication language picker is separate from the bulk preparation dialog.
        await page.goto(route + '?tab=findings');
        await findings.locator('input[wire\\:model\\.live\\.debounce\\.500ms="search"]').fill('fixtures/shared-1.php');
        await row.locator('button[wire\\:click^="open("]').last().click();
        await editor.locator('button[wire\\:click="openPublicationSelection"]').last().click();
        await captureDialog('select-publication-languages', dialog('workbench-publication-languages'));

        await page.goto(route + '?tab=publication');
        await expect(sandbox).toBeVisible();
        const publicationPanel = page.locator('[data-flux-tab-panel][name="publication"]');
        await publicationPanel.locator('thead ui-checkbox').click();
        await publicationPanel.locator('button[wire\\:click="openPublicationTask"]').last().click();
        const prepare = dialog('workbench-publication-task');
        await expect(prepare).toBeVisible();
        await capture('prepare-publication');
        const publicationReason = prepare.locator('ui-select[wire\\:model\\.live="publicationReason"]');
        await openCreateOption(publicationReason);
        await captureDialog('create-publication-reason', reasonDialog);
        await chooseReason(publicationReason);
        await prepare.locator('button[wire\\:click="preparePublicationTask"]').last().click();
        const publication = dialog('generation-publication-confirmation');
        await expect(publication).toBeVisible();
        await capture('publication-preview');
        await expect(sandbox).toBeAttached();
        await publication.locator('button[x-on\\:click="confirmPublication()"]').last().click();
        await expect(publication.locator('button[x-on\\:click="confirmPublication()"]')).toHaveCount(0);
        await capture('publication-result');

        await page.goto(route + '?tab=translation-files');
        await expect(sandbox).toBeVisible();
        await page.locator('button[wire\\:click^="showTranslationFile("]').first().click();
        await captureDialog('translation-file-details', dialog('translation-file-details'));

        await page.goto(route + '?tab=source-replacement');
        await expect(sandbox).toBeVisible();
        const replacement = page.locator('[data-flux-tab-panel][name="source-replacement"]');
        const source = replacement.locator('tbody tr').filter({ hasText: 'fixtures/shared-1.php' });
        const groupCheckbox = source.getByRole('checkbox');
        await groupCheckbox.click();
        await expect(groupCheckbox).toBeChecked();
        await source.locator('button[wire\\:click*="openSourceComparison("]').last().click();
        await captureDialog('source-comparison', dialog('source-comparison'));
        await source.locator('button[wire\\:click*="previewSelectedSource("]').last().click();
        await captureDialog('source-replacement-preview', dialog('generation-source-preview'));
        await replacement.locator('button[wire\\:click="previewSelectedSourceGroup"]').last().click();
        const preview = dialog('generation-source-preview');
        await expect(preview.locator('tbody tr').first()).toBeVisible();
        await capture('source-replacement-group-preview');
        const sourceReason = preview.locator('ui-select[wire\\:model\\.live="sourceReason"]');
        await openCreateOption(sourceReason);
        await captureDialog('create-source-replacement-reason', reasonDialog);
        await chooseReason(sourceReason);
        await preview.locator('button[wire\\:click="prepareSource"]').last().click();
        const sourceRun = dialog('generation-source-run');
        await expect(sourceRun).toBeVisible();
        await capture('confirm-selected-source-replacements');
        await expect(sandbox).toBeAttached();
        await sourceRun.locator('button[x-on\\:click="confirmBatch()"]').last().click();
        await expect(sourceRun.locator('button[wire\\:click="acknowledgeSourceBatch"]').last()).toBeVisible();
        await capture('source-replacement-result');
        await sourceRun.locator('button[wire\\:click^="openSourceRun("]').last().click();
        await captureDialog('confirm-source-replacement', sourceRun);

        await page.goto(route + '?tab=findings');
        await findings.locator('input[wire\\:model\\.live\\.debounce\\.500ms="search"]').fill('fixtures/unassigned-1.php');
        await findings.locator('tr').filter({ hasText: 'fixtures/unassigned-1.php' }).locator('button[wire\\:click^="open("]').last().click();
        await openCreateOption(editor.locator('[data-editor-error-target="assignmentKey"]'));
        const createKey = dialog('workbench-create-translation-key');
        await expect(createKey).toBeVisible();
        await createKey.locator('input[wire\\:model\\.live\\.debounce\\.200ms="newTranslationKey"]').fill(fixtureKey);
        await createKey.locator('button[type="submit"]').last().click();
        await expect(createKey).toBeHidden();
        await chooseReason(editor.locator('ui-select[wire\\:model\\.live="assignmentReason"]'));
        await editor.locator('button[wire\\:click="confirmAssignment"]').last().click();
        await captureDialog('confirm-key-assignment', dialog('generation-assignment-confirmation'));
    } catch (error) {
        await page.screenshot({ path: test.info().outputPath('failure-before-cleanup.png'), animations: 'disabled' });
        throw error;
    } finally {
        await page.goto(route);
        await expect(sandbox).toBeVisible();
        await openView('toggleTestcase');
        await expect(sandbox).toHaveCount(0, { timeout: 60_000 });
    }

    const coverage = { capturedAt: new Date().toISOString(), captured: shots, unavailable };
    await writeFile(path.join(directory, 'coverage.json'), JSON.stringify(coverage, null, 2));
    for (const name of shots) {
        // Create images under the output directory so they inherit its web server access.
        await writeFile(path.join(directory, name + '.png'), await readFile(test.info().outputPath(name + '.png')));
    }
    await writeHardcopyGallery(directory, coverage);
    console.log('Hardcopys:', directory);
});
