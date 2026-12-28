<flux:modal
    class="w-full max-w-6xl"
    name="workbench-short-track"
    wire:model.live="shortTrackOpen"
    :dismissible="false"
>
    @php
        $keyRoots = \Gunreip\TranslationWorkbench\Generation\TranslationKeySegments::configured()->options([]);
        // Keep the key shape from the server validator, without the PCRE delimiters and D modifier.
        $keyPattern = substr(\Gunreip\TranslationWorkbench\Generation\TranslationKeyInput::PATTERN, 2, -2);
        $assignmentKeyPattern = '^(?=.{1,255}$)(?=(?:' . implode('|', $keyRoots) . ')\.)' . $keyPattern;
        $loadingTranslation = __('translation-workbench.translation.loading_translation');
    @endphp
    <x-translation-workbench::ui.common.modal-loading
        :labels="[
            'assignmentKey' => $loadingTranslation,
            'appendShortTrackSuggestedSegment' => $loadingTranslation,
            'createTranslationKey' => $loadingTranslation,
            'saveShortTrack' => __('Saving assignment and draft …'),
        ]"
        :property-patterns="['assignmentKey' => $assignmentKeyPattern]"
    />
    @if ($shortTrackOpen && $shortTrackEditorFields !== [])
        @php
            $plan = $shortTrackPlan;
            $preview = $plan['preview'] ?? [];
            $usesExistingKey = $plan !== [] && $plan['selection']['key'] !== null;
            $hasTargetTranslation =
                $plan !== [] &&
                !$usesExistingKey &&
                filled($shortTrackValue) &&
                ($shortTrackTargetEdited || $preview['target'] !== null);
            $confirmation = $shortTrackConfirmation;
            $finding = $context['finding'];
            $sourceText = $preview['source'] ?? ($finding['raw_literal'] ?? ($finding['suggested_literal'] ?? ''));
            $targetLocale = $plan['locale'] ?? $this->reasonTargetLocale();
            $suggestedKey = $finding['suggested_key'] ?? '';
            $suggestedLeaf = \Gunreip\TranslationWorkbench\Generation\TranslationKeyInput::suggestedLeaf($finding);
            $currentKey = $finding['key_id']
                ? (($finding['namespace'] ?? '') !== '' ? $finding['namespace'] . '::' : '') . $finding['full_name']
                : null;
        @endphp
        <div class="space-y-4">
            <flux:heading size="xl">
                {{ __('Short track') }}
                <flux:icon.dot class="size-4" />#{{ $selected }}
            </flux:heading>

            <flux:callout
                color="sky"
                icon="information-circle"
                :heading="__('ui.title.overview')"
            >
                <x-translation-workbench::ui.common.details>
                    <x-translation-workbench::ui.common.details.item :label="__('Captured source expression')">
                        <x-translation-workbench::ui.common.text-preview
                            mono
                            :text="$finding['raw_expression']"
                            side="center"
                            :heading="__('Captured source expression')"
                        />
                    </x-translation-workbench::ui.common.details.item>
                    <x-translation-workbench::ui.common.details.item :label="__('Current key')">
                        @if ($currentKey === null)
                            <flux:callout.text>
                                {{ __('translation-workbench.assigned.not_assigned') }}
                            </flux:callout.text>
                        @else
                            <x-translation-workbench::ui.common.text-preview
                                mono
                                :text="$currentKey"
                                side="center"
                                :heading="__('Current key')"
                            />
                        @endif
                    </x-translation-workbench::ui.common.details.item>
                    <x-translation-workbench::ui.common.details.item :label="__('translation-workbench.key.suggested_key')">
                        @if ($suggestedKey === '')
                            <flux:callout.text>
                                {{ __('No suggested key') }}
                            </flux:callout.text>
                        @else
                            <x-translation-workbench::ui.common.text-preview
                                mono
                                :text="$suggestedKey"
                                side="center"
                                :heading="__('translation-workbench.key.suggested_key')"
                            />
                        @endif
                    </x-translation-workbench::ui.common.details.item>
                </x-translation-workbench::ui.common.details>
            </flux:callout>

            @if ($confirmation === [])
                <flux:callout
                    color="blue"
                    icon="key"
                    :heading="__('Translation key assignment')"
                >
                    <flux:field>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <flux:label>
                                <flux:callout.heading>
                                    {{ __('translation-workbench.translation.translation_key') }}
                                </flux:callout.heading>
                            </flux:label>
                            <flux:button.group>
                                <flux:button
                                    type="button"
                                    size="xs"
                                    variant="filled"
                                    color="sky"
                                    square
                                    :disabled="$suggestedLeaf === ''"
                                    wire:click="appendShortTrackSuggestedSegment"
                                    wire:loading.attr="disabled"
                                    wire:target="appendShortTrackSuggestedSegment"
                                >
                                    <flux:icon.copy class="size-4" />
                                </flux:button>
                                <flux:button
                                    type="button"
                                    size="xs"
                                    variant="filled"
                                    color="sky"
                                    :disabled="$suggestedLeaf === ''"
                                    wire:click="appendShortTrackSuggestedSegment"
                                    wire:loading.attr="disabled"
                                    wire:target="appendShortTrackSuggestedSegment"
                                >
                                    {{ __('translation-workbench.segment.copy_last_segment') }}
                                </flux:button>
                            </flux:button.group>
                        </div>
                        @include(
                            'translation-workbench::livewire.translation-workbench.shared.key-segment-selector',
                            [
                                'keySelectPlaceholder' => __(
                                    'translation-workbench.translation.choose_a_translation_key'),
                                'directAssignmentKeyPattern' => $assignmentKeyPattern,
                                'keySearchHint' => __(
                                    'translation-workbench.characters.type_at_least_two_characters_in_the_current_key_segment_to_search'),
                            ]
                        )
                        @php
                            $assignmentFeedback = $this->shortTrackAssignmentFeedback();
                        @endphp

                        <x-translation-workbench::ui.common.details role="status">
                            <x-translation-workbench::ui.common.details.item
                                :item="$assignmentFeedback['reason'] !== null
                                    ? trim($assignmentKey)
                                    : __('No valid translation key selected.')"
                                :label="__('translation-workbench.translation.translation_key')"
                            />
                            <x-translation-workbench::ui.common.details.item
                                class="min-h-10"
                                :item="$assignmentFeedback['reason'] ?? $assignmentFeedback['hint']"
                                :label="__('ui.table.header.reason')"
                            />
                        </x-translation-workbench::ui.common.details>
                    </flux:field>
                </flux:callout>

                <form
                    class="space-y-4"
                    wire:key="short-track-translation"
                    wire:submit="reviewShortTrack"
                >
                    @if ($plan !== [])
                        @php
                            $candidates = $this->shortTrackCandidates;
                        @endphp
                        @if ($candidates->total() > 0)
                            <flux:callout
                                color="red"
                                icon="list-bullet"
                                :heading="__('Additional findings')"
                            >
                                <flux:callout.text>
                                    {{ __('Select the open findings that should use this translation key.') }}
                                </flux:callout.text>
                                @php
                                    $candidateCount = $candidates->total();
                                    $selectedCount = $this->shortTrackSelectedCandidateCount();
                                    $allCandidatesSelected = $selectedCount === $candidateCount;
                                @endphp
                                <flux:checkbox.group>
                                    {{-- Table Additional Findings --}}
                                    <flux:table container:class="max-h-90 overflow-x-auto app-table-scrollbar">
                                        {{-- Table Header Row --}}
                                        <flux:table.columns
                                            class="app-table-header-rounded"
                                            sticky
                                        >
                                            {{-- Table Header Row Column Finding ID --}}
                                            <flux:table.column>
                                                <flux:callout.heading class="ml-2">
                                                    {{ __('translation-workbench.finding.finding_id') }}
                                                </flux:callout.heading>
                                            </flux:table.column>
                                            {{-- Table Header Row Column Captured source expression --}}
                                            <flux:table.column>
                                                <flux:callout.heading>
                                                    {{ __('Captured source expression') }}
                                                </flux:callout.heading>
                                            </flux:table.column>
                                            {{-- Table Header Row Column Path --}}
                                            <flux:table.column align="center">
                                                <flux:callout.heading>
                                                    {{ __('admin.translation_list.modal.path') }}
                                                </flux:callout.heading>
                                            </flux:table.column>
                                            {{-- Table Header Row Column Select All --}}
                                            <flux:table.column align="center">
                                                <flux:checkbox.group class="mr-2 inline-flex items-center gap-1">
                                                    <flux:checkbox
                                                        wire:key="short-track-all-{{ $finding['id'] }}-{{ $selectedCount }}-{{ $candidateCount }}"
                                                        wire:change="toggleAllShortTrackCandidates"
                                                        :checked="$allCandidatesSelected"
                                                        :aria-label="__('Select or clear all additional findings (:count)', [
                                                            'count' => $candidateCount
                                                        ])"
                                                        :data-mixed="$selectedCount > 0 && !$allCandidatesSelected ? 'true' : 'false'"
                                                        x-init="if ($el.dataset.mixed === 'true') {
                                                            $el.indeterminate = true;
                                                            $el.setAttribute('aria-checked', 'mixed')
                                                        }"
                                                    />
                                                    <flux:label>
                                                        <flux:callout.heading>
                                                            ({{ $candidateCount }})
                                                        </flux:callout.heading>
                                                    </flux:label>
                                                </flux:checkbox.group>
                                            </flux:table.column>
                                        </flux:table.columns>
                                        <flux:table.rows>
                                            {{-- Table Body Rows --}}
                                            @foreach ($candidates as $candidate)
                                                {{-- Table Body Row Finding ID --}}
                                                <flux:table.row :key="'short-track-candidate-'.$candidate['id']">
                                                    <flux:table.cell>
                                                        <flux:callout.text class="ml-2">
                                                            #{{ $candidate['id'] }}
                                                        </flux:callout.text>
                                                    </flux:table.cell>
                                                    {{-- Table Body Row Captured source expression --}}
                                                    <flux:table.cell class="w-full whitespace-normal">
                                                        <x-translation-workbench::ui.common.text-preview
                                                            :heading="__('Captured source expression')"
                                                            :text="$candidate['raw_expression']"
                                                            :mono="true"
                                                        />
                                                    </flux:table.cell>
                                                    {{-- Table Body Row Path --}}
                                                    <flux:table.cell align="center">
                                                        <x-translation-workbench::ui.common.vsc-link
                                                            :path="$candidate['path']"
                                                            :line="$candidate['source_line']"
                                                            :column="$candidate['source_column']"
                                                        />
                                                    </flux:table.cell>
                                                    {{-- Table Body Row Select --}}
                                                    <flux:table.cell align="center">
                                                        <flux:checkbox
                                                            wire:model.live="shortTrackFindingIds"
                                                            :value="(string) $candidate['id']"
                                                            :aria-label="__('translation-workbench.finding.select_finding_id', [
                                                                'id' => $candidate['id']
                                                            ])"
                                                        />
                                                    </flux:table.cell>
                                                </flux:table.row>
                                            @endforeach
                                        </flux:table.rows>
                                    </flux:table>
                                </flux:checkbox.group>
                                @if ($candidates->hasPages())
                                    <flux:pagination :paginator="$candidates" />
                                @endif
                                @if ($selectedCount > 0)
                                    <x-translation-workbench::ui.common.details>
                                        <x-translation-workbench::ui.common.details.item
                                            :label="__('ui.table.header.reason')"
                                            :item="\Gunreip\TranslationWorkbench\Generation\GenerationEditor::shortTrackAdditionalAssignmentReason()"
                                        />
                                    </x-translation-workbench::ui.common.details>
                                @endif
                            </flux:callout>
                        @endif
                    @endif

                    @if ($usesExistingKey && $preview['otherFindings'] > 0)
                        @php
                            $linkedFindings = $this->shortTrackLinkedFindings;
                        @endphp
                        <flux:callout
                            color="blue"
                            icon="key"
                            :heading="__('Findings already linked to this key')"
                        >
                            <ul class="space-y-1 text-sm">
                                @foreach ($linkedFindings as $linked)
                                    <li class="wrap-break-word">#{{ $linked['id'] }} ·
                                        {{ $linked['path'] }}:{{ $linked['source_line'] }}</li>
                                @endforeach
                            </ul>
                            @if ($linkedFindings->hasPages())
                                <flux:pagination :paginator="$linkedFindings" />
                            @endif
                        </flux:callout>
                    @endif

                    <flux:callout
                        color="sky"
                        icon="language"
                        :heading="__('translation-workbench.translation.translation')"
                    >
                        <x-translation-workbench::ui.common.details>
                            <dt
                                class="font-medium"
                                data-slot="heading"
                            >
                                <span class="me-2 inline-block align-middle">
                                    <flux:flag
                                        aria-hidden="true"
                                        :country="$translationFlagCountries['en'] ?? null"
                                        size="xs"
                                        circle
                                    />
                                </span>{{ __('ui.source.source-language') }}:
                            </dt>
                            <dd class="wrap-break-word min-w-0">
                                <flux:callout.text>
                                    <span class="whitespace-pre-wrap">{{ $sourceText }}</span>
                                </flux:callout.text>
                            </dd>
                        </x-translation-workbench::ui.common.details>

                        <flux:field>
                            <flux:label>
                                <flux:callout.heading>
                                    <flux:flag
                                        aria-hidden="true"
                                        :country="$translationFlagCountries[$targetLocale] ?? null"
                                        size="xs"
                                        circle
                                    />
                                    {{ __('ui.target.target-language') }}
                                </flux:callout.heading>
                            </flux:label>
                            @if ($usesExistingKey)
                                <flux:textarea
                                    class="min-h-12"
                                    rows="1"
                                    readonly
                                    :lang="$targetLocale"
                                    :placeholder="$preview['target'] === null ? __('No translation is available for this language.') :
                                        null"
                                    wire:key="short-track-reused-target-{{ $plan['selection']['key'] }}-{{ $targetLocale }}"
                                >{{ $preview['target'] ?? '' }}</flux:textarea>
                            @else
                                <flux:textarea
                                    class="min-h-12"
                                    rows="1"
                                    wire:model.live.debounce.400ms="shortTrackValue"
                                    :lang="$targetLocale"
                                    :disabled="$plan === []"
                                    wire:key="short-track-target-{{ md5(($plan['selection']['name'] ?? '') . '|' . $targetLocale) }}"
                                    :invalid="$errors->has('shortTrackValue')"
                                    :data-prefilled="$plan !== [] && $preview['target'] === null && $shortTrackValue === $sourceText ?
                                        'true' : null"
                                    x-init="$nextTick(() => requestAnimationFrame(() => {
                                        if ($el.dataset.prefilled && $el.closest('dialog')?.open) {
                                            $el.focus();
                                            $el.select();
                                        }
                                    }))"
                                />
                            @endif
                        </flux:field>
                        <x-translation-workbench::ui.common.details>
                            <x-translation-workbench::ui.common.details.item
                                :label="__('ui.table.header.reason')"
                                :item="$usesExistingKey
                                    ? ($preview['target'] === null
                                        ? __('Add the missing translation in the regular workflow.')
                                        : __('The existing translation will be reused.'))
                                    : ($hasTargetTranslation
                                        ? $this->shortTrackTranslationReason()
                                        : __('The reason will appear once a target translation has been entered.'))"
                            />
                        </x-translation-workbench::ui.common.details>
                    </flux:callout>

                    <div class="flex justify-end gap-2">
                        <flux:button.group>
                            <flux:button
                                type="button"
                                size="sm"
                                variant="outline"
                                square
                                wire:click="closeShortTrack"
                            >
                                <flux:icon
                                    class="size-5"
                                    name="x"
                                />
                            </flux:button>
                            <flux:button
                                type="button"
                                size="sm"
                                variant="outline"
                                wire:click="closeShortTrack"
                            >{{ __('translation-workbench.cancel.cancel') }}</flux:button>
                        </flux:button.group>
                        <flux:button.group>
                            <flux:button
                                type="submit"
                                size="sm"
                                variant="outline"
                                color="green"
                                :disabled="$plan === []"
                            >
                                <flux:icon.check-check class="size-5" />
                            </flux:button>
                            <flux:button
                                type="submit"
                                size="sm"
                                variant="outline"
                                color="green"
                                :disabled="$plan === []"
                            >{{ __('Review and confirm') }}</flux:button>
                        </flux:button.group>
                    </div>
                </form>
            @else
                <form
                    class="space-y-4"
                    wire:key="short-track-confirmation"
                    wire:submit="saveShortTrack"
                >
                    <flux:callout
                        color="teal"
                        icon="clipboard-check"
                        heading="{{ __('Review translation key assignment and translation') }}"
                    >
                        <x-translation-workbench::ui.common.details label-width="16rem">
                            <x-translation-workbench::ui.common.details.item
                                class="font-mono"
                                :label="__('translation-workbench.translation.translation_key')"
                                :item="$plan['selection']['name']"
                            />
                            <x-translation-workbench::ui.common.details.item
                                :label="__(
                                    'translation-workbench.translation.reason_for_translation_key_assignment',
                                )"
                                :item="$plan['selection']['reason']"
                            />
                            <x-translation-workbench::ui.common.details.item
                                :label="__('ui.target.target-language')"
                                :item="$plan['locale']"
                            />
                            <x-translation-workbench::ui.common.details.item :label="$usesExistingKey
                                ? __('translation-workbench.translation.existing_translation')
                                : __('translation-workbench.translation.previous_translation')">
                                @if ($preview['target'] === null)
                                    <flux:callout.text>
                                        {{ __('translation-workbench.translation.missing_translation') }}
                                    </flux:callout.text>
                                @elseif ($preview['target'] === '')
                                    <flux:callout.text>
                                        {{ __('translation-workbench.translation.empty_translation') }}
                                    </flux:callout.text>
                                @else
                                    <flux:callout.text>
                                        <span
                                            class="wrap-break-word whitespace-pre-wrap">{{ $preview['target'] }}</span>
                                    </flux:callout.text>
                                @endif
                            </x-translation-workbench::ui.common.details.item>
                            @if (!$usesExistingKey)
                                <x-translation-workbench::ui.common.details.item :label="__('translation-workbench.translations.translation_draft')">
                                    @if ($confirmation['value'] === '')
                                        <flux:callout.text>
                                            {{ __('translation-workbench.translation.empty_translation') }}
                                        </flux:callout.text>
                                    @else
                                        <flux:callout.text>
                                            <span
                                                class="wrap-break-word whitespace-pre-wrap">{{ $confirmation['value'] }}</span>
                                        </flux:callout.text>
                                    @endif
                                </x-translation-workbench::ui.common.details.item>
                                <x-translation-workbench::ui.common.details.item
                                    :label="__('translation-workbench.translation.reason_for_translation_change')"
                                    :item="$confirmation['reason']"
                                />
                            @endif
                            <x-translation-workbench::ui.common.details.item :label="__('translation-workbench.findings.findings_to_link')">
                                <flux:item.group>
                                    <flux:item>
                                        <flux:item.heading>
                                            #{{ $selected }}
                                        </flux:item.heading>
                                        <flux:item.subheading>
                                            {{ $finding['path'] }}:{{ $finding['source_line'] }}
                                        </flux:item.subheading>
                                    </flux:item>
                                    @foreach ($confirmation['additionalFindings'] as $candidate)
                                        <flux:item>
                                            <flux:item.heading>
                                                #{{ $candidate['id'] }}
                                            </flux:item.heading>
                                            <flux:item.subheading>
                                                {{ $candidate['path'] }}:{{ $candidate['source_line'] }}:{{ $candidate['source_column'] }}
                                            </flux:item.subheading>
                                        </flux:item>
                                    @endforeach
                                </flux:item.group>
                            </x-translation-workbench::ui.common.details.item>
                            @if ($confirmation['additionalFindings'] !== [])
                                <x-translation-workbench::ui.common.details.item
                                    :label="__('translation-workbench.findings.reason_for_additional_findings')"
                                    :item="\Gunreip\TranslationWorkbench\Generation\GenerationEditor::shortTrackAdditionalAssignmentReason()"
                                />
                            @endif
                        </x-translation-workbench::ui.common.details>
                    </flux:callout>

                    <div class="flex justify-between gap-2">
                        <flux:button.group>
                            <flux:button
                                type="button"
                                size="sm"
                                variant="outline"
                                color="red"
                                wire:click="backShortTrack"
                            >
                                <flux:icon.arrow-big-left-dash class="size-5" />
                            </flux:button>
                            <flux:button
                                type="button"
                                size="sm"
                                variant="outline"
                                color="red"
                                wire:click="backShortTrack"
                            >
                                {{ __('pages.settings.two_factor_setup_modal.back') }}
                            </flux:button>
                        </flux:button.group>
                        <flux:button.group>
                            <flux:button
                                type="submit"
                                size="sm"
                                variant="outline"
                                color="green"
                            >
                                <flux:icon.circle-dashed-check class="size-5" />
                            </flux:button>
                            <flux:button
                                type="submit"
                                size="sm"
                                variant="outline"
                                color="green"
                            >
                                {{ $usesExistingKey ? __('translation-workbench.assignments.save_assignments') : __('translation-workbench.assignment.save_assignment_and_draft') }}
                            </flux:button>
                        </flux:button.group>
                    </div>
                </form>
            @endif
        </div>
    @endif
</flux:modal>
