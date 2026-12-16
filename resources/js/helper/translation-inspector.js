// Event delegation also covers elements replaced by Livewire and Flux dialogs.
let hovered = null;
let highlighted = null;

function clearHighlight() {
    highlighted?.removeAttribute('data-inspector-highlight');
    highlighted = null;
}

function translationAt(target) {
    if (!(target instanceof Element) || !document.querySelector('[data-translation-inspector-active]')) return null;
    const direct = target.closest('[data-inspector-key]');
    if (direct) return direct;

    // Include the icon and padding only when the control has a single label.
    const control = target.closest('button, a, label, [role="button"]');
    const labels = control?.querySelectorAll('[data-inspector-key]');
    return labels?.length === 1 ? labels[0] : null;
}

function highlight(target) {
    const next = translationAt(target);
    if (highlighted === next) return;
    clearHighlight();
    highlighted = next;
    highlighted?.setAttribute('data-inspector-highlight', '');
}

document.addEventListener('pointerover', event => {
    hovered = event.target;
    if (event.altKey) highlight(hovered);
    else clearHighlight();
}, true);

document.addEventListener('keydown', event => {
    if (event.key === 'Alt' && !event.repeat) highlight(hovered);
}, true);

document.addEventListener('keyup', event => {
    if (event.key === 'Alt') clearHighlight();
}, true);

for (const name of ['blur', 'livewire:navigating', 'translation-inspector-changed']) {
    window.addEventListener(name, () => {
        hovered = null;
        clearHighlight();
    });
}

let lookupSequence = 0;

async function lookupFinding(dialog, label) {
    const sequence = ++lookupSequence;
    const finding = dialog.querySelector('[data-inspector-finding]');
    const links = finding.querySelectorAll('a');
    const status = dialog.querySelector('[data-inspector-status]');
    const details = dialog.querySelector('[data-inspector-details]');
    details.hidden = true;
    finding.hidden = true;
    for (const link of links) link.removeAttribute('href');
    status.textContent = '';
    const { inspectorSource, inspectorColumn, inspectorHash } = label.dataset;
    const position = inspectorSource?.match(/^(.+):(\d+):\d+$/);
    if (!position || !inspectorColumn || !inspectorHash) return;

    status.textContent = status.dataset.loading;
    try {
        const owner = dialog.closest('[wire\\:id]').getAttribute('wire:id');
        const result = await window.Livewire.find(owner).$call('lookupFinding', position[1], Number(position[2]), Number(inspectorColumn), inspectorHash);
        if (sequence !== lookupSequence) return;
        status.textContent = result.message ?? '';
        if (result.url) {
            for (const link of links) link.href = result.url;
            finding.querySelector('[data-inspector-id]').textContent = '#' + result.id;
            const key = result.assignment;
            const keyId = details.querySelector('[data-inspector-key-id]');
            const assigned = details.querySelector('[data-inspector-assigned]');
            details.querySelector('[data-inspector-finding-id]').textContent = result.id;
            keyId.hidden = !key;
            keyId.querySelector('span').textContent = key?.id ?? '';
            details.querySelector('[data-inspector-single]').hidden = key?.count !== 1;
            details.querySelector('[data-inspector-shared]').hidden = !(key?.count > 1);
            details.querySelector('[data-inspector-count]').textContent = key?.count ?? '';
            assigned.hidden = !key || key.name === label.dataset.inspectorKey;
            assigned.querySelector('span').textContent = key?.name ?? '';
            dialog.querySelector('[data-inspector-unassigned]').hidden = !!key;
            details.hidden = false;
            finding.hidden = false;
        }
    } catch {
        if (sequence === lookupSequence) status.textContent = status.dataset.error;
    }
}

function inspect(event) {
    if (!event.altKey || event.button !== 0) return;
    const label = translationAt(event.target);
    const dialog = document.querySelector('[data-inspector-dialog]');
    if (!label || !dialog) return;

    event.preventDefault();
    event.stopImmediatePropagation();
    if (event.type !== 'click') return;

    clearHighlight();
    dialog.querySelector('[data-inspector-text]').textContent = label.innerText;
    dialog.querySelector('[data-inspector-value]').textContent = label.dataset.inspectorKey;
    dialog.querySelector('[data-inspector-unassigned]').hidden = !!label.dataset.inspectorKey;
    const { inspectorSource, inspectorEditor } = label.dataset;
    const hasSource = inspectorSource && inspectorEditor?.startsWith('vscode://vscode-remote/wsl+');
    dialog.querySelector('[data-inspector-location]').hidden = !hasSource;
    dialog.querySelector('[data-inspector-source-label]').textContent = inspectorSource ?? '';
    for (const link of dialog.querySelectorAll('[data-inspector-link]')) {
        if (hasSource) link.href = inspectorEditor;
        else link.removeAttribute('href');
    }
    window.Flux.modal('translation-inspector').show();
    lookupFinding(dialog, label);
}

for (const name of ['pointerdown', 'mousedown', 'click']) {
    window.addEventListener(name, inspect, true);
}
