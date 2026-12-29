<flux:modal
    class="max-w-9/10 w-full"
    name="generation-finding-editor"
    wire:model="editorOpen"
    x-data
    x-init="const clear = () => $dispatch('buergerfrs:clear-notices', { scope: 'finding-editor:' + $wire.$id });
    $watch('$wire.selected', clear);
    $watch('$wire.editorOpen', open => { if (!open) clear(); });
    ['confirmOpen', 'sharedOpen', 'sourcePreviewOpen', 'reviewOpen', 'publicationOpen', 'workflowReasonOpen']
    .forEach(property => $watch('$wire.' + property, open => { if (open) clear(); }));"
    x-on:workbench-select-translation-draft.window="
        if ($event.target !== $wire.$el || !$wire.editorOpen) return;
        const finding = $wire.selected;
        const assignmentDialogs = [
            'generation-assignment-confirmation',
            'workbench-shared-findings',
            'workbench-shared-assignment-confirmation',
        ].map(name => 'dialog[open][data-modal=' + name + ']').join(', ');
        const selectDraft = () => $nextTick(() => requestAnimationFrame(() => {
            if (!$wire.editorOpen || $wire.selected !== finding) return;
            const blockingDialog = $wire.$el.querySelector(assignmentDialogs);
            if (blockingDialog) {
                blockingDialog.addEventListener('close', selectDraft, { once: true });
                return;
            }
            const target = $el.querySelector('textarea[data-editor-error-target=value]:not(:disabled)');
            if (!target?.closest('dialog')?.open) return;
            target.focus();
            target.select();
        }));
        selectDraft();
    "
    x-on:workbench-editor-error-focus.window="
        if ($event.detail.component !== $wire.$id || $event.detail.finding !== $wire.selected || !$wire.editorOpen) return;
        const targetName = $event.detail.target;
        if ($wire.confirmOpen) await $wire.$set('confirmOpen', false);
        await $nextTick();
        const target = Array.from($el.querySelectorAll('[data-editor-error-target]'))
            .find(element => element.dataset.editorErrorTarget === targetName);
        if (!target) return;
        target.scrollIntoView({ block: 'center', behavior: 'smooth' });
        if (target.matches('[data-flux-select]')) {
            const trigger = target.querySelector('[data-flux-select-button]');
            if (!trigger || trigger.disabled) return;
            trigger.focus({ preventScroll: true });
            if (!target.hasAttribute('data-open')) trigger.click();
            requestAnimationFrame(() => {
                const search = target.querySelector('[data-flux-select-search] input, input[data-flux-select-search]');
                if (search) search.focus({ preventScroll: true });
            });
            return;
        }
        const section = ['translationValues'].includes(targetName);
        const control = section ? null : target.matches('input, textarea, select, button') ? target
            : target.querySelector('input:not([disabled]), textarea:not([disabled]), select:not([disabled]), button:not([disabled])');
        if (control) control.focus({ preventScroll: true });
        else { target.setAttribute('tabindex', '-1'); target.focus({ preventScroll: true }); }
    "
>
    <x-translation-workbench::ui.common.modal-loading
        :immediate="['confirmAssignment', 'saveDraft']"
        :labels="[
            'open' => __('Loading finding …'),
            'openShortTrack' => __('Opening short track …'),
            'openWorkflowStatus' => __('Loading workflow status …'),
            'previewSource' => __('Checking source replacement …'),
            'confirmAssignment' => __('Checking translation key assignment …'),
            'openShared' => __('Loading matching findings …'),
            'copySourceToTarget' => __('Copying source text to target …'),
            'copyTargetLanguageToAllSelectedSubLanguages' => __('Copying target text to selected variants …'),
            'copyPublished' => __('Copying published translation …'),
            'openPublication' => __('Loading publication preview …'),
            'saveDraft' => __('Saving translation draft …'),
            'confirmReview' => __('Saving review decision …'),
            'openPublicationSelection' => __('Loading languages for publication …'),
            'submitForReview' => __('Submitting drafts for review …'),
            'selectedSubLanguages' => __('Loading language variants …'),
            'openTranslationKey' => __('Loading translation key options …'),
            'openAssignmentReason' => __('Loading assignment reasons …'),
            'openChangeReason' => __('Loading reasons for translation changes …'),
        ]"
    />
    @if ($editorOpen && $context)
        @php
            $finding = $context['finding'];
            $assignedKey = !empty($finding['key_id'])
                ? (($finding['namespace'] ?? '') !== '' ? $finding['namespace'] . '::' : '') . $finding['full_name']
                : null;
            $assignmentUnchanged = $assignedKey !== null && trim($assignmentKey) === $assignedKey;
        @endphp
        <div class="space-y-4">
            <div class="flex items-center justify-between gap-3">
                <flux:heading
                    class="flex items-center gap-2"
                    size="xl"
                >
                    <flux:icon.square-pen class="inline size-8" />
                    {{ __('translation-workbench.finding.edit_finding') }} #{{ $selected }}
                </flux:heading>
                <flux:button.group>
                    <flux:button
                        size="sm"
                        variant="outline"
                        color="sky"
                        square
                        wire:click="openWorkflowStatus({{ $selected }})"
                    >
                        <flux:icon.queue-list class="size-5" />
                    </flux:button>
                    <flux:button
                        class="mr-8"
                        size="sm"
                        variant="outline"
                        color="sky"
                        wire:click="openWorkflowStatus({{ $selected }})"
                    >
                        {{ __('translation-workbench.workflow.workflow_status') }}
                    </flux:button>
                </flux:button.group>
            </div>
            @if ($finding['status'] !== 'active')
                <flux:callout
                    class="flex-1"
                    color="amber"
                    icon="archive"
                    heading="{{ __('Archived source occurrence. It cannot be edited or reactivated.') }}"
                    text="{{ $finding['retired_reason'] }}"
                />
            @endif

            <flux:callout icon="key">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <flux:field>
                        <flux:callout.heading>
                            {{ __('translation-workbench.translation.translation_key') }}
                        </flux:callout.heading>
                        <flux:callout.text>
                            {{ __('The translation key associated with this finding.') }}
                        </flux:callout.text>
                    </flux:field>

                    @if ($this->canOpenShortTrack())
                        <flux:button.group class="ms-auto">
                            <flux:button
                                size="sm"
                                variant="outline"
                                color="red"
                                square
                                wire:click="openShortTrack"
                            >
                                <flux:icon.bolt class="size-5" />
                            </flux:button>
                            <flux:button
                                size="sm"
                                variant="outline"
                                color="red"
                                wire:click="openShortTrack"
                            >
                                {{ __('Short track') }}
                            </flux:button>
                        </flux:button.group>
                    @endif
                </div>

                <div class="grid items-stretch gap-4 lg:grid-cols-2">
                    <div class="flex min-w-0 flex-col gap-4">
                        <flux:callout
                            class="grow"
                            color="sky"
                            icon="code"
                            :heading="__('Finding in source')"
                        >
                            <x-translation-workbench::ui.common.details>
                                <x-translation-workbench::ui.common.details.item
                                    class="break-all"
                                    :label="__('translation-workbench.literal.source_file')"
                                >
                                    <x-translation-workbench::ui.common.path-preview
                                        :path="$finding['path']"
                                        :vsc="$finding['status'] === 'active'"
                                        :length="60"
                                        side="center"
                                        :line="$finding['source_line']"
                                        :column="$finding['source_column']"
                                        :heading="__('translation-workbench.literal.source_file')"
                                    />
                                </x-translation-workbench::ui.common.details.item>
                                <x-translation-workbench::ui.common.details.item :label="__('admin.translation_list.modal.usage')">
                                    @if (!empty($context['uiUsage']))
                                        <flux:callout.text>{{ __($context['uiUsage']) }}</flux:callout.text>
                                    @else
                                        <flux:badge
                                            size="sm"
                                            color="zinc"
                                            icon="trending-up-down"
                                        >{{ __('Undetermined') }}</flux:badge>
                                    @endif
                                </x-translation-workbench::ui.common.details.item>
                                <x-translation-workbench::ui.common.details.item :label="__('Captured source expression')">
                                    <x-translation-workbench::ui.common.text-preview
                                        :mono="true"
                                        :text="$finding['raw_expression']"
                                        side="center"
                                        :heading="__('Captured source expression')"
                                    />
                                </x-translation-workbench::ui.common.details.item>
                            </x-translation-workbench::ui.common.details>

                            <div class="mt-auto flex flex-wrap items-center justify-end gap-3 pt-3">
                                {{-- Predecessor --}}
                                @if ($finding['predecessor_id'])
                                    <flux:button.group>
                                        <flux:button
                                            size="sm"
                                            color="fuchsia"
                                            variant="outline"
                                            square
                                            wire:click="open({{ $finding['predecessor_id'] }})"
                                        >
                                            <flux:icon.git-branch-minus />
                                        </flux:button>
                                        <flux:button
                                            size="sm"
                                            variant="outline"
                                            color="fuchsia"
                                            wire:click="open({{ $finding['predecessor_id'] }})"
                                        >
                                            {{ __('Predecessor') }}
                                        </flux:button>
                                        <flux:button
                                            size="sm"
                                            variant="outline"
                                            color="fuchsia"
                                            wire:click="open({{ $finding['predecessor_id'] }})"
                                        >
                                            #{{ $finding['predecessor_id'] }}
                                        </flux:button>
                                    </flux:button.group>
                                @endif
                                {{-- Successor --}}
                                @if ($context['successor'])
                                    <flux:button.group>
                                        <flux:button
                                            size="sm"
                                            color="sky"
                                            variant="outline"
                                            square
                                            wire:click="open({{ $context['successor'] }})"
                                        >
                                            <flux:icon.git-branch-plus />
                                        </flux:button>
                                        <flux:button
                                            size="sm"
                                            color="sky"
                                            variant="outline"
                                            wire:click="open({{ $context['successor'] }})"
                                        >
                                            {{ __('Successor') }}
                                        </flux:button>
                                        <flux:button
                                            size="sm"
                                            color="sky"
                                            variant="outline"
                                            wire:click="open({{ $context['successor'] }})"
                                        >
                                            #{{ $context['successor'] }}
                                        </flux:button>
                                    </flux:button.group>
                                @endif
                                {{-- Inspect source replacement --}}
                                @if ($finding['status'] === 'active' && $finding['key_id'])
                                    <flux:button.group>
                                        <flux:button
                                            data-editor-error-target="sourcePreview"
                                            size="sm"
                                            color="orange"
                                            variant="outline"
                                            square
                                            wire:click="previewSource"
                                            disabled
                                        >
                                            <flux:icon.code-xml />
                                        </flux:button>
                                        <flux:button
                                            size="sm"
                                            color="orange"
                                            variant="outline"
                                            wire:click="previewSource"
                                            disabled
                                        >
                                            {{ __('Inspect source replacement') }}
                                        </flux:button>
                                    </flux:button.group>
                                @endif
                            </div>

                        </flux:callout>

                        <flux:callout
                            class="grow"
                            color="sky"
                            icon="germ-off"
                            :heading="__('Immutable capture')"
                        >
                            <x-translation-workbench::ui.common.details>
                                @foreach (['raw_source_code_literal' => 'Raw source literal / key', 'raw_literal' => 'Raw literal', 'suggested_literal' => 'Suggested literal', 'suggested_key' => 'Suggested key'] as $field => $label)
                                    <x-translation-workbench::ui.common.details.item :label="__($label)">
                                        <x-translation-workbench::ui.common.text-preview
                                            :mono="$field === 'suggested_key' || ($field === 'raw_source_code_literal' && ($finding['raw_literal'] ?? null) === null)"
                                            :text="$finding[$field] ?? 'NULL'"
                                            side="center"
                                            :heading="__($label)"
                                        />
                                    </x-translation-workbench::ui.common.details.item>
                                @endforeach
                            </x-translation-workbench::ui.common.details>
                        </flux:callout>
                    </div>

                    <flux:callout
                        class="min-w-0 [&>div]:min-w-0"
                        id="workbench-key-assignment"
                        :color="$finding['status'] === 'active' ? 'green' : 'amber'"
                        icon="key"
                    >
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <flux:callout.heading>
                                {{ __('Translation key assignment') }}
                            </flux:callout.heading>
                            @include(
                                'translation-workbench::livewire.translation-workbench.shared.finding-candidates',
                                ['candidateFinding' => $selected]
                            )
                        </div>
                        <flux:callout.text>
                            {{ __('Assign this source occurrence to a key. Other findings retain their identity. Changing the assignment reloads the draft fields.') }}
                        </flux:callout.text>
                        <x-translation-workbench::ui.common.details>
                            <x-translation-workbench::ui.common.details.item
                                class="tabular-nums"
                                :label="__('Current key ID')"
                                :item="$finding['key_id']
                                    ? '#' . $finding['key_id']
                                    : __('translation-workbench.assigned.not_assigned')"
                            />
                            <x-translation-workbench::ui.common.details.item :label="__('Current key')">
                                @if ($finding['key_id'])
                                    @php
                                        $keyIssue = \Gunreip\TranslationWorkbench\Generation\TranslationKeySegments::configured()->publicationIssue(
                                            $finding['full_name'],
                                        );
                                    @endphp
                                    <div class="flex min-w-0 flex-wrap items-center gap-2">
                                        <x-translation-workbench::ui.common.text-preview
                                            :mono="true"
                                            :text="$finding['full_name']"
                                            :length="80"
                                            side="center"
                                            :heading="__('Current key')"
                                        />
                                        @if ($keyIssue)
                                            <flux:tooltip>
                                                <span
                                                    class="inline-flex"
                                                    tabindex="0"
                                                >
                                                    <flux:badge
                                                        size="sm"
                                                        color="red"
                                                        icon="exclamation-triangle"
                                                        icon-variant="outline"
                                                    >
                                                        {{ $keyIssue['heading'] }}
                                                    </flux:badge>
                                                </span>
                                                <x-translation-workbench::ui.common.tooltip-content
                                                    :heading="__('Publication blocked')"
                                                    :text="$keyIssue['hint']"
                                                />
                                            </flux:tooltip>
                                        @endif
                                    </div>
                                @else
                                    <flux:callout.text>
                                        {{ __('translation-workbench.assigned.not_assigned') }}
                                    </flux:callout.text>
                                @endif
                            </x-translation-workbench::ui.common.details.item>
                        </x-translation-workbench::ui.common.details>

                        @include(
                            'translation-workbench::livewire.translation-workbench.shared.linked-candidates',
                            [
                                'summary' => $sharedSummaries[$selected] ?? [],
                                'candidateFinding' => $selected,
                                'asBadge' => false,
                            ]
                        )

                        {{-- Translation key assignment --}}
                        @if ($finding['status'] === 'active')
                            <div class="space-y-3">
                                <flux:field class="mt-3">
                                    <div class="flex items-start justify-between gap-3">
                                        <flux:label>
                                            <flux:callout.heading>
                                                {{ __('translation-workbench.translation.translation_key') }}
                                            </flux:callout.heading>
                                        </flux:label>
                                        @if ($assignmentUnchanged)
                                            <flux:badge
                                                class="-mt-1 shrink-0"
                                                size="sm"
                                                color="green"
                                                icon="key"
                                                icon-variant="outline"
                                            >
                                                {{ __('Assigned key') }}
                                            </flux:badge>
                                        @elseif (trim($assignmentKey) !== '' &&
                                                !\Gunreip\TranslationWorkbench\Generation\TranslationKeySegments::configured()->allows(trim($assignmentKey)))
                                            <flux:badge
                                                class="-mt-1 shrink-0"
                                                size="sm"
                                                color="amber"
                                                icon="globe-x"
                                                icon-variant="outline"
                                            >
                                                {{ __('Incomplete translation key') }}
                                            </flux:badge>
                                        @elseif (trim($assignmentKey) !== '')
                                            <flux:badge
                                                class="-mt-1 shrink-0"
                                                size="sm"
                                                :color="trim($assignmentKey) === ($finding['suggested_key'] ?? null) ? 'amber' :
                                                    'green'"
                                                icon="globe-plus"
                                                icon-variant="outline"
                                            >
                                                {{ trim($assignmentKey) === ($finding['suggested_key'] ?? null) ? __('translation-workbench.key.suggested_key') : __('translation-workbench.translation.new_translation_key') }}
                                            </flux:badge>
                                        @else
                                            <flux:badge
                                                class="-mt-1 shrink-0"
                                                size="sm"
                                                color="red"
                                                icon="globe-ban"
                                                icon-variant="outline"
                                            >
                                                {{ __('No translation key selected') }}
                                            </flux:badge>
                                        @endif
                                    </div>
                                    @include('translation-workbench::livewire.translation-workbench.shared.key-segment-selector')

                                    @if (empty($finding['suggested_key']))
                                        <flux:error>
                                            {{ __('translation-workbench.finding.capture_inconsistency_this_finding_has_no_suggested_key') }}
                                        </flux:error>
                                    @endif
                                </flux:field>

                                {{-- Reason for assignment --}}
                                <flux:field class="mb-6">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <flux:label>
                                            <flux:callout.heading>
                                                {{ __('translation-workbench.translation.reason_for_translation_key_assignment') }}
                                            </flux:callout.heading>
                                        </flux:label>
                                        @if ($assignmentUnchanged)
                                            <flux:tooltip>
                                                <flux:badge
                                                    tabindex="0"
                                                    size="sm"
                                                    color="green"
                                                    icon="key"
                                                    icon-variant="outline"
                                                >
                                                    {{ __('translation-workbench.assigned.already_assigned') }}
                                                </flux:badge>
                                                <x-translation-workbench::ui.common.tooltip-content
                                                    :heading="__('translation-workbench.assigned.already_assigned')"
                                                    :text="__(
                                                        'This finding already uses the selected translation key. No new assignment or reason is needed. Choose a different key to enable the reason field and review the changed assignment.',
                                                    )"
                                                />
                                            </flux:tooltip>
                                        @endif
                                    </div>
                                    <flux:input.group>
                                        <flux:input.group.prefix>
                                            <flux:icon.tube-lotion />
                                        </flux:input.group.prefix>
                                        <flux:select
                                            data-editor-error-target="assignmentReason"
                                            wire:model.live="assignmentReason"
                                            :invalid="$errors->has('assignmentReason')"
                                            :disabled="$assignmentUnchanged"
                                            x-data="{ reasonSearch: '' }"
                                            variant="listbox"
                                            searchable
                                            clearable
                                            :placeholder="$assignmentUnchanged && $assignmentReason === '' ? __(
                                                'No assignment reason recorded') : __(
                                                'Choose a translation key reason')"
                                        >
                                            <x-slot name="search">
                                                <flux:select.search x-model="reasonSearch" />
                                            </x-slot>
                                            <flux:select.option.create
                                                x-on:click="$wire.openAssignmentReason(reasonSearch)"
                                            >
                                                {{ __('translation-workbench.create.create_a_translation_key_reason') }}
                                            </flux:select.option.create>
                                            @foreach ($assignmentReasonOptions as $assignmentReasonOption)
                                                <flux:select.option
                                                    icon="tube-lotion"
                                                    :value="$assignmentReasonOption"
                                                >
                                                    <span class="wrap-break-word whitespace-normal">
                                                        {{ $assignmentReasonOption }}
                                                    </span>
                                                </flux:select.option>
                                            @endforeach
                                        </flux:select>
                                    </flux:input.group>
                                </flux:field>

                                <div class="flex justify-end gap-3">
                                    <flux:button.group>
                                        <flux:button
                                            size="sm"
                                            variant="outline"
                                            color="emerald"
                                            icon="check"
                                            wire:click="confirmAssignment"
                                            :disabled="$assignmentUnchanged"
                                        />
                                        <flux:button
                                            size="sm"
                                            variant="outline"
                                            color="emerald"
                                            wire:click="confirmAssignment"
                                            :disabled="$assignmentUnchanged"
                                        >
                                            {{ __('Review key assignment') }}
                                        </flux:button>
                                    </flux:button.group>

                                    @php
                                        $sharedFindingCount = $sharedSummaries[$selected]['shared'] ?? 0;
                                        $hasSharedKey = $sharedFindingCount >= 2;
                                    @endphp
                                    @if ($hasSharedKey || ($sharedSummaries[$selected]['candidates'] ?? 0) >= 2)
                                        <flux:button.group>
                                            <flux:button
                                                size="sm"
                                                variant="outline"
                                                :color="$hasSharedKey ? 'green' : 'sky'"
                                                icon="square-text"
                                                wire:click="openShared({{ $selected }})"
                                            />
                                            <flux:button
                                                size="sm"
                                                variant="outline"
                                                :color="$hasSharedKey ? 'green' : 'sky'"
                                                wire:click="openShared({{ $selected }})"
                                            >
                                                {{ __('View matching findings') }}
                                                @if ($hasSharedKey)
                                                    · {{ $sharedFindingCount }}
                                                @endif
                                            </flux:button>
                                        </flux:button.group>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </flux:callout>
                </div>
            </flux:callout>

            @if ($finding['key_id'])
                <flux:callout
                    id="workbench-translation-values"
                    data-editor-error-target="translationValues"
                    color="zinc"
                    icon="language"
                >
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <x-translation-workbench::ui.common.text-preview
                                :prefix-key="__('Translations for key #:id', ['id' => $finding['key_id']])"
                                :text="$assignedKey"
                                :mono="true"
                                side="center"
                                :heading="__('Assigned translation key')"
                            />
                        </div>
                        <div class="flex shrink-0 items-center gap-3">
                            @if ($context['usageCount'] > 1)
                                <flux:badge
                                    size="sm"
                                    color="sky"
                                    icon="rotate-ccw-key"
                                    icon-variant="outline"
                                >
                                    {{ __('Shared key · :count findings', ['count' => $context['usageCount']]) }}
                                </flux:badge>
                            @endif
                            <x-translation-workbench::ui.common.spellcheck-info />
                        </div>
                    </div>

                    <div class="mb-1 grid grid-cols-2 gap-4">
                        <flux:callout
                            color="amber"
                            icon="info"
                            heading="Intentional translation"
                            text="{{ __('An empty string or 0 can be an intentional translation. Saving creates a draft revision; it does not publish or rewrite source code.') }}"
                        />

                        @if ($context['usageCount'] > 1)
                            <flux:callout
                                color="red"
                                icon="triangle-alert"
                                heading="{{ __('Shared key information') }}"
                                text="{{ __('This finding uses the translations of the shared key. Changes apply to all :count linked findings; they do not need separate translations.', ['count' => $context['usageCount']]) }}"
                            />
                        @endif
                    </div>

                    <div class="grid items-stretch gap-4 lg:grid-cols-2">
                        <div class="*:data-flux-callout:grow flex min-w-0 flex-col gap-3">
                            <flux:callout
                                color="green"
                                icon="languages"
                                heading="{{ __('Source- / Target Language') }}"
                                text="{{ __('The source and target languages for this translation.') }}"
                            >
                                <flux:field>
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div class="flex min-w-0 flex-wrap items-center gap-2">
                                            <flux:tooltip>
                                                <flux:label>
                                                    <flux:callout.text class="inline-flex items-center gap-2">
                                                        <flux:flag
                                                            :country="$translationFlagCountries['en']"
                                                            size="xs"
                                                            circle
                                                        />
                                                        {{ __('ui.source.source-language') }}
                                                    </flux:callout.text>
                                                </flux:label>
                                                <x-translation-workbench::ui.common.tooltip-content
                                                    :heading="__('ui.source.source-language')"
                                                    :text="__('The language of the original source text.')"
                                                />
                                            </flux:tooltip>
                                            @include(
                                                'translation-workbench::livewire.translation-workbench.shared.translation-placeholders',
                                                ['field' => 'sourceLanguageValue']
                                            )
                                        </div>
                                        <div
                                            class="ms-auto flex shrink-0 items-center gap-2"
                                            x-data
                                        >
                                            @include(
                                                'translation-workbench::livewire.translation-workbench.shared.translation-character-count',
                                                ['field' => 'sourceLanguageValue']
                                            )
                                            @if (($context['sourceText'] ?? ($finding['raw_literal'] ?? ($finding['suggested_literal'] ?? null))) !== null)
                                                <flux:tooltip>
                                                    <flux:badge
                                                        tabindex="0"
                                                        size="sm"
                                                        :color="($context['sourceText'] ?? null) !== null ? 'green' : ((
                                                                $finding[
                                                                    'raw_literal'] ?? null) !== null ? 'amber' :
                                                            'pink')"
                                                        icon="scan-text"
                                                        icon-variant="outline"
                                                    >
                                                        {{ __('Captured text') }}
                                                    </flux:badge>
                                                    <x-translation-workbench::ui.common.tooltip-content
                                                        :heading="__('Captured text')"
                                                        :text="($context['sourceText'] ?? null) !== null
                                                            ? __('Current English source text.')
                                                            : (($finding['raw_literal'] ?? null) !== null
                                                                ? __('Original captured literal.')
                                                                : __(
                                                                    'Source text derived from the captured translation evidence.',
                                                                ))"
                                                    />
                                                </flux:tooltip>
                                            @endif
                                            <flux:tooltip>
                                                <flux:button
                                                    type="button"
                                                    size="xs"
                                                    variant="outline"
                                                    color="green"
                                                    icon="clipboard-document"
                                                    wire:click="copySourceToTarget"
                                                    :disabled="$finding['status'] !== 'active'"
                                                    :aria-label="__('Copy source text to translation draft')"
                                                />
                                                <x-translation-workbench::ui.common.tooltip-content
                                                    heading="{{ __('Copy source text to translation draft') }}"
                                                    text="{{ __('Copy the current source text into this translation draft, replacing its contents. This does not save changes.') }}"
                                                />
                                            </flux:tooltip>
                                        </div>
                                    </div>
                                    <flux:textarea
                                        class="field-sizing-content max-h-80 min-h-12 overflow-x-auto"
                                        data-editor-error-target="sourceLanguageValue"
                                        lang="en"
                                        spellcheck="true"
                                        autocorrect="on"
                                        rows="3"
                                        wire:model="sourceLanguageValue"
                                        :placeholder="__('No English source text captured.')"
                                    />
                                </flux:field>

                                <flux:field>
                                    <div class="flex flex-wrap items-center justify-between gap-3">
                                        <div class="flex min-w-0 flex-wrap items-center gap-2">
                                            <flux:tooltip>
                                                <flux:label>
                                                    <flux:callout.text class="inline-flex items-center gap-2">
                                                        <flux:flag
                                                            :country="$translationFlagCountries[$locale] ?? null"
                                                            size="xs"
                                                            circle
                                                        />
                                                        {{ __('ui.target.target-language') }}
                                                    </flux:callout.text>
                                                </flux:label>
                                                <x-translation-workbench::ui.common.tooltip-content
                                                    :heading="__('ui.target.target-language') . ' · ' . $locale"
                                                    :text="__(
                                                        'Translation targets follow the active language in Settings and its enabled sublanguages.',
                                                    )"
                                                />
                                            </flux:tooltip>
                                            @include(
                                                'translation-workbench::livewire.translation-workbench.shared.translation-placeholders',
                                                ['field' => 'value']
                                            )
                                        </div>
                                        <div
                                            class="ms-auto flex shrink-0 items-center gap-2"
                                            x-data="{
                                                get equalLiteral() {
                                                    const target = this.$wire.$get('value');
                                                    return (target ?? '') !== '' && this.$wire.$get('sourceLanguageValue') === target;
                                                },
                                                get bladeVariableOnly() {
                                                    if (!this.equalLiteral) return false;

                                                    let literal = this.$wire.$get('sourceLanguageValue').trim();
                                                    if (literal.startsWith('(') && literal.endsWith(')')) {
                                                        literal = literal.slice(1, -1).trim();
                                                    }

                                                    return /^:[\p{L}_][\p{L}\p{N}_]*$/u.test(literal);
                                                }
                                            }"
                                        >
                                            @include(
                                                'translation-workbench::livewire.translation-workbench.shared.translation-character-count',
                                                ['field' => 'value']
                                            )
                                            <span
                                                class="flex items-center"
                                                x-cloak
                                                x-show="($wire.$get('value') ?? '') === '' ? @js(($context['revision']['value'] ?? ($context['fileValue']['value'] ?? null)) === '') : $wire.$get('sourceLanguageValue') !== $wire.$get('value')"
                                            >
                                                <flux:tooltip>
                                                    <flux:badge
                                                        size="sm"
                                                        color="green"
                                                        icon="languages"
                                                        icon-variant="outline"
                                                    >{{ __('Already translated') }}</flux:badge>
                                                    <x-translation-workbench::ui.common.tooltip-content
                                                        :heading="__('Already translated')"
                                                        :text="__(
                                                            'This translation has already been completed and does not require further edits.',
                                                        )"
                                                    />
                                                </flux:tooltip>
                                            </span>
                                            <span
                                                class="flex items-center"
                                                x-cloak
                                                x-show="!(($wire.$get('value') ?? '') !== '' || @js(($context['revision']['value'] ?? ($context['fileValue']['value'] ?? null)) === ''))"
                                            >
                                                <flux:badge
                                                    size="sm"
                                                    color="red"
                                                    icon="x"
                                                    icon-variant="outline"
                                                >{{ __('translation-workbench.translation.missing_translation') }}
                                                </flux:badge>
                                            </span>
                                            <span
                                                x-cloak
                                                x-show="bladeVariableOnly"
                                            >
                                                <flux:tooltip>
                                                    <flux:badge
                                                        tabindex="0"
                                                        color="green"
                                                        size="sm"
                                                        icon="check"
                                                    >
                                                        {{ __('Blade variable only') }}
                                                    </flux:badge>
                                                    <x-translation-workbench::ui.common.tooltip-content
                                                        :heading="__('Blade variable only')"
                                                        :text="__(
                                                            'The source contains only a placeholder. Keep it unchanged in the translation.',
                                                        )"
                                                    />
                                                </flux:tooltip>
                                            </span>
                                            <span
                                                x-cloak
                                                x-show="equalLiteral && !bladeVariableOnly"
                                            >
                                                <flux:tooltip>
                                                    <flux:badge
                                                        tabindex="0"
                                                        color="amber"
                                                        size="sm"
                                                        icon="circle-equal"
                                                        icon-variant="outline"
                                                    >
                                                        {{ __('Equal literal') }}
                                                    </flux:badge>
                                                    <x-translation-workbench::ui.common.tooltip-content
                                                        :heading="__('Equal literal')"
                                                        :text="__('The source and translation are identical.')"
                                                    />
                                                    />
                                                </flux:tooltip>
                                            </span>
                                            <flux:tooltip>
                                                <flux:button
                                                    type="button"
                                                    size="xs"
                                                    variant="outline"
                                                    color="sky"
                                                    icon="clipboard-document"
                                                    wire:click="copyTargetLanguageToAllSelectedSubLanguages"
                                                    :disabled="$finding['status'] !== 'active' || count(
                                                        $selectedSubLanguages) === 0"
                                                    x-bind:disabled="{{ \Illuminate\Support\Js::from($finding['status'] !== 'active') }}
                                                        ||
                                                        $wire.selectedSubLanguages.length === 0 || $wire.value
                                                        .trim() === ''"
                                                    :aria-label="__('Copy main-language text to all selected language variants')"
                                                />
                                                <x-translation-workbench::ui.common.tooltip-content
                                                    :heading="__('Copy to all selected sub-languages')"
                                                    :text="__(
                                                        'Copy the current main-language text into all selected language variants, replacing their contents. This does not save changes.',
                                                    )"
                                                />
                                            </flux:tooltip>
                                        </div>
                                    </div>
                                    <flux:textarea
                                        class="field-sizing-content max-h-80 min-h-12 overflow-x-auto"
                                        data-editor-error-target="value"
                                        wire:model="value"
                                        :lang="$locale"
                                        spellcheck="true"
                                        rows="3"
                                        :disabled="$finding['status'] !== 'active'"
                                    />
                                </flux:field>
                            </flux:callout>

                            <flux:callout
                                color="amber"
                                icon="circle-dashed-check"
                            >
                                <flux:callout.heading>
                                    {{ __('Published file evidence') }}
                                </flux:callout.heading>
                                @if (!empty($context['fileValue']))
                                    <flux:badge color="amber">{{ __('Already present in language file') }}
                                    </flux:badge>
                                    <flux:callout.text>
                                        {{ __('The existing file value has been loaded into the draft. Save and review it to record it in this workflow.') }}
                                        {{ $context['fileValue']['path'] }}
                                    </flux:callout.text>
                                    <flux:callout.text>{{ __($context['fileValue']['detail']) }}</flux:callout.text>
                                @endif
                                @forelse ($context['published'] as $evidence)
                                    <flux:textarea
                                        class="min-h-12"
                                        readonly
                                        rows="3"
                                        :label="$evidence['path']"
                                    >
                                        {{ $evidence['value'] }}
                                    </flux:textarea>
                                    @if (!$evidence['current'])
                                        <flux:badge color="amber">
                                            {{ __('File changed since capture') }}
                                        </flux:badge>
                                    @endif
                                @empty
                                    @if (empty($context['fileValue']))
                                        <flux:callout.text>
                                            {{ __('No published value captured for this exact locale and key.') }}
                                        </flux:callout.text>
                                    @endif
                                @endforelse
                                @if (count($context['published']) === 1 && $context['published'][0]['current'] && $finding['status'] === 'active')
                                    <flux:tooltip>
                                        <div class="inline-flex">
                                            <flux:button
                                                size="sm"
                                                variant="outline"
                                                wire:click="copyPublished"
                                            >{{ __('Copy published value into draft') }}</flux:button>
                                        </div>
                                        <x-translation-workbench::ui.common.tooltip-content
                                            :heading="__('Copy published value into draft')"
                                            :text="__(
                                                'Replace the current translation draft with the captured published value for this language. Save the draft to keep this change.',
                                            )"
                                        />
                                    </flux:tooltip>
                                @endif
                            </flux:callout>
                        </div>

                        <div class="min-w-0">
                            <flux:callout
                                class="h-full"
                                color="indigo"
                                icon="globe"
                                heading="{{ __('Language variants') }}"
                                text="Here you can select the appropriate language variants for this language and edit them accordingly to their language variants as needed."
                            >
                                <flux:field class="mb-3">
                                    <flux:tooltip>
                                        <flux:label>
                                            <flux:callout.heading>
                                                {{ __('Language variants for :language', ['language' => $locale ?? null]) }}
                                                <flux:flag
                                                    :country="$translationFlagCountries[$locale] ?? null"
                                                    size="xs"
                                                    circle
                                                />
                                            </flux:callout.heading>
                                        </flux:label>
                                        <x-translation-workbench::ui.common.tooltip-content
                                            :heading="__('Language variants for :language', [
                                                'language' => $locale ?? null,
                                            ])"
                                            :text="__(
                                                'Select the appropriate language variants for language :language.',
                                                [
                                                    'language' => $locale ?? null,
                                                ],
                                            )"
                                        />
                                    </flux:tooltip>
                                    <div class="grid grid-cols-[minmax(0,18rem)_minmax(0,1fr)] items-center gap-3">
                                        <flux:input.group class="min-w-0">
                                            <flux:input.group.prefix>
                                                <flux:icon.language />
                                            </flux:input.group.prefix>
                                            <flux:select
                                                class="min-w-0"
                                                data-editor-error-target="selectedSubLanguages"
                                                variant="listbox"
                                                multiple
                                                clearable
                                                searchable
                                                :placeholder="__('Select language variants…')"
                                                :disabled="$finding['status'] !== 'active' || count($subLanguages) === 0"
                                                x-bind:disabled="{{ \Illuminate\Support\Js::from($finding['status'] !== 'active' || count($subLanguages) === 0) }}
                                                    ||
                                                    $wire.value.trim() === ''"
                                                wire:model.live="selectedSubLanguages"
                                            >
                                                @foreach ($subLanguages as $code)
                                                    <flux:select.option :value="$code">
                                                        <span class="inline-flex items-center gap-2">
                                                            <flux:flag
                                                                :country="$translationFlagCountries[$code]"
                                                                size="xs"
                                                                circle
                                                            />
                                                            <span class="font-mono">
                                                                {{ $code }}
                                                            </span>
                                                        </span>
                                                    </flux:select.option>
                                                @endforeach
                                            </flux:select>
                                        </flux:input.group>
                                        <flux:text
                                            style="visibility: {{ trim($value) === '' ? 'visible' : 'hidden' }}"
                                            size="sm"
                                            x-bind:style="{ visibility: $wire.value.trim() === '' ? 'visible' : 'hidden' }"
                                            x-bind:aria-hidden="$wire.value.trim() !== ''"
                                        >
                                            {{ __('Enter the main target-language translation before editing language variants. Existing language variant texts are retained.') }}
                                        </flux:text>
                                        <div class="col-span-2 flex min-w-0 flex-1 flex-wrap items-center gap-2">
                                            @foreach ($selectedSubLanguages as $code)
                                                @if (in_array($code, $subLanguages, true))
                                                    <flux:tooltip
                                                        :content="$code"
                                                        wire:key="finding-{{ $selected }}-selected-flag-{{ $code }}"
                                                    >
                                                        <span
                                                            class="inline-flex"
                                                            aria-label="{{ $code }}"
                                                            tabindex="0"
                                                        >
                                                            <flux:flag
                                                                :country="$translationFlagCountries[$code] ?? null"
                                                                size="sm"
                                                                circle
                                                            />
                                                        </span>
                                                    </flux:tooltip>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                    @if (count($subLanguages) === 0)
                                        <flux:description>
                                            {{ __('No language variants are activated for the active main language :language.', [
                                                'language' => $locale ?? null,
                                            ]) }}
                                        </flux:description>
                                    @endif

                                </flux:field>

                                @foreach ($selectedSubLanguages as $code)
                                    @if (in_array($code, $subLanguages, true))
                                        <flux:field
                                            wire:key="finding-{{ $selected }}-variant-{{ $code }}"
                                        >
                                            <div
                                                class="flex flex-wrap items-center justify-between gap-2"
                                                x-data
                                            >
                                                <div class="flex min-w-0 flex-wrap items-center gap-2">
                                                    <flux:label>
                                                        <span class="inline-flex items-center gap-2">
                                                            <flux:flag
                                                                :country="$translationFlagCountries[$code] ?? null"
                                                                size="xs"
                                                                circle
                                                            />
                                                            <flux:callout.heading>
                                                                {{ __('translation-workbench.language.language_variant') }}
                                                                · {{ $code }}
                                                            </flux:callout.heading>
                                                        </span>
                                                    </flux:label>
                                                    @include(
                                                        'translation-workbench::livewire.translation-workbench.shared.translation-placeholders',
                                                        ['field' => 'subLanguageValues.' . $code]
                                                    )
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <span
                                                        x-cloak
                                                        x-show="($wire.subLanguageValues[@js($code)] ?? '') === ''"
                                                    >
                                                        <flux:tooltip
                                                            :content="__('The input for :locale on key #:key is empty. This describes the current input, not whether translations exist in published files. An empty translation can also be intentional.',
                                                                ['locale' => $code, 'key' => $finding['key_id']])"
                                                        >
                                                            <flux:badge
                                                                tabindex="0"
                                                                color="red"
                                                                size="sm"
                                                            >
                                                                {{ __('Input empty') }}
                                                            </flux:badge>
                                                        </flux:tooltip>
                                                    </span>
                                                    <span
                                                        x-cloak
                                                        x-show="($wire.subLanguageValues[@js($code)] ?? '') !== '' && $wire.value === $wire.subLanguageValues[@js($code)]"
                                                    >
                                                        <flux:tooltip
                                                            :content="__('Main-language and variant text are identical. The variant may not have been adapted yet; identical wording can also be intentional.')"
                                                        >
                                                            <flux:badge
                                                                tabindex="0"
                                                                color="amber"
                                                                size="sm"
                                                            >
                                                                {{ __('Equal literal') }}
                                                            </flux:badge>
                                                        </flux:tooltip>
                                                    </span>
                                                    <flux:button
                                                        type="button"
                                                        size="xs"
                                                        variant="ghost"
                                                        icon="x-mark"
                                                        color="red"
                                                        x-on:click="$wire.$set({{ \Illuminate\Support\Js::from('subLanguageValues.' . $code) }}, '', false)"
                                                        :disabled="$finding['status'] !== 'active'"
                                                        :tooltip="__('Clear this language variant. This does not save changes.')"
                                                        :aria-label="__('Clear language variant :locale', ['locale' => $code])"
                                                    />
                                                </div>
                                            </div>
                                            <flux:textarea
                                                class="field-sizing-content max-h-80 min-h-12 overflow-x-auto"
                                                data-editor-error-target="subLanguageValues.{{ $code }}"
                                                wire:model="subLanguageValues.{{ $code }}"
                                                x-bind:readonly="$wire.value.trim() === ''"
                                                :lang="$code"
                                                spellcheck="true"
                                                copyable
                                                rows="3"
                                                :disabled="$finding['status'] !== 'active'"
                                            />

                                        </flux:field>
                                    @endif
                                @endforeach

                                @if ($finding['status'] === 'active')
                                    <flux:field>
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <flux:label>
                                                <flux:tooltip>
                                                    <flux:callout.heading>
                                                        {{ __('translation-workbench.translation.reason_for_translation_change') }}
                                                    </flux:callout.heading>
                                                    <x-translation-workbench::ui.common.tooltip-content
                                                        :heading="__(
                                                            'translation-workbench.translation.reason_for_translation_change',
                                                        )"
                                                        :text="__(
                                                            'Please provide a reason for the translation change.',
                                                        )"
                                                    />
                                                </flux:tooltip>
                                            </flux:label>
                                            <div class="ms-auto flex flex-wrap items-center justify-end gap-2">
                                                @if (!empty($context['revision']['reason']))
                                                    <span
                                                        class="flex items-center"
                                                        x-show="$wire.reason === @js($context['revision']['reason'])
                                                        && $wire.value === @js($context['revision']['value'])
                                                        && $wire.sourceLanguageValue === @js($context['sourceText'] ?? ($finding['raw_literal'] ?? ($finding['suggested_literal'] ?? '')))
                                                        && $wire.selectedSubLanguages.every(code => $wire.subLanguageSavedValues[code] !== null && $wire.subLanguageValues[code] === $wire.subLanguageSavedValues[code])"
                                                    >
                                                        <flux:tooltip>
                                                            <flux:badge
                                                                size="sm"
                                                                color="green"
                                                                icon="handshake"
                                                                icon-variant="outline"
                                                            >{{ __('Already established') }}</flux:badge>
                                                            <x-translation-workbench::ui.common.tooltip-content
                                                                :heading="__('Already established')"
                                                                :text="__(
                                                                    'This translation has already been established.',
                                                                )"
                                                            />
                                                        </flux:tooltip>
                                                    </span>
                                                @endif
                                                <flux:tooltip>
                                                    <flux:badge
                                                        class="tabular-nums"
                                                        tabindex="0"
                                                        size="sm"
                                                        :color="isset($context['revision']['id']) ? 'green' : 'zinc'"
                                                        :icon="isset($context['revision']['id']) ? 'save-check' : 'save-off'"
                                                        icon-variant="outline"
                                                    >
                                                        {{ isset($context['revision']['id'])
                                                            ? __('Saved revision #:id', ['id' => $context['revision']['id']])
                                                            : __('No saved revision') }}
                                                    </flux:badge>
                                                    <x-translation-workbench::ui.common.tooltip-content
                                                        :heading="__('Saved translation revision')"
                                                        :text="__(
                                                            'The current saved translation revision for this key and the active target language (:locale). This is not a reason ID; unsaved input changes are not yet part of this revision.',
                                                            ['locale' => $locale],
                                                        )"
                                                    />
                                                </flux:tooltip>
                                            </div>
                                        </div>
                                        <flux:button.group>
                                            <flux:button>
                                                <flux:icon.circle-dot />
                                            </flux:button>
                                            <flux:select
                                                data-editor-error-target="reason"
                                                wire:model.live="reason"
                                                :invalid="$errors->has('reason')"
                                                variant="listbox"
                                                searchable
                                                clearable
                                                x-data="{ changeReasonSearch: '' }"
                                                :placeholder="__('Choose a reason')"
                                            >
                                                <x-slot name="search">
                                                    <flux:select.search x-model="changeReasonSearch" />
                                                </x-slot>
                                                <flux:select.option.create
                                                    x-on:click="$wire.openChangeReason(changeReasonSearch)"
                                                >
                                                    {{ __('translation-workbench.translation.create_a_translation_reason') }}
                                                </flux:select.option.create>
                                                @foreach ($changeReasonOptions as $changeReasonOption)
                                                    <flux:select.option
                                                        :value="$changeReasonOption"
                                                        icon="rocket"
                                                    >
                                                        <span
                                                            class="wrap-break-word whitespace-normal">{{ $changeReasonOption }}</span>
                                                    </flux:select.option>
                                                @endforeach
                                            </flux:select>
                                        </flux:button.group>

                                    </flux:field>
                                @endif
                            </flux:callout>
                        </div>

                        <div class="flex min-w-0 flex-wrap items-center justify-between gap-3 lg:col-span-2">
                            @if ($context['publication'] ?? null)
                                <flux:tooltip>
                                    <div class="inline-flex">
                                        <flux:button.group>
                                            <flux:button
                                                size="sm"
                                                color="green"
                                                variant="outline"
                                                square
                                                wire:click="openPublication('{{ $context['publication']['id'] }}')"
                                            >
                                                <flux:icon.check-check class="size-5" />
                                            </flux:button>
                                            <flux:button
                                                size="sm"
                                                color="green"
                                                variant="outline"
                                                wire:click="openPublication('{{ $context['publication']['id'] }}')"
                                            >
                                                {{ __('Latest publication for this key and locale') }} ·
                                                {{ __($context['publication']['state']) }}
                                            </flux:button>
                                        </flux:button.group>
                                    </div>
                                    <x-translation-workbench::ui.common.tooltip-content
                                        :heading="__('Latest publication')"
                                        :text="__(
                                            'Inspect the latest publication for this translation key and language, including its file results and status.',
                                        )"
                                    />
                                </flux:tooltip>
                            @endif
                            @if ($finding['status'] === 'active')
                                <div class="ml-auto flex flex-wrap items-center justify-end gap-3">
                                    <flux:tooltip>
                                        <div class="inline-flex">
                                            <flux:button.group>
                                                <flux:button
                                                    size="sm"
                                                    color="teal"
                                                    variant="outline"
                                                    square
                                                    wire:click="saveDraft"
                                                >
                                                    <flux:icon.save class="size-5" />
                                                </flux:button>
                                                <flux:button
                                                    size="sm"
                                                    color="teal"
                                                    variant="outline"
                                                    wire:click="saveDraft"
                                                >
                                                    {{ __('Save draft') }}
                                                </flux:button>
                                            </flux:button.group>
                                        </div>
                                        <x-translation-workbench::ui.common.tooltip-content
                                            :heading="__('Save draft')"
                                            :text="__(
                                                'Save the source text, main-language translation and selected language variants as drafts. A reason is required. This does not submit them for review or publish them.',
                                            )"
                                        />
                                    </flux:tooltip>

                                    @include('translation-workbench::livewire.translation-workbench.shared.submit-drafts')
                                </div>
                            @endif
                        </div>
                    </div>
                </flux:callout>

                @if ($context['review'] ?? null)
                    <flux:callout
                        icon="eye"
                        variant="outline"
                        :color="$context['review']['approved'] ? 'green' : 'amber'"
                    >
                        <flux:callout.heading>
                            {{ __('Revision review') }} #{{ $context['revision']['id'] }} ·
                            {{ $locale }}
                        </flux:callout.heading>
                        <div class="grid items-start gap-x-6 gap-y-3 lg:grid-cols-[minmax(0,1fr)_auto]">
                            <div class="min-w-0 space-y-2">
                                <flux:callout.text>
                                    {{ $context['review']['approved'] ? __('Approved for the current key and active source links.') : __('No current approval. Review is required before publication.') }}
                                </flux:callout.text>
                                <flux:callout.text>
                                    {{ __('Approval applies to this saved revision and all active findings using its key. A changed value, key name or set of active links requires a new review. Approval alone does not publish.') }}
                                </flux:callout.text>
                                @if ($context['review']['latest'])
                                    <x-translation-workbench::ui.common.details class="my-3">
                                        <x-translation-workbench::ui.common.details.item
                                            :label="__('Last decision')"
                                            :item="__($context['review']['latest']['decision'])"
                                        />
                                        <x-translation-workbench::ui.common.details.item
                                            class="tabular-nums"
                                            :label="__('Reviewer ID')"
                                            :item="'#' . $context['review']['latest']['actor_id']"
                                        />
                                        <x-translation-workbench::ui.common.details.item :label="__('Decision date')">
                                            <x-ui.date-time.date-time :value="$context['review']['latest']['occurred_at']" />
                                        </x-translation-workbench::ui.common.details.item>
                                        <x-translation-workbench::ui.common.details.item :label="__('ui.table.header.reason')">
                                            <x-translation-workbench::ui.common.text-preview
                                                :text="$context['review']['latest']['reason']"
                                                :heading="__('ui.table.header.reason')"
                                            />
                                        </x-translation-workbench::ui.common.details.item>
                                    </x-translation-workbench::ui.common.details>
                                @endif
                                @if ($finding['status'] === 'active')
                                    <flux:callout.text>
                                        {{ __('Preparing reserves the affected language file. No file is written until confirmation. Close unused runs to release their reservations.') }}
                                    </flux:callout.text>
                                @endif
                            </div>
                            <div class="grid items-start gap-2 justify-self-start lg:justify-self-end">
                                @if ($finding['status'] === 'active')
                                    <flux:tooltip class="w-full">
                                        <div class="flex w-full">
                                            <flux:button.group class="w-full">
                                                <flux:button
                                                    size="sm"
                                                    color="sky"
                                                    variant="outline"
                                                    square
                                                    wire:click="confirmReview(true)"
                                                >
                                                    <flux:icon
                                                        name="check"
                                                        size="5"
                                                    />
                                                </flux:button>
                                                <flux:button
                                                    class="flex-1"
                                                    size="sm"
                                                    color="sky"
                                                    variant="outline"
                                                    wire:click="confirmReview(true)"
                                                >
                                                    {{ __('Review and approve languages') }}
                                                </flux:button>
                                            </flux:button.group>
                                        </div>
                                        <x-translation-workbench::ui.common.tooltip-content
                                            :heading="__('Review and approve languages')"
                                            :text="__(
                                                'Choose saved language revisions to review and approve. Approval is required before publication; it does not write language files.',
                                            )"
                                        />
                                    </flux:tooltip>
                                    @if (($context['review']['latest']['decision'] ?? null) === 'approved')
                                        <flux:tooltip class="w-full">
                                            <div class="flex w-full">
                                                <flux:button.group class="w-full">
                                                    <flux:button
                                                        size="sm"
                                                        color="red"
                                                        variant="outline"
                                                        square
                                                        wire:click="confirmReview(false)"
                                                    >
                                                        <flux:icon.x-mark size="5" />
                                                    </flux:button>
                                                    <flux:button
                                                        size="sm"
                                                        color="red"
                                                        variant="outline"
                                                        wire:click="confirmReview(false)"
                                                    >
                                                        {{ __('Revoke approval') }}
                                                    </flux:button>
                                                </flux:button.group>
                                            </div>
                                            <x-translation-workbench::ui.common.tooltip-content
                                                :heading="__('Revoke approval')"
                                                :text="__(
                                                    'Review the current approval and confirm its revocation with a reason. This does not remove translations already written to language files.',
                                                )"
                                            />
                                        </flux:tooltip>
                                    @endif
                                @endif
                                @if ($finding['status'] === 'active')
                                    <div>
                                        <flux:tooltip class="w-full">
                                            <div class="flex w-full">
                                                <flux:button.group class="w-full">
                                                    <flux:button
                                                        size="sm"
                                                        color="fuchsia"
                                                        variant="outline"
                                                        square
                                                        wire:click="openPublicationSelection"
                                                    >
                                                        <flux:icon.language size="5" />
                                                    </flux:button>
                                                    <flux:button
                                                        class="flex-1"
                                                        size="sm"
                                                        color="fuchsia"
                                                        variant="outline"
                                                        wire:click="openPublicationSelection"
                                                    >
                                                        {{ __('Select languages for publication') }}
                                                    </flux:button>
                                                </flux:button.group>
                                            </div>
                                            <x-translation-workbench::ui.common.tooltip-content
                                                :heading="__('Select languages for publication')"
                                                :text="__(
                                                    'Choose approved language revisions and prepare a publication preview. Language files are written only after confirmation.',
                                                )"
                                            />
                                        </flux:tooltip>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </flux:callout>
                @endif
            @endif

            <flux:callout
                icon="timeline"
                heading="{{ __('ui.time.timeline') }}"
                :text="__('A chronological view of the translation key\'s history and related activities.')"
            >
                <flux:callout
                    class="mb-3"
                    color="green"
                    icon="link"
                >
                    <flux:accordion>
                        {{-- Linked Findings --}}
                        <flux:accordion.item
                            transition
                            wire:model.live="linkedFindingsOpen"
                        >
                            <flux:accordion.heading>
                                <flux:tooltip>
                                    <flux:callout.heading>
                                        {{ __('Linked findings') }} ({{ $context['usageCount'] }})
                                    </flux:callout.heading>
                                    <x-translation-workbench::ui.common.tooltip-content
                                        :heading="__('Linked findings')"
                                        :text="__(
                                            'Findings linked to the same translation key. This shows shared usage, not a chronological history.',
                                        )"
                                    />
                                </flux:tooltip>
                            </flux:accordion.heading>

                            <flux:accordion.content>
                                @if ($linkedFindings)
                                    {{-- Table --}}
                                    <flux:table container:class="max-h-80 overflow-x-auto mt-2 app-table-scrollbar">
                                        {{-- Table Header --}}
                                        <flux:table.columns
                                            class="app-table-header-rounded"
                                            sticky
                                        >
                                            {{-- Finding ID --}}
                                            <flux:table.column class="w-32">
                                                <flux:tooltip>
                                                    <flux:callout.heading class="ml-2">
                                                        {{ __('translation-workbench.finding.finding_id') }}
                                                    </flux:callout.heading>
                                                    <x-translation-workbench::ui.common.tooltip-content
                                                        :heading="__('translation-workbench.finding.finding_id')"
                                                        :text="__('The unique identifier of the finding.')"
                                                    />
                                                </flux:tooltip>
                                            </flux:table.column>
                                            {{-- Source --}}
                                            <flux:table.column>
                                                <flux:tooltip>
                                                    <flux:callout.heading>
                                                        {{ __('translation-workbench.source.source') }}
                                                    </flux:callout.heading>
                                                    <x-translation-workbench::ui.common.tooltip-content
                                                        :heading="__('translation-workbench.source.source')"
                                                        :text="__(
                                                            'The source file and line number of the finding.',
                                                        )"
                                                    />
                                                </flux:tooltip>
                                            </flux:table.column>
                                            {{-- Actions --}}
                                            <flux:table.column class="w-28">
                                                <flux:tooltip>
                                                    <flux:callout.heading>
                                                        {{ __('translation-workbench.action.actions') }}
                                                    </flux:callout.heading>
                                                    <x-translation-workbench::ui.common.tooltip-content
                                                        :heading="__('translation-workbench.action.actions')"
                                                        :text="__('Available actions for the finding.')"
                                                    />
                                                </flux:tooltip>
                                            </flux:table.column>
                                        </flux:table.columns>
                                        {{-- Table Rows --}}
                                        <flux:table.rows>
                                            @foreach ($linkedFindings as $usage)
                                                <flux:table.row :key="'usage-'.$usage['id']">
                                                    {{-- Finding ID --}}
                                                    <flux:table.cell>
                                                        <flux:callout.text class="ml-2">
                                                            #{{ $usage['id'] }}
                                                        </flux:callout.text>
                                                    </flux:table.cell>
                                                    {{-- Source --}}
                                                    <flux:table.cell class="whitespace-normal break-all">
                                                        <flux:callout.text>
                                                            {{ $usage['path'] }}:{{ $usage['source_line'] }}
                                                        </flux:callout.text>
                                                    </flux:table.cell>
                                                    {{-- Actions --}}
                                                    <flux:table.cell>
                                                        <flux:button.group>
                                                            <flux:button
                                                                size="sm"
                                                                icon="folder-open"
                                                                variant="outline"
                                                                square
                                                                wire:click="open({{ $usage['id'] }})"
                                                            >
                                                                <flux:icon.folder-open class="size-5" />
                                                            </flux:button>
                                                            <flux:button
                                                                size="sm"
                                                                variant="outline"
                                                                wire:click="open({{ $usage['id'] }})"
                                                            >
                                                                {{ __('translation-workbench.buttons.open') }}
                                                            </flux:button>
                                                        </flux:button.group>
                                                    </flux:table.cell>
                                                </flux:table.row>
                                            @endforeach
                                        </flux:table.rows>
                                    </flux:table>
                                    @if ($linkedFindings->hasPages())
                                        <flux:pagination :paginator="$linkedFindings" />
                                    @endif
                                @endif
                            </flux:accordion.content>
                        </flux:accordion.item>
                    </flux:accordion>
                </flux:callout>

                {{-- Recent Working History --}}
                <flux:callout
                    color="green"
                    icon="timeline"
                >
                    <flux:accordion>
                        <flux:accordion.item wire:model.live="findingHistoryOpen" wire:key="finding-history-{{ $selected }}">
                            <flux:accordion.heading>
                                <flux:tooltip>
                                    <flux:callout.heading>
                                        {{ __('Recent working history') }}
                                        ({{ __('Latest 50 events for this finding and its current key') }})
                                    </flux:callout.heading>
                                    <x-translation-workbench::ui.common.tooltip-content
                                        :heading="__('Recent working history')"
                                        :text="__(
                                            'The latest recorded work events for this finding and its current key: what changed, when, by whom and why, where recorded. This is a recent activity list, not the complete history.',
                                        )"
                                    />
                                </flux:tooltip>
                            </flux:accordion.heading>

                            <flux:accordion.content>
                                @if (! isset($context['history']))
                                    <flux:icon.loading wire:loading wire:target="findingHistoryOpen" />
                                @else
                                <flux:table container:class="mt-2 max-h-80 overflow-x-auto app-table-scrollbar">
                                    <flux:table.columns
                                        class="app-table-header-rounded"
                                        sticky
                                    >
                                        {{-- Table Header Column Predecessor --}}
                                        <flux:table.column>
                                            <flux:tooltip>
                                                <flux:callout.heading class="ml-2">
                                                    {{ __('Predecessor') }}
                                                </flux:callout.heading>
                                            </flux:tooltip>
                                            <x-translation-workbench::ui.common.tooltip-content
                                                :heading="__('Predecessor')"
                                                :text="__('The predecessor of this finding.')"
                                            />
                                        </flux:table.column>
                                        {{-- Table Header Column Event --}}
                                        <flux:table.column>
                                            <flux:tooltip>
                                                <flux:callout.heading class="ml-2">
                                                    {{ __('translation-workbench.event.event') }}
                                                </flux:callout.heading>
                                                <x-translation-workbench::ui.common.tooltip-content
                                                    :heading="__('translation-workbench.event.event')"
                                                    :text="__(
                                                        'The type of event that occurred for this finding and its current key.',
                                                    )"
                                                />
                                            </flux:tooltip>
                                        </flux:table.column>
                                        {{-- Table Header Column Successor --}}
                                        <flux:table.column>
                                            <flux:tooltip>
                                                <flux:callout.heading>
                                                    {{ __('Successor') }}
                                                </flux:callout.heading>
                                            </flux:tooltip>
                                            <x-translation-workbench::ui.common.tooltip-content
                                                :heading="__('Successor')"
                                                :text="__('The Successor of this finding.')"
                                            />
                                        </flux:table.column>
                                        {{-- Table Header Column When / who --}}
                                        <flux:table.column>
                                            <flux:tooltip>
                                                <flux:callout.heading>
                                                    {{ __('When / who') }}
                                                </flux:callout.heading>
                                                <x-translation-workbench::ui.common.tooltip-content
                                                    :heading="__('When / who')"
                                                    :text="__(
                                                        'The timestamp and user responsible for this finding event.',
                                                    )"
                                                />
                                            </flux:tooltip>
                                        </flux:table.column>
                                        {{-- Table Header Column Reason --}}
                                        <flux:table.column>
                                            <flux:tooltip>
                                                <flux:callout.heading>
                                                    {{ __('ui.table.header.reason') }}
                                                </flux:callout.heading>
                                                <x-translation-workbench::ui.common.tooltip-content
                                                    :heading="__('ui.table.header.reason')"
                                                    :text="__('The reason for this finding event.')"
                                                />
                                            </flux:tooltip>
                                        </flux:table.column>
                                    </flux:table.columns>
                                    {{-- Table Rows --}}
                                    <flux:table.rows>
                                        @forelse ($context['history'] as $event)
                                            <flux:table.row :key="'event-'.$event['id']">
                                                {{-- Table Body Column Predecessor --}}
                                                <flux:table.cell>
                                                    @foreach ($event['successors'] ?? [] as $pair)
                                                        <flux:button.group class="ml-2">
                                                            <flux:button
                                                                size="xs"
                                                                color="fuchsia"
                                                                variant="filled"
                                                                wire:click="open({{ (int) $pair['predecessor'] }})"
                                                                :tooltip="__('Open predecessor finding')"
                                                            >
                                                                #{{ $pair['predecessor'] }}
                                                            </flux:button>
                                                            <flux:button
                                                                size="xs"
                                                                color="fuchsia"
                                                                variant="filled"
                                                                square
                                                                wire:click="open({{ (int) $pair['predecessor'] }})"
                                                                :tooltip="__('Open predecessor finding')"
                                                            >
                                                                <flux:icon.corner-down-left class="size-4" />
                                                            </flux:button>
                                                        </flux:button.group>
                                                    @endforeach
                                                </flux:table.cell>
                                                {{-- Table Body Column Event --}}
                                                <flux:table.cell>
                                                    <x-translation-workbench::ui.common.details
                                                        class="gap-y-1 whitespace-normal"
                                                        label-width="7rem"
                                                    >
                                                        <x-translation-workbench::ui.common.details.item
                                                            :label="__('translation-workbench.event.event')"
                                                            :item="__(
                                                                [
                                                                    'source_rewrite_reconciled' =>
                                                                        'Source replacement recorded',
                                                                    'source_movement_reconciled' =>
                                                                        'Source movement recorded',
                                                                    'scan_finding_moved' => 'Scanner: finding moved',
                                                                    'scan_finding_created' =>
                                                                        'Scanner: finding captured',
                                                                    'scan_finding_removed' =>
                                                                        'Scanner: finding archived',
                                                                ][$event['event_type']] ?? $event['event_type'],
                                                            )"
                                                        />
                                                        <x-translation-workbench::ui.common.details.item
                                                            class="break-all tabular-nums"
                                                            :label="str_starts_with(
                                                                $event['event_type'],
                                                                'scan_finding_',
                                                            )
                                                                ? __('Scan run ID')
                                                                : __('Event ID')"
                                                            :item="$event['id']"
                                                        />
                                                    </x-translation-workbench::ui.common.details>
                                                </flux:table.cell>
                                                {{-- Table Body Column Successor --}}
                                                <flux:table.cell>
                                                    @foreach ($event['successors'] ?? [] as $pair)
                                                        <flux:button.group>
                                                            <flux:button
                                                                size="xs"
                                                                color="sky"
                                                                variant="filled"
                                                                square
                                                                wire:click="open({{ (int) $pair['successor'] }})"
                                                                :tooltip="__('Open successor finding')"
                                                            >
                                                                <flux:icon.corner-up-right class="size-4" />
                                                            </flux:button>
                                                            <flux:button
                                                                size="xs"
                                                                color="sky"
                                                                variant="filled"
                                                                wire:click="open({{ (int) $pair['successor'] }})"
                                                                :tooltip="__('Open successor finding')"
                                                            >
                                                                #{{ $pair['successor'] }}
                                                            </flux:button>
                                                        </flux:button.group>
                                                    @endforeach
                                                </flux:table.cell>
                                                {{-- Table Body Column When / Who --}}
                                                <flux:table.cell>
                                                    <flux:callout.text>
                                                        <x-ui.date-time.date-time :value="$event['occurred_at']" /> ·
                                                        {{ $event['actor_id'] ? '#' . $event['actor_id'] : __('Scanner') }}
                                                    </flux:callout.text>
                                                </flux:table.cell>
                                                {{-- Reason --}}
                                                <flux:table.cell class="whitespace-normal">
                                                    <flux:callout.text>
                                                        {{ $event['actor_id'] === null ? __($event['reason']) : $event['reason'] }}
                                                    </flux:callout.text>
                                                </flux:table.cell>
                                            </flux:table.row>
                                        @empty
                                            <flux:table.row>
                                                <flux:table.cell colspan="3">
                                                    <flux:callout.text>
                                                        {{ __('No working events yet.') }}
                                                    </flux:callout.text>
                                                </flux:table.cell>
                                            </flux:table.row>
                                        @endforelse
                                    </flux:table.rows>
                                </flux:table>
                                @endif
                            </flux:accordion.content>
                        </flux:accordion.item>
                    </flux:accordion>
                </flux:callout>
            </flux:callout>
        </div>
    @endif
</flux:modal>
