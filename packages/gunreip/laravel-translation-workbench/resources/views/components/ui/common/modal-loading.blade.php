{{-- Mount directly inside flux:modal. Explicit targets exclude background polling. --}}
@props(['target' => null, 'text' => __('translation-workbench.loading.loading-dots'), 'delay' => true, 'labels' => [], 'immediate' => [], 'propertyPatterns' => []])

@php
    $targets = implode(', ', array_filter([$target, ...array_keys($labels)]));
@endphp

<x-ui.loading.lazy-indicator
    :overlay="true"
    role="status"
    :target="$targets"
    :text="$text"
    :delay="$delay"
    data-workbench-modal-loading
    style="top: var(--workbench-modal-loading-top, 0px); left: var(--workbench-modal-loading-left, 0px); width: var(--workbench-modal-loading-width, 100%); height: var(--workbench-modal-loading-height, 100%); right: auto; bottom: auto; overflow-anchor: none;"
    :data-loading-labels="json_encode($labels, JSON_THROW_ON_ERROR)"
    :data-loading-fallback="$text"
    :data-loading-immediate="json_encode($immediate, JSON_THROW_ON_ERROR)"
    :data-loading-property-patterns="json_encode($propertyPatterns, JSON_THROW_ON_ERROR)"
    class="[dialog[data-workbench-immediate-loading]>&]:block!"
    x-bind:class="{ 'hidden!': filtersProperties && activeLabels.length === 0 }"
    x-data="{
        activeLabels: [],
        filtersProperties: false,
        fallbackText: '',
        // Keep runtime state on this loader when modals share an Alpine parent.
        align: null,
        resizeObserver: null,
        removeAlignment: null,
        unlockControls: null,
        visibilityObserver: null,
        removeClickListener: null,
        stopTrackingActions: null,
        stopTracking: null,
        get loadingText() {
            return (this.activeLabels.findLast(label => label.immediate) ?? this.activeLabels.at(-1))?.text ?? this.fallbackText;
        },
        init() {
            this.fallbackText = this.$el.dataset.loadingFallback;
            const dialog = this.$el.closest('dialog');
            if (!dialog || this.$el.parentElement !== dialog) return;
            // Flux keeps the dialog attributes when Livewire updates its contents.
            this.align = () => {
                const dimensions = {
                    top: dialog.scrollTop,
                    left: dialog.scrollLeft,
                    width: dialog.clientWidth,
                    height: dialog.clientHeight,
                };
                for (const [property, value] of Object.entries(dimensions)) {
                    dialog.style.setProperty('--workbench-modal-loading-' + property, value + 'px');
                }
            };
            dialog.addEventListener('scroll', this.align, { passive: true });
            this.resizeObserver = new ResizeObserver(this.align);
            this.resizeObserver.observe(dialog);
            this.align();
            this.removeAlignment = () => {
                dialog.removeEventListener('scroll', this.align);
                for (const property of ['top', 'left', 'width', 'height']) {
                    dialog.style.removeProperty('--workbench-modal-loading-' + property);
                }
            };
            const locked = new Set();
            let previousFocus;
            this.unlockControls = () => {
                for (const element of locked) element.inert = false;
                locked.clear();
                if (dialog.open && previousFocus?.isConnected && document.activeElement === document.body) {
                    previousFocus.focus({ preventScroll: true });
                }
                previousFocus = null;
            };
            this.visibilityObserver = new MutationObserver(records => {
                if (!records.some(record => record.target === this.$el || record.target === dialog
                    || (record.attributeName === 'inert' && record.target.parentElement === dialog))) return;
                if (!dialog.open || getComputedStyle(this.$el).display === 'none') {
                    this.unlockControls();
                    return;
                }
                if (dialog.contains(document.activeElement) && !this.$el.contains(document.activeElement)) {
                    previousFocus = document.activeElement;
                    previousFocus.blur();
                }
                for (const element of dialog.children) {
                    if (element !== this.$el && !element.matches('ui-toast-group') && !element.inert) {
                        element.inert = true;
                        locked.add(element);
                    }
                }
            });
            this.visibilityObserver.observe(this.$el, { attributes: true, attributeFilter: ['class', 'style'] });
            this.visibilityObserver.observe(dialog, {
                attributes: true,
                attributeFilter: ['open', 'inert', 'data-workbench-immediate-loading'],
                childList: true,
                subtree: true,
            });
            const labels = JSON.parse(this.$el.dataset.loadingLabels);
            if (Object.keys(labels).length === 0) return;
            const propertyPatterns = JSON.parse(this.$el.dataset.loadingPropertyPatterns);
            this.filtersProperties = Object.keys(propertyPatterns).length > 0;
            const immediate = JSON.parse(this.$el.dataset.loadingImmediate);
            if (immediate.length) {
                let pendingClick;
                const start = name => {
                    const request = Symbol();
                    this.activeLabels.push({ request, text: labels[name], immediate: true });
                    // Flux preserves the dialog attributes while Livewire morphs the loader.
                    dialog.setAttribute('data-workbench-immediate-loading', '');
                    return request;
                };
                const activateClick = event => {
                    const trigger = event.target.closest('button, [data-flux-option-create]');
                    const name = trigger?.getAttribute('wire:click')?.split('(', 1)[0].trim();
                    if (!trigger || trigger.hasAttribute('disabled') || trigger.closest('dialog') !== dialog
                        || !immediate.includes(name) || !Object.hasOwn(labels, name)) return;
                    const click = { trigger, name, request: start(name) };
                    pendingClick = click;
                    setTimeout(() => {
                        if (pendingClick !== click) return;
                        pendingClick = null;
                        this.removeLabel(click.request);
                    });
                };
                dialog.addEventListener('click', activateClick, true);
                this.removeClickListener = () => dialog.removeEventListener('click', activateClick, true);
                this.stopTrackingActions = Livewire.interceptAction(({ action, onFinish }) => {
                    if (action.isCancelled() || !action.component.el.contains(this.$el)
                        || !immediate.includes(action.name) || !Object.hasOwn(labels, action.name)
                        || action.origin?.el?.closest('dialog') !== dialog) return;
                    const click = pendingClick?.name === action.name && pendingClick.trigger === action.origin.el
                        ? pendingClick : null;
                    if (click) pendingClick = null;
                    const request = click?.request ?? start(action.name);
                    onFinish(() => this.removeLabel(request));
                });
            }
            this.stopTracking = Livewire.interceptMessage(({ message, onSend, onFinish }) => {
                if (!message.component.el.contains(this.$el)) return;
                const request = Symbol();
                onSend(({ payload }) => {
                    const properties = Object.entries(payload.updates).flatMap(([property, value]) => {
                        const name = property.split('.')[0];
                        const pattern = propertyPatterns[name];
                        return pattern && (typeof value !== 'string' || !new RegExp(pattern).test(value.trim())) ? [] : [name];
                    });
                    const actions = [...payload.calls.map(call => call.method), ...properties];
                    const action = actions.find(name => Object.hasOwn(labels, name));
                    if (action) this.activeLabels.push({ request, text: labels[action] });
                });
                onFinish(() => this.removeLabel(request));
            });
        },
        removeLabel(request) {
            this.activeLabels = this.activeLabels.filter(label => label.request !== request);
            if (!this.activeLabels.some(label => label.immediate)) {
                this.$el.closest('dialog')?.removeAttribute('data-workbench-immediate-loading');
            }
        },
        destroy() {
            this.removeClickListener?.();
            this.stopTrackingActions?.();
            this.stopTracking?.();
            this.resizeObserver?.disconnect();
            this.visibilityObserver?.disconnect();
            this.unlockControls?.();
            this.removeAlignment?.();
            this.$el.closest('dialog')?.removeAttribute('data-workbench-immediate-loading');
        }
    }"
>
    <span x-text="loadingText">{{ $text }}</span>
</x-ui.loading.lazy-indicator>
