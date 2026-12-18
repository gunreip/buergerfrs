import { readFile, writeFile } from 'node:fs/promises';
import path from 'node:path';
import { pathToFileURL } from 'node:url';

// Primary workflow placement; related views are linked instead of duplicating images.
const groups = [
    ['overview', 'Overview / Scan', ['run-scan', 'scan-results', 'captured-source-occurrences', 'preserved-findings', 'classify-source-usage'], ['edit-finding', 'workflow-status']],
    ['findings', 'Findings', ['findings', 'edit-finding', 'create-translation-key', 'confirm-key-assignment', 'shared-ui-candidates', 'create-assignment-reason', 'confirm-shared-key-assignment', 'create-translation-reason', 'edit-finding-validation-toast'], ['workflow-status', 'confirm-revision-approval', 'select-publication-languages']],
    ['in-progress', 'In progress', ['in-progress'], ['edit-finding', 'workflow-status', 'review-selected-revisions', 'prepare-publication']],
    ['translations', 'Translations', ['translations'], ['edit-finding', 'create-translation-reason', 'workflow-status']],
    ['review', 'Review', ['review', 'review-selected-revisions', 'confirm-revision-approval', 'create-review-reason'], ['edit-finding', 'workflow-status']],
    ['publication', 'Publication', ['publication', 'select-publication-languages', 'prepare-publication', 'create-publication-reason', 'publication-preview', 'publication-result'], ['workflow-status']],
    ['published', 'Published', ['published'], ['publication-result', 'workflow-status']],
    ['source-replacement', 'Source replacement', ['source-replacement', 'source-comparison', 'source-replacement-preview', 'source-replacement-group-preview', 'create-source-replacement-reason', 'confirm-selected-source-replacements', 'confirm-source-replacement', 'source-replacement-result'], ['workflow-status', 'run-scan']],
    ['source-issues', 'Source issues', ['source-issues'], ['source-comparison', 'workflow-status', 'run-scan']],
    ['completed', 'Completed', ['completed'], ['workflow-status']],
    ['source-usage', 'Source usage decisions', ['source-usage', 'source-usage-workflow', 'source-usage-decision', 'create-source-usage-reason'], ['classify-source-usage']],
    ['translation-files', 'Translation files', ['translation-files', 'translation-file-details'], []],
    ['shared', 'Gemeinsam verwendete Ansichten', ['workflow-status'], []],
];

const escape = value => String(value).replace(/[&<>"']/g, char => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[char]);
const label = name => name.split('-').map(word => word === 'ui' ? 'UI' : word.charAt(0).toUpperCase() + word.slice(1)).join(' ');

export function renderHardcopyGallery({ capturedAt, captured, unavailable = [] }) {
    const available = new Set(captured);
    const placed = new Set(groups.flatMap(group => group[2]));
    const extra = captured.filter(name => !placed.has(name));
    const sections = [...groups, ['other', 'Weitere Ansichten', extra, []]]
        .map(([id, title, names, related]) => ({ id, title, names: names.filter(name => available.has(name)), related: related.filter(name => available.has(name)) }))
        .filter(group => group.names.length);
    const version = encodeURIComponent(capturedAt);
    const navigation = sections.map(group => `<a href="#group-${group.id}">${escape(group.title)} <small>(${group.names.length})</small></a>`).join('');
    const content = sections.map(group => {
        const related = group.related.length ? `<p class="related">Gemeinsam verwendete Ansichten: ${group.related.map(name => `<a href="#shot-${escape(name)}">${escape(label(name))}</a>`).join(' · ')}</p>` : '';
        const tiles = group.names.map(name => {
            const src = `${encodeURIComponent(name)}.png?v=${version}`;
            return `<figure id="shot-${escape(name)}"><a href="${src}"><img loading="lazy" src="${src}" alt="${escape(label(name))}"></a><figcaption>${escape(label(name))}<small>${escape(name)}.png</small></figcaption></figure>`;
        }).join('\n');
        return `<section id="group-${group.id}"><h2>${escape(group.title)}</h2>${related}<div class="shots">${tiles}</div></section>`;
    }).join('\n');
    const notes = unavailable.length ? `<details><summary>Aktuell ohne passendes Beispiel (${unavailable.length})</summary><ul>${unavailable.map(item => `<li>${escape(item)}</li>`).join('')}</ul></details>` : '';
    const timestamp = new Date(capturedAt).toLocaleString('de-DE', { timeZone: 'Europe/Berlin' });
    return `<!doctype html><html lang="de"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Translation Workbench – Hardcopys</title>
<style>
html{scroll-behavior:smooth}body{margin:0 auto;padding:1.5rem;max-width:1600px;background:#18181b;color:#fafafa;font:16px system-ui}a{color:#7dd3fc}nav{display:flex;flex-wrap:wrap;gap:.65rem;margin:1.5rem 0}nav a{padding:.45rem .7rem;background:#27272a;border-radius:.5rem;text-decoration:none}section{margin:2.5rem 0;scroll-margin-top:1rem}h2{border-bottom:1px solid #52525b;padding-bottom:.6rem}.shots{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,360px),1fr));gap:1rem}figure{margin:0;border:1px solid #3f3f46;border-radius:.6rem;overflow:hidden;background:#27272a;scroll-margin-top:1rem}figure:target{outline:3px solid #38bdf8}img{display:block;width:100%}figcaption{padding:.8rem}figcaption small{display:block;margin-top:.3rem;color:#a1a1aa}.related{line-height:1.8}details{padding:1rem;background:#27272a;border-radius:.5rem}summary{cursor:pointer}@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}}
</style></head><body><h1>Translation Workbench</h1><p>${captured.length} Aufnahmen · ${escape(timestamp)}</p><p>Nach Tabs und Workflow-Bereichen geordnet. Querverweise führen zu gemeinsam verwendeten Modals.</p><nav aria-label="Galeriebereiche">${navigation}</nav>${notes}<main>${content}</main></body></html>`;
}

export async function writeHardcopyGallery(directory, coverage) {
    await writeFile(path.join(directory, 'index.html'), renderHardcopyGallery(coverage));
}

// Rebuild the gallery from existing screenshots without running browser workflows again.
if (process.argv[1] && import.meta.url === pathToFileURL(path.resolve(process.argv[1])).href) {
    const directory = path.resolve(process.argv[2] ?? 'storage/app/private/playwright-outputs/hardcopies');
    await writeHardcopyGallery(directory, JSON.parse(await readFile(path.join(directory, 'coverage.json'), 'utf8')));
    console.log('Galerie aktualisiert:', path.join(directory, 'index.html'));
}
