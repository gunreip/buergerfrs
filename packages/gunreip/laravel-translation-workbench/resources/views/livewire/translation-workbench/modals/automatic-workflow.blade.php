<flux:modal
    class="w-full max-w-5xl"
    name="workbench-automatic-workflow"
    data-workbench-notice-form="automatic-workflow"
    wire:model.self="automaticWorkflowOpen"
>
    <x-translation-workbench::ui.common.modal-loading :labels="[
        'startAutomaticWorkflow' => __('Running automatic workflow …'),
    ]" />
    <div class="space-y-4">
        <flux:heading
            class="flex items-center gap-2"
            size="xl"
        >
            <flux:icon.diagram-flow-vertical class="inline size-8" />
            {{ __('translation-workbench.workflow.automatic_workflow') }}
        </flux:heading>
        <flux:text>
            {{ __('This will automatically submit, approve and publish the listed saved revisions. It will then check the source replacement for each key.') }}
        </flux:text>

        <flux:callout
            class="max-h-120 overflow-auto"
            color="sky"
            icon="list"
        >
            <flux:callout.heading class="flex flex-wrap items-center gap-2">
                {{ __('translation-workbench.workflow.automatic_workflow') }}
                <flux:badge
                    color="sky"
                    size="sm"
                >
                    <span class="inline-flex items-center gap-1">
                        <span>{{ __('translation-workbench.tabs.findings') . ':' }}</span>
                        <x-ui.number :value="array_sum(array_column($automaticWorkflowSelection, 'finding_count'))" />
                    </span>
                </flux:badge>
                <flux:badge color="zinc" size="sm">
                    {{ __('Keys: :count', ['count' => count($automaticWorkflowSelection)]) }}
                </flux:badge>
                <flux:badge color="amber" size="sm">
                    {{ __('Source replacement pending: :count', ['count' => array_sum(array_column($automaticWorkflowSelection, 'source_pending'))]) }}
                </flux:badge>
                <flux:badge color="amber" size="sm">
                    {{ __('Scan confirmation pending: :count', ['count' => array_sum(array_column($automaticWorkflowSelection, 'scan_pending'))]) }}
                </flux:badge>
            </flux:callout.heading>
            <flux:callout.text>{{ __('The automatic workflow will process the selected items.') }}</flux:callout.text>
            <x-translation-workbench::ui.common.details
                class="max-h-64 overflow-auto"
                label-width="5rem"
                row-gap="0.75rem"
            >
                @foreach ($automaticWorkflowSelection as $item)
                    <x-translation-workbench::ui.common.details.item
                        :label="'#' . $item['key']"
                        wire:key="automatic-selection-{{ $item['key'] }}"
                    >
                        @if ($item['name'] !== '')
                            <x-translation-workbench::ui.common.text-preview
                                :text="$item['name']"
                                :length="80"
                                :mono="true"
                            />
                        @endif
                        @if (!empty($item['missing_draft_finding_id']))
                            <flux:field class="justify-start">
                                <flux:badge
                                    class="cursor-pointer whitespace-normal text-start"
                                    type="button"
                                    as="button"
                                    size="sm"
                                    color="amber"
                                    icon="pencil-square"
                                    wire:click="openAutomaticDraftFinding({{ (int) $item['key'] }})"
                                    wire:loading.attr="disabled"
                                    :aria-label="__('translation-workbench.blade-var-findings.open_finding_id', ['id' => $item[
                                        'missing_draft_finding_id']]).
                                    ' · '.$item['error']"
                                >
                                    {{ $item['error'] }}
                                </flux:badge>
                            </flux:field>
                        @elseif ($item['error'])
                            <flux:text color="amber">{{ $item['error'] }}</flux:text>
                        @elseif ($item['languages'])
                            <div class="mt-1 space-y-2">
                                @foreach ($item['languages'] as $locale => $revision)
                                    <div class="flex items-center gap-2">
                                        <flux:flag
                                            circle
                                            size="xs"
                                            :country="$translationFlagCountries[$locale] ?? null"
                                        />
                                        <flux:callout.text class="flex items-center gap-1">
                                            <span>{{ $locale }}</span>
                                            @if ($revision === null)
                                                <span>{{ __('Create a draft from the verified language file on confirmation') }}</span>
                                            @else
                                                <span class="tabular-nums">#{{ $revision }}</span>
                                            @endif
                                        </flux:callout.text>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </x-translation-workbench::ui.common.details.item>
                @endforeach
            </x-translation-workbench::ui.common.details>
        </flux:callout>

        <flux:callout
            color="green"
            icon="check"
            heading="{{ __('translation-workbench.source.source_code_replacement') }}"
        >
            <flux:checkbox
                wire:model="automaticWorkflowApplySource"
                :label="__('Also replace source code')"
                :description="__('Allow changes to all active findings linked to the selected keys. The workflow then scans the files it changed to confirm the new positions.')"
            />
            <flux:callout.text>
                {{ __('The source code will also be replaced for the selected items.') }}
            </flux:callout.text>

        </flux:callout>

        <div class="flex flex-wrap justify-end gap-2">
            <flux:modal.close>
                <flux:button.group>
                    <flux:button
                        variant="outline"
                        color="red"
                        square
                    >
                        <flux:icon.x class="size-6" />
                    </flux:button>
                    <flux:button
                        variant="outline"
                        color="red"
                    >
                        {{ __('translation-workbench.cancel.cancel') }}
                    </flux:button>
                </flux:button.group>
            </flux:modal.close>
            <flux:button.group>
                <flux:button
                    variant="outline"
                    color="green"
                    square
                    wire:click="startAutomaticWorkflow"
                    :disabled="!collect($automaticWorkflowSelection)->contains(fn ($item) => !$item['error'])"
                >
                    <flux:icon.pencil-sparkles class="size-6" />
                </flux:button>
                <flux:button
                    variant="outline"
                    color="green"
                    wire:click="startAutomaticWorkflow"
                    :disabled="!collect($automaticWorkflowSelection)->contains(fn ($item) => !$item['error'])"
                >
                    {{ __('Start automatic workflow') }}
                </flux:button>
            </flux:button.group>
        </div>
    </div>
</flux:modal>
