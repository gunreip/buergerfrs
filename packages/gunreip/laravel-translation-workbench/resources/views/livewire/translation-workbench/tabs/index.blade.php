@php
    /** @var \Gunreip\TranslationWorkbench\Livewire\TranslationWorkbench $this */
@endphp

<flux:tab.group
    class="relative min-w-0 max-w-full"
    id="workbench-task-tabs"
    x-on:workbench-source-usage-saved.window="$wire.$refresh()"
    findable
>
    {{-- Tabs --}}
    <flux:tabs
        wire:model.live="tab"
        scrollable
    >
        {{-- Tab Findings --}}
        <flux:tooltip>
            <flux:tab
                class="hover:cursor-pointer"
                name="findings"
            >
                <flux:icon.eye class="size-5" />
                {{ __('translation-workbench.tabs.findings') }}
                <flux:badge
                    class="ml-0.5"
                    size="sm"
                    rounded
                    inset
                >
                    <x-ui.number :value="$tabCounts['findings'] ?? null" />
                </flux:badge>
            </flux:tab>
            <x-translation-workbench::ui.common.tooltip-content
                :heading="__('translation-workbench.tabs.findings')"
                :text="__(
                    'Browse captured source occurrences, inspect their context and assign translation keys. Shared findings can use the same key and translations.',
                )"
            />
        </flux:tooltip>
        {{-- Tab In Progress --}}
        <flux:tooltip>
            <flux:tab
                class="hover:cursor-pointer"
                name="in-progress"
            >
                <flux:icon.metronome class="size-5" />
                {{ __('translation-workbench.tabs.in_progress') }}
                <flux:badge
                    class="ml-0.5"
                    size="sm"
                    rounded
                    inset
                >
                    <x-ui.number :value="$tabCounts['in-progress'] ?? null" />
                </flux:badge>
            </flux:tab>
            <x-translation-workbench::ui.common.tooltip-content
                :heading="__('translation-workbench.tabs.in_progress')"
                :text="__(
                    'Resume manually started work. Shared keys appear once; scanner activity does not change the order of your last edits.',
                )"
            />
        </flux:tooltip>
        {{-- Tab Translations --}}
        <flux:tooltip>
            <flux:tab
                class="hover:cursor-pointer"
                name="translations"
            >
                <flux:icon.language class="size-5" />
                {{ __('translation-workbench.tabs.translations') }}
                <flux:badge
                    class="ml-0.5"
                    size="sm"
                    rounded
                    inset
                >
                    <x-ui.number :value="$tabCounts['translations'] ?? null" />
                </flux:badge>
            </flux:tab>
            <x-translation-workbench::ui.common.tooltip-content
                :heading="__('translation-workbench.tabs.translations')"
                :text="__(
                    'View assigned translation keys and their saved language revisions. Edit translation values, save drafts and submit saved drafts for review.',
                )"
            />
        </flux:tooltip>
        {{-- Tab Review --}}
        <flux:tooltip>
            <flux:tab
                class="hover:cursor-pointer"
                name="review"
            >
                <flux:icon.eye-dashed class="size-5" />
                {{ __('translation-workbench.tabs.review') }}
                <flux:badge
                    class="ml-0.5"
                    size="sm"
                    rounded
                    inset
                >
                    <x-ui.number :value="$tabCounts['review'] ?? null" />
                </flux:badge>
            </flux:tab>
            <x-translation-workbench::ui.common.tooltip-content
                :heading="__('translation-workbench.tabs.review')"
                :text="__(
                    'Check submitted translation revisions and approve them for publication or return them for changes. Approval does not write language files.',
                )"
            />
        </flux:tooltip>
        {{-- Tab Publication --}}
        <flux:tooltip>
            <flux:tab
                class="hover:cursor-pointer"
                name="publication"
            >
                <flux:icon.book-open class="size-5" />
                {{ __('translation-workbench.tabs.publication') }}
                <flux:badge
                    class="ml-0.5"
                    size="sm"
                    rounded
                    inset
                >
                    <x-ui.number :value="$tabCounts['publication'] ?? null" />
                </flux:badge>
            </flux:tab>
            <x-translation-workbench::ui.common.tooltip-content
                :heading="__('translation-workbench.tabs.publication')"
                :text="__(
                    'Prepare publication of approved language revisions, individually or together. Inspect the file preview before confirming writes to the language files.',
                )"
            />
        </flux:tooltip>
        {{-- Tab Published --}}
        <flux:tooltip>
            <flux:tab
                class="hover:cursor-pointer"
                name="published"
            >
                <flux:icon.check-check class="size-5" />
                {{ __('translation-workbench.tabs.published') }}
                <flux:badge
                    class="ml-0.5"
                    size="sm"
                    rounded
                    inset
                >
                    <x-ui.number :value="$tabCounts['published'] ?? null" />
                </flux:badge>
            </flux:tab>
            <x-translation-workbench::ui.common.tooltip-content
                :heading="__('translation-workbench.tabs.published')"
                :text="__(
                    'Inspect published translations, their language revisions and publication results. Publication of language files is separate from replacement of calls in source code.',
                )"
            />
        </flux:tooltip>
        {{-- Tab Source replacement --}}
        <flux:tooltip>
            <flux:tab
                class="hover:cursor-pointer"
                name="source-replacement"
            >
                <flux:icon.replace-all class="size-5" />
                {{ __('translation-workbench.source.source_replacement') }}
                <flux:badge
                    class="ml-0.5"
                    size="sm"
                    rounded
                    inset
                >
                    <x-ui.number :value="$tabCounts['source-replacement'] ?? null" />
                </flux:badge>
            </flux:tab>
            <x-translation-workbench::ui.common.tooltip-content
                :heading="__('translation-workbench.source.source_replacement')"
                :text="__(
                    'Check current source occurrences for published keys and compare planned replacements. Resolve source discrepancies before preparing and confirming source changes.',
                )"
            />
        </flux:tooltip>
        {{-- Tab Source issues --}}
        @php
            $sourceIssueCount = $sourceIssues?->total() ?? ($tabCounts['source-issues'] ?? null);
        @endphp
        <flux:tooltip>
            <flux:tab
                class="hover:cursor-pointer"
                name="source-issues"
            >
                <flux:icon.exclamation-triangle class="size-5" />
                {{ __('translation-workbench.tabs.source_issues') }}
                <flux:badge
                    class="ml-0.5"
                    size="sm"
                    :color="$sourceIssueCount > 0 ? 'red' : null"
                    rounded
                    inset
                >
                    <x-ui.number :value="$sourceIssueCount" />
                </flux:badge>
            </flux:tab>
            <x-translation-workbench::ui.common.tooltip-content
                :heading="__('translation-workbench.tabs.source_issues')"
                :text="__(
                    'Each case identifies the unresolved finding and the source replacements waiting for it.',
                )"
            />
        </flux:tooltip>
        <flux:tooltip>
            <flux:tab
                class="hover:cursor-pointer"
                name="completed"
            >
                <flux:icon.check-check class="size-5" />
                {{ __('translation-workbench.tabs.completed') }}
                <flux:badge
                    class="ml-0.5"
                    size="sm"
                    rounded
                    inset
                >
                    <x-ui.number :value="$tabCounts['completed'] ?? null" />
                </flux:badge>
            </flux:tab>
            <x-translation-workbench::ui.common.tooltip-content
                :heading="__('translation-workbench.tabs.completed')"
                :text="__(
                    'Published translations whose assigned key is confirmed in the current source by a scan.',
                )"
            />
        </flux:tooltip>
        {{-- Tab Source usage decisions --}}
        <flux:tooltip>
            <flux:tab
                class="hover:cursor-pointer"
                name="source-usage"
            >
                <flux:icon.monitor-activity class="size-5" />
                {{ __('translation-workbench.tabs.source_usage_decisions') }}
                <flux:badge
                    class="ml-0.5"
                    size="sm"
                    rounded
                    inset
                >
                    <x-ui.number :value="$tabCounts['source-usage'] ?? null" />
                </flux:badge>
            </flux:tab>
            <x-translation-workbench::ui.common.tooltip-content
                :heading="__('translation-workbench.tabs.source_usage_decisions')"
                :text="__(
                    'Classify source expressions that require a usage decision, including database values and dynamic expressions. Inspect observed values and record how each source should be handled.',
                )"
            />
        </flux:tooltip>
        {{-- Tab Translation files --}}
        <flux:tooltip>
            <flux:tab
                class="hover:cursor-pointer"
                name="translation-files"
            >
                <flux:icon.globe-check class="size-5" />
                {{ __('translation-workbench.tabs.translation_files') }}
            </flux:tab>
            <x-translation-workbench::ui.common.tooltip-content
                :heading="__('translation-workbench.tabs.translation_files')"
                :text="__(
                    'Inspect existing language files, allowed translation groups and keys requiring migration.',
                )"
            />
        </flux:tooltip>
    </flux:tabs>

    <flux:tab.panel name="findings">
        @if ($this->tab === 'findings')
            @include('translation-workbench::livewire.translation-workbench.tabs.findings.index')
        @endif
    </flux:tab.panel>

    <flux:tab.panel name="in-progress">
        @if ($this->tab === 'in-progress')
            @include('translation-workbench::livewire.translation-workbench.tabs.in-progress.index')
        @endif
    </flux:tab.panel>

    <flux:tab.panel name="translations">
        @if ($this->tab === 'translations')
            @include('translation-workbench::livewire.translation-workbench.tabs.translations.index')
        @endif
    </flux:tab.panel>

    <flux:tab.panel name="review">
        @if ($this->tab === 'review')
            @include('translation-workbench::livewire.translation-workbench.tabs.review.index')
        @endif
    </flux:tab.panel>

    <flux:tab.panel name="publication">
        @if ($this->tab === 'publication')
            @include('translation-workbench::livewire.translation-workbench.tabs.publication.index')
        @endif
    </flux:tab.panel>

    <flux:tab.panel name="published">
        @if ($this->tab === 'published')
            @include('translation-workbench::livewire.translation-workbench.tabs.published.index')
        @endif
    </flux:tab.panel>

    <flux:tab.panel name="source-replacement">
        @if ($this->tab === 'source-replacement')
            @include('translation-workbench::livewire.translation-workbench.tabs.source-replacement.index')
        @endif
    </flux:tab.panel>

    <flux:tab.panel name="source-issues">
        @if ($this->tab === 'source-issues')
            @include('translation-workbench::livewire.translation-workbench.tabs.source-issues.index')
        @endif
    </flux:tab.panel>

    <flux:tab.panel name="completed">
        @if ($this->tab === 'completed')
            @include('translation-workbench::livewire.translation-workbench.tabs.completed.index')
        @endif
    </flux:tab.panel>

    <flux:tab.panel name="source-usage">
        @if ($this->tab === 'source-usage')
            @include('translation-workbench::livewire.translation-workbench.tabs.source-usage.index')
        @endif
    </flux:tab.panel>
    <flux:tab.panel name="translation-files">
        @if ($this->tab === 'translation-files')
            @include('translation-workbench::livewire.translation-workbench.tabs.translation-files.index')
        @endif
    </flux:tab.panel>
</flux:tab.group>
