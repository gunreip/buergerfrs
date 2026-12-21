<x-translation-workbench::ui.common.filter-bar>
    <x-slot name="findingId">
        <flux:field class="min-w-0">
            <x-translation-workbench::ui.common.filter-label
                :heading="__('translation-workbench.finding.finding_id')"
                :text="$showsManualSourceDecisions
                    ? __('Find an open issue or a saved decision by its finding ID or related finding ID.')
                    : ($resolvedSourceIssues ? __('Find a resolved issue by its original or successor finding ID.') : __('Find the issue for this finding or a replacement it blocks.'))"
            />
            <flux:input.group>
                <flux:input.group.prefix>
                    <flux:icon.search />
                </flux:input.group.prefix>
                <flux:input
                    clearable
                    copyable
                    inputmode="numeric"
                    wire:model.live.debounce.300ms="sourceIssueFilters.finding"
                    :placeholder="__('translation-workbench.finding.finding_id')"
                />
            </flux:input.group>
        </flux:field>
    </x-slot>

    <x-slot name="keyId">
        <flux:field class="min-w-0">
            <x-translation-workbench::ui.common.filter-label
                :heading="$resolvedSourceIssues || $showsManualSourceDecisions ? __('translation-workbench.key.key_id') : __('Blocked key ID')"
                :text="$showsManualSourceDecisions
                    ? __('Show open issues and saved decisions for this translation key.')
                    : ($resolvedSourceIssues ? __('Show resolved issues for this translation key.') : __('Show issues blocking replacements for this translation key.'))"
            />
            <flux:input.group>
                <flux:input.group.prefix>
                    <flux:icon.search />
                </flux:input.group.prefix>
                <flux:input
                    clearable
                    copyable
                    inputmode="numeric"
                    wire:model.live.debounce.300ms="sourceIssueFilters.key"
                    :placeholder="$resolvedSourceIssues || $showsManualSourceDecisions ? __('translation-workbench.key.key_id') : __('Blocked key ID')"
                />
            </flux:input.group>
        </flux:field>
    </x-slot>

    <x-slot name="search">
        <flux:field class="min-w-0">
            <x-translation-workbench::ui.common.filter-label
                :heading="__('Source path or expression')"
                :text="__(
                    'Search the captured expression or source file path. Use Match case or Whole word to narrow the matches.',
                )"
            />
            <flux:input.group>
                <flux:input.group.prefix>
                    <flux:icon.eye size="5" />
                </flux:input.group.prefix>
                <x-translation-workbench::ui.common.search-input
                    wire:model.live.debounce.300ms="sourceIssueSearch"
                    :case-sensitive="$textSearchOptions['sourceIssueSearch']['case'] ?? false"
                    :whole-word="$textSearchOptions['sourceIssueSearch']['word'] ?? false"
                    case-action="toggleTextSearchOption('sourceIssueSearch', 'case')"
                    word-action="toggleTextSearchOption('sourceIssueSearch', 'word')"
                />
            </flux:input.group>
        </flux:field>
    </x-slot>

    <x-slot name="context">
        @unless ($resolvedSourceIssues)
        <flux:field>
            <x-translation-workbench::ui.common.filter-label
                :heading="__('Source observation')"
                :text="__('Show findings with the selected observation. A finding can have several observations.')"
            />
            <flux:select
                variant="listbox"
                options:class="min-w-96"
                wire:model.live="sourceIssueFilters.observation"
            >
                @foreach (['' => __('All observations'), ...$observationLabels] as $value => $label)
                    <flux:select.option :value="$value">
                        {{ $label }} ({{ number_format($sourceIssueObservationCounts[$value] ?? 0) }})
                    </flux:select.option>
                @endforeach
            </flux:select>
        </flux:field>
        @endunless
    </x-slot>

    <x-slot name="toggles">
        <flux:field>
            <flux:label>{{ __('ui.state.status') }}</flux:label>
            <flux:select variant="listbox" options:class="min-w-36" wire:model.live="sourceIssueFilters.status">
                <flux:select.option value="open">{{ __('translation-workbench.buttons.open') }}</flux:select.option>
                <flux:select.option value="open-with-manual-decisions">{{ __('Open + manually decided') }}</flux:select.option>
                <flux:select.option value="resolved">{{ __('Resolved') }}</flux:select.option>
            </flux:select>
        </flux:field>
    </x-slot>

    <x-slot name="perPage">
        <div class="flex min-w-0 items-end justify-end">
            <flux:input.group>
                <x-translation-workbench::ui.common.per-page-prefix />
                <flux:select
                    class="w-32"
                    :aria-label="__('translation-workbench.page.per_page')"
                    variant="listbox"
                    options:class="min-w-48"
                    wire:model.live="sourceIssueFilters.perPage"
                >
                    @foreach ([10, 25, 50, 100] as $size)
                        <flux:select.option
                            :value="$size"
                            icon="list"
                        >
                            {{ $size }}
                        </flux:select.option>
                    @endforeach
                </flux:select>
            </flux:input.group>
        </div>
    </x-slot>
</x-translation-workbench::ui.common.filter-bar>
