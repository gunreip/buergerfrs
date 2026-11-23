<div
    class="relative space-y-6"
    x-data="{
        scanRefresh: null,
        refreshScanWhenIdle() {
            if (document.hidden || document.querySelector('dialog:modal') || this.scanRefresh) return;
            const finished = () => { this.scanRefresh = null };
            this.scanRefresh = $wire.refreshScanFreshness().then(finished, finished);
        },
        destroy() { clearTimeout(this.$el.scanExpiryTimer) }
    }"
    wire:init="refreshScanFreshness"
    wire:poll.60s.visible="refreshScanFreshness"
    x-on:focus.window.debounce.500ms="refreshScanWhenIdle()"
    x-on:visibilitychange.document="refreshScanWhenIdle()"
    x-effect="clearTimeout($el.scanExpiryTimer); if ($wire.scanFreshness.reusable) $el.scanExpiryTimer = setTimeout(() => refreshScanWhenIdle(), Math.max(1000, $wire.scanFreshness.expires * 1000 - Date.now()))"
    x-on:workbench-edit-key-finding.window="if ($event.detail.component === $wire.$id) $wire.editKeyFinding($event.detail.finding)"
    x-on:workbench-open-reserving-publication.window="if ($event.detail.component === $wire.$id) $wire.openPublication($event.detail.run)"
    x-on:workflow-focus.window="$nextTick(() => requestAnimationFrame(() => document.getElementById($event.detail.target)?.scrollIntoView({ block: 'center', behavior: 'smooth' })))"
>
    <div
        class="contents"
        wire:ignore
        x-data="{
            pending: 0,
            loadingText: @js(__('Loading…')),
            loadingLabels: @js([
    'findings' => __('Loading … Findings …'),
    'in-progress' => __('Loading work … In progress …'),
    'translations' => __('Loading … Translations …'),
    'review' => __('Loading revisions for … Review …'),
    'publication' => __('Loading revisions for … Publication …'),
    'published' => __('Loading … Published … translations …'),
    'source-replacement' => __('Loading findings for … Source replacement …'),
    'source-issues' => __('Loading … Source issues …'),
    'completed' => __('Loading … Completed … findings …'),
    'source-usage' => __('Loading … Source usage decisions …'),
    'translation-files' => __('Loading … Translation files …'),
]),
            init() {
                const root = this.$root.parentElement;
                this.stopBackground = Livewire.interceptAction(({ action }) => {
                    if (!root.contains(action.component.el)) return;
                    if ((action.name === 'refreshScanFreshness' && document.querySelector('dialog:modal'))
                        || (action.metadata?.type === 'poll' && document.querySelector('dialog#livewire-error[open]'))) action.cancel();
                });
                this.stopResponseGuard = Livewire.interceptRequest(({ request, onResponse }) => {
                    if (![...request.getActiveMessages()].some(message => root.contains(message.component.el))) return;
                    onResponse(({ response }) => {
                        if (response.headers.has('X-Livewire-Stream')) return;
                        const readText = response.text.bind(response);
                        response.text = async () => {
                            try {
                                return await readText();
                            } catch {
                                if (!request.isCancelled()) {
                                    // A failed body read bypasses Livewire's normal message cleanup.
                                    request.cancel();
                                    document.dispatchEvent(new CustomEvent('toast-show', { detail: {
                                        duration: 0,
                                        slots: {
                                            heading: @js(__('Workbench response interrupted')),
                                            text: @js(__('The server response could not be read completely. Check whether your changes were saved before retrying.')),
                                        },
                                        dataset: { variant: 'warning' },
                                    } }));
                                }
                                return '';
                            }
                        };
                    });
                });
                this.unsubscribe = Livewire.interceptMessage(({ message, onSend, onFinish }) => {
                    if (!root.contains(message.component.el)) return;
                    let counted = false;
                    onSend(({ payload }) => {
                        const background = Object.keys(payload.updates).length === 0 &&
                            payload.calls.every(call => call.metadata?.type === 'poll' || call.method === 'refreshScanFreshness');
                        if (background || document.querySelector('dialog:modal')) return;
                        const targetTab = payload.updates.tab ?? this.$wire.tab;
                        this.loadingText = this.loadingLabels[targetTab] ?? @js(__('Loading…'));
                        counted = true;
                        this.pending++;
                    });
                    onFinish(() => {
                        if (counted) this.pending--;
                        counted = false;
                    });
                });
            },
            destroy() {
                this.stopBackground?.();
                this.stopResponseGuard?.();
                this.unsubscribe?.()
            }
        }"
    >
        <x-ui.loading.lazy-indicator
            data-workbench-page-loading
            role="status"
            style="display: none"
            :viewport="true"
            x-show="pending > 0"
        >
            <span x-text="loadingText">{{ __('Loading…') }}</span>
        </x-ui.loading.lazy-indicator>
    </div>

    @include('translation-workbench::livewire.translation-workbench.page.header')

    @include('translation-workbench::livewire.translation-workbench.page.test-environment')

    <flux:error name="scan" />

    @include('translation-workbench::livewire.translation-workbench.overview.index')

    @include('translation-workbench::livewire.translation-workbench.tabs.index')

    @include('translation-workbench::livewire.translation-workbench.modals.index')
</div>
