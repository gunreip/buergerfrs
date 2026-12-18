<flux:modal
    class="w-full max-w-5xl"
    name="workbench-automatic-workflow-results"
    wire:key="workbench-automatic-workflow-results"
>
    <div class="space-y-4">
        <flux:heading
            class="flex items-center gap-2"
            size="xl"
        >
            <flux:icon.list-bullet class="size-6 shrink-0" />
            {{ __('Last automatic workflow run') }}
        </flux:heading>
        @if ($automaticWorkflowLastExecutedAt)
            <flux:text class="flex flex-wrap items-baseline gap-x-2">
                <x-ui.date-time.date-time :value="$automaticWorkflowLastExecutedAt" />
                <x-ui.date-time.ago :value="$automaticWorkflowLastExecutedAt" />
            </flux:text>
        @endif

        @if ($automaticWorkflowFollowUp !== [])
            @include('translation-workbench::livewire.translation-workbench.shared.automatic-follow-up-status')
        @endif

        <flux:callout
            class="max-h-80 overflow-auto"
            color="sky"
            icon="notebook-pen"
            heading="{{ __('Findings edited') }}"
        >
            <x-translation-workbench::ui.common.details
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
                                    {{ __('translation-workbench.blocked.blocked') }}
                                    @isset($item['stage'])
                                        ·
                                        {{ match ($item['stage']) {
                                            'review' => __('translation-workbench.tabs.review'),
                                            'publication' => __('translation-workbench.tabs.publication'),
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
        </flux:callout>

        @php
            $scanFilesByState = collect($automaticWorkflowSourceScan['files'] ?? [])->groupBy(
                fn($file) => match ($file['state']) {
                    'confirmed', 'blocked' => $file['state'],
                    default => 'pending',
                },
                preserveKeys: true,
            );
            $scanSections = [
                'confirmed' => [
                    'heading' => __('Targeted source scan confirmed'),
                    'color' => 'green',
                    'icon' => 'check-circle',
                ],
                'blocked' => [
                    'heading' => __('Targeted source scan blocked'),
                    'color' => 'amber',
                    'icon' => 'exclamation-triangle',
                ],
                'pending' => ['heading' => __('Targeted source scan pending'), 'color' => 'zinc', 'icon' => 'clock'],
            ];
        @endphp

        @foreach ($scanSections as $state => $section)
            @if ($scanFilesByState->has($state))
                <flux:callout
                    class="max-h-80 overflow-auto"
                    :color="$section['color']"
                    :icon="$section['icon']"
                    :heading="$section['heading']"
                >
                    <ul class="mt-2 space-y-2">
                        @foreach ($scanFilesByState[$state] as $path => $file)
                            <li>
                                <x-translation-workbench::ui.common.text-preview
                                    :text="$path"
                                    :length="80"
                                    :mono="true"
                                />
                                @if ($state === 'blocked')
                                    @if (!empty($file['count']))
                                        <flux:callout.text>{{ __('Confirmed unchanged findings: :count', ['count' => $file['count']]) }}</flux:callout.text>
                                    @endif
                                    <flux:callout.text class="tabular-nums">
                                        {{ $file['reason'] }}
                                    </flux:callout.text>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </flux:callout>
            @endif
        @endforeach
    </div>
</flux:modal>
