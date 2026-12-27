@php
    /** @var \Gunreip\TranslationWorkbench\Livewire\TranslationWorkbench $this */
@endphp

<flux:tab.group
    class="relative min-w-0 max-w-full"
    id="workbench-task-tabs"
    data-number-locale="{{ str_replace('_', '-', app()->getLocale()) }}"
    x-data="{
        tabCounts: null,
        pendingTabCountRefreshes: 0,
        init() {
            const root = this.$el;
            this.stopTrackingTabCounts = Livewire.interceptAction(({ action, onFinish }) => {
                if (action.name !== 'refreshCounts' || action.metadata?.type === 'poll' || action.isCancelled()
                    || !root.contains(action.component.el) || !action.component.el.hasAttribute('data-workbench-tab-counters')) return;
                this.pendingTabCountRefreshes++;
                onFinish(() => this.pendingTabCountRefreshes--);
            });
        },
        destroy() {
            this.stopTrackingTabCounts?.();
        },
        formatTabCount(name) {
            const count = this.tabCount(name);

            return count == null ? '—' : new Intl.NumberFormat(this.$root.dataset.numberLocale).format(count);
        },
        tabCountsReady(name) {
            return this.pendingTabCountRefreshes === 0 && this.tabCounts !== null && this.tabCounts.testToken === this.$wire.testToken &&
                (name !== 'in-progress' || this.tabCounts.onlyMine === (this.$wire.workOnlyMine === '1'));
        },
        tabCount(name) {
            if (!this.tabCountsReady(name)) return null;

            return this.tabCounts.counts[name] ?? null;
        },
        tabCountColor(name) {
            if (name === 'translation-files') {
                if (this.tabCount('translation-files-discrepancy') > 0) return 'red';
                if (this.tabCount('translation-files-warning') > 0) return 'amber';
            }
            if (name === 'source-issues' && this.tabCount(name) > 0) return 'red';

            return 'default';
        }
    }"
    x-on:workbench-tab-counts-updated="tabCounts = $event.detail"
    x-on:workbench-source-usage-saved.window="$wire.$refresh()"
    findable
>
    {{-- Tabs --}}
    <flux:tabs
        wire:model.live="tab"
        scrollable
        scrollable:scrollbar="hide"
    >
        {{-- Tab Findings --}}
        <flux:tooltip>
            <flux:tab
                class="hover:cursor-pointer"
                name="findings"
            >
                <flux:icon.eye class="size-5" />
                {{ __('translation-workbench.tabs.findings') }}
                @include('translation-workbench::livewire.translation-workbench.tabs.counter', [
                    'counter' => 'findings',
                    'pageCount' => $sourceArea !== 'all' ? $rows?->total() : null,
                    'pageCountColor' => 'cyan',
                ])
            </flux:tab>
            <x-translation-workbench::ui.common.tooltip-content
                :heading="__('translation-workbench.tabs.findings')"
                :text="__(
                    'translation-workbench.literal.browse_captured_source_occurrences_inspect_their_context_and_assign_translation_keys',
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
                @include('translation-workbench::livewire.translation-workbench.tabs.counter', [
                    'counter' => 'in-progress',
                ])
            </flux:tab>
            <x-translation-workbench::ui.common.tooltip-content
                :heading="__('translation-workbench.tabs.in_progress')"
                :text="__(
                    'buergerfrs.literal.resume_manually_started_work_shared_keys_appear_once_scanner_activity_does_not_change',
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
                @include('translation-workbench::livewire.translation-workbench.tabs.counter', [
                    'counter' => 'translations',
                ])
            </flux:tab>
            <x-translation-workbench::ui.common.tooltip-content
                :heading="__('translation-workbench.tabs.translations')"
                :text="__(
                    'buergerfrs.literal.view_assigned_translation_keys_and_their_saved_language_revisions_edit_translation_va',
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
                @include('translation-workbench::livewire.translation-workbench.tabs.counter', [
                    'counter' => 'review',
                ])
            </flux:tab>
            <x-translation-workbench::ui.common.tooltip-content
                :heading="__('translation-workbench.tabs.review')"
                :text="__(
                    'translation-workbench.literal.check_submitted_translation_revisions_and_approve_them_for_publication_or_return_them',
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
                @include('translation-workbench::livewire.translation-workbench.tabs.counter', [
                    'counter' => 'publication',
                ])
            </flux:tab>
            <x-translation-workbench::ui.common.tooltip-content
                :heading="__('translation-workbench.tabs.publication')"
                :text="__(
                    'translation-workbench.literal.prepare_publication_of_approved_language_revisions_individually_or_together_inspect_t',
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
                @include('translation-workbench::livewire.translation-workbench.tabs.counter', [
                    'counter' => 'published',
                ])
            </flux:tab>
            <x-translation-workbench::ui.common.tooltip-content
                :heading="__('translation-workbench.tabs.published')"
                :text="__(
                    'translation-workbench.literal.inspect_published_translations_their_language_revisions_and_publication_results_publi',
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
                @include('translation-workbench::livewire.translation-workbench.tabs.counter', [
                    'counter' => 'source-replacement',
                ])
            </flux:tab>
            <x-translation-workbench::ui.common.tooltip-content
                :heading="__('translation-workbench.source.source_replacement')"
                :text="__(
                    'translation-workbench.literal.check_current_source_occurrences_for_published_keys_and_compare_planned_replacements',
                )"
            />
        </flux:tooltip>
        {{-- Tab Source issues --}}
        <flux:tooltip>
            <flux:tab
                class="hover:cursor-pointer"
                name="source-issues"
            >
                <flux:icon.exclamation-triangle class="size-5" />
                {{ __('translation-workbench.tabs.source_issues') }}
                @include('translation-workbench::livewire.translation-workbench.tabs.counter', [
                    'counter' => 'source-issues',
                    'pageCount' => $sourceIssues?->total(),
                    'pageCountColor' => $resolvedSourceIssues || ($showsManualSourceDecisions && $openSourceIssueTotal === 0) ? 'green' : 'red',
                ])
            </flux:tab>
            <x-translation-workbench::ui.common.tooltip-content
                :heading="__('translation-workbench.tabs.source_issues')"
                :text="__(
                    'translation-workbench.literal.each_case_identifies_the_unresolved_finding_and_the_source_replacements_waiting_for_it',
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
                @include('translation-workbench::livewire.translation-workbench.tabs.counter', [
                    'counter' => 'completed',
                ])
            </flux:tab>
            <x-translation-workbench::ui.common.tooltip-content
                :heading="__('translation-workbench.tabs.completed')"
                :text="__(
                    'translation-workbench.literal.published_translations_whose_assigned_key_is_confirmed_in_the_current_source_by_a_scan',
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
                @include('translation-workbench::livewire.translation-workbench.tabs.counter', [
                    'counter' => 'source-usage',
                ])
            </flux:tab>
            <x-translation-workbench::ui.common.tooltip-content
                :heading="__('translation-workbench.tabs.source_usage_decisions')"
                :text="__(
                    'translation-workbench.literal.classify_source_expressions_that_require_a_usage_decision_including_database_values_a',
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
                @include('translation-workbench::livewire.translation-workbench.tabs.counter', [
                    'counter' => 'translation-files',
                ])
            </flux:tab>
            <x-translation-workbench::ui.common.tooltip-content
                :heading="__('translation-workbench.tabs.translation_files')"
                :text="[
                    __(
                        'translation-workbench.files.inspect_existing_language_files_allowed_translation_groups_and_keys_requiring_migration',
                    ),
                    __(
                        'translation-workbench.literal.an_amber_badge_counts_project_files_requiring_attention_otherwise_the_badge_counts_al',
                    ),
                ]"
            />
        </flux:tooltip>
    </flux:tabs>

    <livewire:translation-workbench.tab-counters
        :target="$tabCountTarget"
        :only-mine="$this->workOnlyMine === '1'"
        :test-token="$this->testToken"
        :key="'tab-counters-' . $tabCountTarget . '-' . $this->workOnlyMine . '-' . $this->testToken"
    />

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
            <flux:tab.group>
                <flux:tabs
                    wire:model.live="translationFilesSection"
                    scrollable
                >
                    <flux:tooltip>
                        <flux:tab
                            name="project"
                            icon="projector"
                        >{{ __('translation-workbench.translation.project_translation_files') }}</flux:tab>
                        <x-translation-workbench::ui.common.tooltip-content
                            :heading="__('translation-workbench.translation.project_translation_files')"
                            :text="__('Browse the project language files and check their translation keys and source usage.')"
                        />
                    </flux:tooltip>
                    <flux:tooltip>
                        <flux:tab
                            name="archive"
                            icon="package-plus"
                        >{{ __('admin.translation_list.filter.archive') }}</flux:tab>
                        <x-translation-workbench::ui.common.tooltip-content
                            :heading="__('admin.translation_list.filter.archive')"
                            :text="__('Inspect removed language files and translation keys, and compare verified backups with the current files.')"
                        />
                    </flux:tooltip>
                    @foreach ($packageTranslationGroups as $section => $package)
                        <flux:tooltip>
                            <flux:tab
                                :name="$section"
                                icon="blocks"
                            >{{ $package['name'] }}</flux:tab>
                            <x-translation-workbench::ui.common.tooltip-content
                                :heading="$package['name']"
                                :text="__('Browse the language files registered by this package and inspect their local overrides.')"
                            />
                        </flux:tooltip>
                    @endforeach
                </flux:tabs>
                <flux:tab.panel name="project">
                    @if ($translationFileData !== null)
                        @include('translation-workbench::livewire.translation-workbench.tabs.translation-files.index')
                    @endif
                </flux:tab.panel>
                <flux:tab.panel name="archive">
                    @if ($translationFilesSection === 'archive')
                        <livewire:translation-workbench.language-file-archive
                            :test-token="$this->testToken"
                            :key="'language-file-archive-' . $this->testToken"
                        />
                    @endif
                </flux:tab.panel>
                @foreach ($packageTranslationGroups as $section => $package)
                    <flux:tab.panel
                        :name="$section"
                        wire:key="translation-files-{{ $section }}"
                    >
                        @if ($translationFilesSection === $section)
                            <livewire:translation-workbench.package-translations
                                :section="$section"
                                :key="$section"
                            />
                        @endif
                    </flux:tab.panel>
                @endforeach
            </flux:tab.group>
        @endif
    </flux:tab.panel>
</flux:tab.group>
