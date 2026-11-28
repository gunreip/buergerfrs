<div class="space-y-3">
    <div class="flex flex-col gap-3 md:flex-row md:items-end">
        @if ($automaticWorkflowResults !== [])
            <flux:callout
                class="min-w-0 flex-1"
                color="green"
                icon="list-bullet"
            >
                <flux:accordion transition>
                    <flux:accordion.item>
                        <flux:accordion.heading>
                            <div class="flex flex-wrap items-baseline gap-x-3 gap-y-1">
                                <flux:callout.heading>{{ __('Last automatic workflow run') }}</flux:callout.heading>
                                @if ($automaticWorkflowLastExecutedAt)
                                    <flux:callout.text class="flex flex-wrap items-baseline gap-x-2">
                                        <x-ui.date-time.date-time :value="$automaticWorkflowLastExecutedAt" />
                                        <x-ui.date-time.ago :value="$automaticWorkflowLastExecutedAt" />
                                    </flux:callout.text>
                                @endif
                            </div>
                        </flux:accordion.heading>
                        <flux:accordion.content>
                            <x-translation-workbench::ui.common.details
                                class="mt-2"
                                label-width="8rem"
                                row-gap="0.75rem"
                            >
                                @foreach ($automaticWorkflowResults as $item)
                                    @php
                                        $sourceStatus = $automaticWorkflowSourceStatuses[$item['key']] ?? null;
                                    @endphp
                                    <x-translation-workbench::ui.common.details.item
                                        class="grid gap-1"
                                        :label="'#' . $item['key']"
                                        wire:key="automatic-result-{{ $item['key'] }}"
                                    >
                                        <div class="flex min-w-0 flex-wrap items-center justify-between gap-2">
                                            <x-translation-workbench::ui.common.text-preview
                                                :text="$item['name']"
                                                :length="55"
                                                :mono="true"
                                            />
                                            @if ($item['error'] || ($item['state'] ?? null) === 'blocked')
                                                <flux:badge
                                                    size="sm"
                                                    color="amber"
                                                >
                                                    {{ __('Blocked') }}
                                                    @isset($item['stage'])
                                                        ·
                                                        {{ match ($item['stage']) {
                                                            'review' => __('Review'),
                                                            'publication' => __('Publication'),
                                                            'source' => __('translation-workbench.source.source_replacement'),
                                                        } }}
                                                    @endisset
                                                </flux:badge>
                                            @elseif ($sourceStatus !== null)
                                                <flux:badge
                                                    size="sm"
                                                    :color="$sourceStatus === 'confirmed' ? 'green' : 'amber'"
                                                >
                                                    {{ match ($sourceStatus) {
                                                        'confirmed' => __('Source okay'),
                                                        'awaiting_scan' => __('Scan required'),
                                                        'source_changed' => __('Source moved or changed'),
                                                        default => __('Source needs review'),
                                                    } }}
                                                </flux:badge>
                                            @endif
                                        </div>
                                        <flux:callout.text class="wrap-break-word">
                                            {{ match ($sourceStatus) {
                                                'confirmed' => __('Source replaced. The updated positions are confirmed by a saved scan.'),
                                                'awaiting_scan' => __('Source replaced. The updated positions are awaiting scan confirmation.'),
                                                'source_changed' => __('A saved source position no longer matches. Run a new scan to check the affected findings.'),
                                                'needs_review' => __('Source replaced during this run. The current source needs review.'),
                                                default => $item['error'] ?? ($item['message'] ?? __('translation-workbench.run.waiting_to_run')),
                                            } }}
                                        </flux:callout.text>
                                        @if ($item['preview'] ?? false)
                                            <flux:button.group>
                                                <flux:button
                                                    class="justify-self-start"
                                                    size="sm"
                                                    variant="ghost"
                                                    square
                                                    wire:click="openAutomaticSourcePreview({{ $item['key'] }})"
                                                >
                                                    <flux:icon.play class="size-6" />
                                                </flux:button>
                                                <flux:button
                                                    class="justify-self-start"
                                                    size="sm"
                                                    variant="ghost"
                                                    wire:click="openAutomaticSourcePreview({{ $item['key'] }})"
                                                >
                                                    {{ __('translation-workbench.source.open_source_replacement_preview') }}
                                                </flux:button>
                                            </flux:button.group>
                                        @endif
                                    </x-translation-workbench::ui.common.details.item>
                                @endforeach
                            </x-translation-workbench::ui.common.details>
                            @if (!empty($automaticWorkflowSourceScan['files']))
                                <flux:callout.heading class="mt-3">{{ __('Targeted source scan') }}</flux:callout.heading>
                                <x-translation-workbench::ui.common.details class="mt-2" label-width="6rem">
                                    @foreach ($automaticWorkflowSourceScan['files'] as $path => $file)
                                        <x-translation-workbench::ui.common.details.item
                                            :label="match ($file['state']) {
                                                'confirmed' => __('Confirmed'),
                                                'blocked' => __('Blocked'),
                                                default => __('Waiting to run'),
                                            }"
                                        >
                                            <x-translation-workbench::ui.common.text-preview :text="$path" :length="80" :mono="true" />
                                            @if ($file['state'] === 'blocked')
                                                <flux:callout.text>{{ $file['reason'] }}</flux:callout.text>
                                            @endif
                                        </x-translation-workbench::ui.common.details.item>
                                    @endforeach
                                </x-translation-workbench::ui.common.details>
                            @endif
                        </flux:accordion.content>
                    </flux:accordion.item>
                </flux:accordion>
            </flux:callout>
        @endif

        <div class="ms-auto flex shrink-0 flex-wrap items-end justify-end gap-2 md:max-w-[50%]">
            @if (array_intersect($automaticWorkflowSourceStatuses, ['source_changed', 'awaiting_scan']) !== [])
                <flux:button
                    size="sm"
                    icon="arrow-path"
                    wire:click="openNewSourceScan"
                >
                    {{ __('translation-workbench.buttons.run_new_scan') }}
                </flux:button>
            @endif
            @if (
                $automaticWorkflowRun !== '' &&
                    (($automaticWorkflowSourceScan['pending'] ?? false) ||
                        collect($automaticWorkflowResults)->contains(fn($item) => !$item['error'] && ($item['state'] ?? null) !== 'complete')))
                <flux:button.group>
                    <flux:button
                        size="sm"
                        square
                        wire:click="resumeAutomaticWorkflow"
                    >
                        <flux:icon.circle-fading-play class="size-6" />
                    </flux:button>
                    <flux:button
                        size="sm"
                        wire:click="resumeAutomaticWorkflow"
                    >
                        {{ __('translation-workbench.workflow.resume_automatic_workflow') }}
                    </flux:button>
                </flux:button.group>
            @endif
            <flux:button.group>
                <flux:button
                    size="sm"
                    square
                    wire:click="prepareAutomaticWorkflow"
                    :disabled="$automaticWorkflowKeys === []"
                >
                    <flux:icon.play class="size-6" />
                </flux:button>
                <flux:button
                    size="sm"
                    wire:click="prepareAutomaticWorkflow"
                    :disabled="$automaticWorkflowKeys === []"
                >
                    {{ __('translation-workbench.selection.check_selection') }}
                    @if ($automaticWorkflowKeys !== [])
                        · {{ count($automaticWorkflowKeys) }}
                    @endif
                </flux:button>
            </flux:button.group>
        </div>
    </div>

    <flux:error name="automaticWorkflowKeys" />
    <flux:error name="automaticWorkflow" />
</div>
