<div
    class="relative space-y-6"
    x-data
    x-on:workbench-edit-key-finding.window="if ($event.detail.component === $wire.$id) $wire.editKeyFinding($event.detail.finding)"
    x-on:workbench-open-reserving-publication.window="if ($event.detail.component === $wire.$id) $wire.openPublication($event.detail.run)"
    x-on:workbench-open-automatic-workflow-results.window="if ($event.detail.component === $wire.$id) Flux.modal('workbench-automatic-workflow-results').show()"
    x-on:workflow-focus.window="$nextTick(() => requestAnimationFrame(() => document.getElementById($event.detail.target)?.scrollIntoView({ block: 'center', behavior: 'smooth' })))"
>
    <div
        class="contents"
        wire:ignore
        x-data="{
            pending: 0,
            archiveChecks: 0,
            loadingText: @js(__('translation-workbench.loading.loading-dots')),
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
                this.stopDialogMorph = Livewire.hook?.('morph.updating', ({ el, toEl, skip }) => {
                    if (el.parentElement === root && el.hasAttribute('data-workbench-dialogs')
                        && toEl.dataset.workbenchDialogs === 'keep') skip();
                });
                this.stopActions = Livewire.interceptAction(({ action, onFinish }) => {
                    if (!root.contains(action.component.el)) return;
                    if (this.stopDialogMorph && action.component.el === root && root.isConnected
                        && ['gotoPage', '$commit'].includes(action.name)) {
                        const dialogs = root.querySelector(':scope > [data-workbench-dialogs]');
                        // Translation file details are rendered inside the tab.
                        const scope = action.component.canonical.tab === 'translation-files' ? root : dialogs;
                        if (dialogs?.querySelector('ui-modal') && !scope.querySelector('dialog[open]')) {
                            action.mergeMetadata({ preserveWorkbenchDialogs: 'v1' });
                        }
                    }
                    if ((action.name === 'refreshScanFreshness' && document.querySelector('dialog:modal'))
                        || (action.metadata?.type === 'poll' && document.querySelector('dialog#livewire-error[open]'))) action.cancel();
                    if (action.name === 'prepareSourceIssueArchive' && !action.isCancelled()) {
                        this.archiveChecks++;
                        onFinish(() => this.archiveChecks--);
                    }
                });
                this.stopResponseGuard = Livewire.interceptRequest(({ request, onResponse }) => {
                    if (![...request.getActiveMessages()].some(message => root.contains(message.component.el))) return;
                    onResponse(({ response }) => {
                        if (response.headers.has('X-Livewire-Stream')) return;
                        const readText = response.text.bind(response);
                        response.text = async () => {
                            try {
                                return await readText();
                            } catch (error) {
                                if (!request.isCancelled()) {
                                    const actions = [...request.getActiveMessages()]
                                        .filter(message => root.contains(message.component.el))
                                        .flatMap(message => [...message.actions].map(action => action.name));
                                    // A failed body read bypasses Livewire's normal message cleanup.
                                    request.cancel();
                                    if (actions.length === 0) return '';

                                    const sharedAssignment = actions.includes('assignSharedFindings');
                                    const scope = 'workbench-response:' + this.$wire.$id;
                                    const id = scope + (sharedAssignment ? ':assignSharedFindings' : ':other');
                                    console.warn('Workbench response body could not be read', {
                                        actions, status: response.status, error: error?.name,
                                    });
                                    document.dispatchEvent(new CustomEvent('toast-show', { detail: {
                                        duration: 0,
                                        slots: {
                                            heading: sharedAssignment
                                                ? @js(__('translation-workbench.key.shared_key_assignment_could_not_be_confirmed'))
                                                : @js(__('Workbench response interrupted')),
                                            text: sharedAssignment
                                                ? @js(__('translation-workbench.literal.the_browser_could_not_read_the_response_to_the_assignment_reopen_the_matching_finding'))
                                                : @js(__('The server response could not be read completely. Check whether your changes were saved before retrying.')),
                                        },
                                        dataset: { variant: 'warning', noticeScope: scope, noticeId: id, replaceNoticeId: id },
                                    } }));
                                }
                                return '';
                            }
                        };
                    });
                });
                this.unsubscribe = Livewire.interceptMessage(({ message, onSend, onFinish }) => {
                    if (!root.contains(message.component.el) || message.component.el.hasAttribute('data-workbench-tab-counters')) return;
                    let counted = false;
                    onSend(({ payload }) => {
                        const background = Object.keys(payload.updates).length === 0 &&
                            payload.calls.every(call => call.metadata?.type === 'poll' || call.method === 'refreshScanFreshness');
                        if (background || document.querySelector('dialog:modal')) return;
                        const targetTab = payload.updates.tab ?? this.$wire.tab;
                        this.loadingText = this.loadingLabels[targetTab] ?? @js(__('translation-workbench.loading.loading-dots'));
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
                this.stopActions?.();
                this.stopDialogMorph?.();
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
            x-show="pending > 0 || archiveChecks > 0"
        >
            <span x-text="archiveChecks > 0 ? @js(__('Checking selected source findings …')) : loadingText">{{ __('translation-workbench.loading.loading-dots') }}</span>
        </x-ui.loading.lazy-indicator>
    </div>

    @include('translation-workbench::livewire.translation-workbench.page.header')

    @include('translation-workbench::livewire.translation-workbench.page.test-environment')

    @if ($automaticWorkflowFollowUpRunning || ($automaticWorkflowFollowUp['state'] ?? null) === 'failed')
        <div
            data-automatic-follow-up-status
            role="status"
            @if ($automaticWorkflowFollowUpRunning) wire:poll.3s="pollAutomaticWorkflowFollowUp" @endif
        >
            @include('translation-workbench::livewire.translation-workbench.shared.automatic-follow-up-status')
        </div>
    @endif

    <livewire:translation-workbench.scan-status
        :fingerprint="$scanFingerprint"
        :test-token="$testToken"
        :key="'scan-status-' . $testToken . '-' . $scanFingerprint"
        @scan-status-changed="$refresh"
    />

    @include('translation-workbench::livewire.translation-workbench.overview.index')

    @include('translation-workbench::livewire.translation-workbench.tabs.index')

    <div class="contents" wire:key="workbench-dialogs" data-workbench-dialogs="{{ $preserveFindingDialogs ? 'keep' : 'render' }}">
        @unless ($preserveFindingDialogs)
            @include('translation-workbench::livewire.translation-workbench.modals.index')
        @endunless
    </div>
</div>
