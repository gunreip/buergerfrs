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
    const link = dialog.querySelector('[data-inspector-link]');
    const hasSource = inspectorSource && inspectorEditor?.startsWith('vscode://vscode-remote/wsl+');
    dialog.querySelector('[data-inspector-location]').hidden = !hasSource;
    dialog.querySelector('[data-inspector-source-label]').textContent = inspectorSource ?? '';
    if (hasSource) link.href = inspectorEditor;
    else link.removeAttribute('href');
    dialog.showModal();
}

for (const name of ['pointerdown', 'mousedown', 'click']) {
    window.addEventListener(name, inspect, true);
}
