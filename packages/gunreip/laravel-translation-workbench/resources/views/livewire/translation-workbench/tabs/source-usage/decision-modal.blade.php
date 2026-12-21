<flux:modal
    class="w-full max-w-7xl"
    name="source-usage-decision"
    wire:model="modalOpen"
    x-on:close="$dispatch('buergerfrs:clear-notices', { scope: 'source-usage-decision:' + $wire.$id })"
>
    <x-translation-workbench::ui.common.modal-loading target="save, openWorkflowReason" />
    <div class="space-y-4">
        <div class="flex items-center justify-between gap-3">
            <flux:heading
                class="flex items-center gap-2"
                size="xl"
            >
                <flux:icon.file-code-corner class="inline size-8" />
                {{ __('Decide source usage') }}
            </flux:heading>
        </div>
        <flux:text>
            {{ __('Review the captured source expression and record how its values should be handled. Your decision applies only to the source occurrence shown below.') }}
        </flux:text>

        @if ($selectedCase)
            @if ($sourceChanged)
                <flux:callout
                    color="amber"
                    icon="file-minus-corner"
                    heading="{{ __('Source file changed') }}"
                    text="{{ __('This source file has changed since capture. Refresh the scan evidence before saving a decision.') }}"
                />
            @endif
            <flux:callout
                color="green"
                icon="file-plus-corner"
                heading="{{ __('translation-workbench.source.source_path') }}"
            >
                <flux:callout.text class="break-all">
                    <code>{{ $selectedCase['source_path'] }}:{{ $selectedCase['source_line'] }}</code>
                </flux:callout.text>
            </flux:callout>

            <flux:callout
                color="sky"
                icon="code-xml"
                heading="{{ __('Source expression') }}"
            >
                <flux:textarea
                    class="min-h-12"
                    rows="3"
                    readonly
                >{{ $selectedCase['raw_expression'] }}</flux:textarea>
            </flux:callout>

            <div class="grid auto-rows-fr items-stretch gap-3 sm:grid-cols-2">
                <flux:callout
                    class="**:data-[slot=content]:justify-start min-w-0"
                    color="teal"
                    icon="diagram-flow-vertical"
                >
                    <flux:field>
                        <flux:label>
                            <flux:callout.text>{{ __('ui.table.headers.decision') }}</flux:callout.text>
                        </flux:label>
                        <flux:select
                            variant="listbox"
                            wire:model.live="decision"
                            :invalid="$errors->has('decision')"
                            :placeholder="__('translation-workbench.decision.choose_a_decision')"
                        >
                            <flux:select.option value="translate">{{ __('Translate — translation work required') }}
                            </flux:select.option>
                            <flux:select.option value="database_value">
                                {{ __('DatabaseValue — display unchanged, review complete') }}</flux:select.option>
                        </flux:select>
                        <flux:callout.text>
                            {{ __('Choose Translate if the values still need translation. Choose DatabaseValue if the values should be displayed as stored.') }}
                        </flux:callout.text>
                        @if (isset($decisions[$selected]))
                            <flux:callout.text>{{ __('Last decision') }}: {{ $decisions[$selected]['occurred_at'] }} ·
                                {{ __('ui.user.user-id') }} {{ $decisions[$selected]['actor_id'] }}</flux:callout.text>
                        @endif
                    </flux:field>
                </flux:callout>

                @include('translation-workbench::livewire.translation-workbench.shared.reason-select', [
                    'reasonField' => 'reason',
                    'reasonLabel' => __('ui.table.header.reason'),
                    'reasonCalloutClass' => 'min-w-0 **:data-[slot=content]:justify-start',
                ])
            </div>

            <div class="flex w-full justify-end">
                <flux:button.group
                    class="data-[ready=true]:[--color-accent-foreground:var(--color-white)] data-[ready=true]:[--color-accent:var(--color-green-600)]"
                    :data-source-changed="$sourceChanged ? 'true' : 'false'"
                    x-data
                    x-bind:data-ready="$el.dataset.sourceChanged !== 'true' && ['translate', 'database_value'].includes($wire
                        .decision) && $wire.reason.trim() !== ''"
                >
                    <flux:button
                        variant="primary"
                        square
                        wire:click="save"
                        :disabled="$sourceChanged"
                    >
                        <flux:icon.save class="size-6" />
                    </flux:button>
                    <flux:button
                        variant="primary"
                        wire:click="save"
                        :disabled="$sourceChanged"
                    >{{ __('ui.button.save.save_decision') }}</flux:button>
                </flux:button.group>
            </div>
        @endif
    </div>
</flux:modal>
