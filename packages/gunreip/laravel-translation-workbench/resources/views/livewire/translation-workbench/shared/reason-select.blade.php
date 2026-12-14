<flux:callout
    :class="$reasonCalloutClass ?? 'mb-2 mt-4'"
    icon="gavel"
    color="amber"
>

    <flux:field>
        @isset($reasonLocaleField)
            <div class="flex items-center justify-between gap-3">
                <flux:label>
                    <flux:callout.text>
                        {{ $reasonLabel }}
                    </flux:callout.text>
                </flux:label>
                <x-translation-workbench::ui.common.input-language-selector
                    class="shrink-0"
                    wire:model.live="{{ $reasonLocaleField }}"
                    :target="$this->reasonTargetLocale()"
                    :countries="$translationFlagCountries ?? []"
                    :focus="$reasonSearchId ?? null"
                />
            </div>
        @else
            <flux:label>
                <flux:callout.text>
                    {{ $reasonLabel }}
                </flux:callout.text>
            </flux:label>
        @endisset
        <flux:input.group>
            <flux:input.group.prefix>
                <flux:icon.list />
            </flux:input.group.prefix>
            <flux:select
                variant="listbox"
                searchable
                clearable
                wire:model.live="{{ $reasonField }}"
                :invalid="$errors->has($reasonField)"
                :disabled="$reasonDisabled ?? false"
                x-data="{ reasonSearch: '' }"
                :placeholder="__('Choose a reason')"
            >
                <x-slot name="search">
                    <flux:select.search
                        x-model="reasonSearch"
                        :id="$reasonSearchId ?? null"
                        :lang="$reasonInputLocale ?? null"
                        :spellcheck="isset($reasonInputLocale) ? 'true' : null"
                        wire:key="reason-search-{{ $reasonField }}-{{ $reasonInputLocale ?? 'default' }}"
                    />
                </x-slot>
                <flux:select.option.create
                    wire:click="openWorkflowReason({{ \Illuminate\Support\Js::from($reasonField) }}, reasonSearch)"
                    wire:target="openWorkflowReason"
                >
                    {{ __('translation-workbench.reason.create_a_reason') }}
                </flux:select.option.create>
                @foreach ($this->workflowReasonOptions($reasonField) as $reasonOption)
                    <flux:select.option :value="$reasonOption">
                        <span class="wrap-break-word whitespace-normal">{{ $reasonOption }}</span>
                    </flux:select.option>
                @endforeach
            </flux:select>
        </flux:input.group>

        <flux:callout.text>
            {{ $reasonHint ?? __('This decision is recorded with your user and reason. It does not write language files or source code.') }}
        </flux:callout.text>

        @if ($reasonField === 'sourcePositionReason')
            <flux:field
                class="hover:cursor-pointer"
                variant="inline"
            >
                <flux:checkbox
                    wire:model.live="sourcePositionConfirmed"
                    :disabled="$confirmationDisabled"
                    :invalid="$errors->has('sourcePositionConfirmed')"
                />
                <flux:label>
                    <flux:callout.text>
                        {{ __('I checked the context. This is the same occurrence at a new position, or a confirmed removal rather than a move, rename or temporary access problem.') }}
                    </flux:callout.text>
                </flux:label>

            </flux:field>
        @endif

    </flux:field>
</flux:callout>
