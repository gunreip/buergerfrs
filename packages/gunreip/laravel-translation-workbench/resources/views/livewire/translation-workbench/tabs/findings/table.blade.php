<div class="flex flex-wrap justify-end gap-2">
    @if ($status === 'shared_candidates')
        <flux:button.group>
            <flux:button
                size="sm"
                variant="outline"
                color="sky"
                square
                wire:click="openLinkedCandidates"
            >
                <flux:icon.link class="size-5" />
            </flux:button>
            <flux:button
                size="sm"
                variant="outline"
                color="sky"
                wire:click="openLinkedCandidates"
            >
                {{ __('translation-workbench.candidates.automatic_workflow_shared_candidates') }}
            </flux:button>
        </flux:button.group>
    @endif
    @include('translation-workbench::livewire.translation-workbench.shared.scan-actions')
</div>

{{-- Table Findings --}}
<flux:table container:class="max-h-120 overflow-auto app-table-scrollbar">
    {{-- Table Header --}}
    <flux:table.columns
        class="app-table-header-rounded"
        sticky
    >
        {{-- Table Header Column Finding ID --}}
        <flux:table.column
            sortable
            :sorted="$findingsSort === 'id'"
            :direction="$findingsDirection"
            wire:click="sortFindings('id')"
        >
            <flux:tooltip>
                <flux:callout.heading class="ml-2">
                    {{ __('translation-workbench.finding.finding') }}
                </flux:callout.heading>
                <x-translation-workbench::ui.common.tooltip-content
                    :heading="__('translation-workbench.finding.finding_id')"
                    :text="__('Sort by finding ID. This column will show the unique finding ID for each finding.')"
                />
            </flux:tooltip>
        </flux:table.column>
        {{-- Table Header Column Source --}}
        <flux:table.column
            sortable
            :sorted="$findingsSort === 'source'"
            :direction="$findingsDirection"
            wire:click="sortFindings('source')"
        >
            <flux:tooltip>
                <flux:callout.heading>
                    {{ __('translation-workbench.source.source') }}
                </flux:callout.heading>
                <x-translation-workbench::ui.common.tooltip-content
                    :heading="__('translation-workbench.source.source')"
                    :text="__(
                        'Sort by source. This column will show the source file and line number:column for each finding.',
                    )"
                />
            </flux:tooltip>
        </flux:table.column>
        {{-- Table Header Column Open in VSC --}}
        <flux:table.column align="center">
            <flux:tooltip>
                <flux:callout.heading>
                    {{ __('translation-workbench.vsc.vsc') }}
                </flux:callout.heading>
                <x-translation-workbench::ui.common.tooltip-content
                    :heading="__('VSC (Visual Studio Code)')"
                    :text="__(
                        'Open source in VSC (Visual Studio Code). This will open the source file in Visual Studio Code using the configured editor.',
                    )"
                />
            </flux:tooltip>
        </flux:table.column>
        {{-- Table Header Column Captured expression --}}
        <flux:table.column
            sortable
            :sorted="$findingsSort === 'expression'"
            :direction="$findingsDirection"
            wire:click="sortFindings('expression')"
        >
            <flux:tooltip>
                <flux:callout.heading>
                    {{ __('translation-workbench.expression.captured_expression') }}
                </flux:callout.heading>
                <x-translation-workbench::ui.common.tooltip-content
                    :heading="__('translation-workbench.expression.captured_expression')"
                    :text="__(
                        'Sort by captured expressions. This column will show the captured expressions for the findigs.',
                    )"
                />
            </flux:tooltip>
        </flux:table.column>
        {{-- Table Header Column Suggested key --}}
        <flux:table.column
            sortable
            :sorted="$findingsSort === 'suggested_key'"
            :direction="$findingsDirection"
            wire:click="sortFindings('suggested_key')"
        >
            <flux:tooltip>
                <flux:callout.heading>
                    {{ __('translation-workbench.key.suggested_key') }}
                </flux:callout.heading>
                <x-translation-workbench::ui.common.tooltip-content
                    :heading="__('translation-workbench.key.suggested_key')"
                    :text="__(
                        'Immutable suggestion created when the finding was first captured. It does not mean a translation key has been assigned.',
                    )"
                />
            </flux:tooltip>
        </flux:table.column>
        {{-- Table Header Column Translation key --}}
        <flux:table.column
            sortable
            :sorted="$findingsSort === 'key'"
            :direction="$findingsDirection"
            wire:click="sortFindings('key')"
        >
            <flux:tooltip>
                <flux:callout.heading>
                    {{ __('translation-workbench.translation.translation_key') }}
                </flux:callout.heading>
                <x-translation-workbench::ui.common.tooltip-content
                    :heading="__('translation-workbench.translation.translation_key')"
                    :text="__('This column will show the assigned translation keys for the findings.')"
                />
            </flux:tooltip>
        </flux:table.column>
        {{-- Table Header Column Status --}}
        <flux:table.column>
            <flux:tooltip>
                <flux:callout.heading>
                    {{ __('ui.state.status') }}
                </flux:callout.heading>
                <x-translation-workbench::ui.common.tooltip-content
                    :heading="__('ui.state.status')"
                    :text="__(
                        'This column will show the status of the findings. It can be active, archived, or deleted.',
                    )"
                />
            </flux:tooltip>
        </flux:table.column>
        {{-- Table Header Column Action --}}
        <flux:table.column
            class="w-36"
            align="center"
        >
            <flux:tooltip>
                <flux:callout.heading>
                    {{ __('translation-workbench.action.action') }}
                </flux:callout.heading>
                <x-translation-workbench::ui.common.tooltip-content
                    :heading="__('translation-workbench.action.action')"
                    :text="__(
                        'View the workflow status or open this finding to assign a translation key and edit translations. Archived findings open read-only.',
                    )"
                />
            </flux:tooltip>
        </flux:table.column>
    </flux:table.columns>
    {{-- Table Rows --}}
    <flux:table.rows>
        @forelse ($rows as $row)
            <flux:table.row :key="'finding-'.$row['id']">
                {{-- Table Row Column Finding ID --}}
                <flux:table.cell align="center">
                    <flux:callout.heading
                        class="text-right tabular-nums"
                        icon="key"
                    >
                        #{{ $row['id'] }}
                    </flux:callout.heading>
                    @if (in_array($status, ['active_compact', 'all_compact'], true) && ($row['compact_count'] ?? 1) > 1)
                        <flux:tooltip
                            :content="__('This row shows one representative finding. Switch to All to see each source separately.')"
                        >
                            <flux:badge
                                size="sm"
                                color="zinc"
                                icon="tally-5"
                            >{{ __('translation-workbench.blade-var-findings.count_findings', ['count' => $row['compact_count']]) }}
                            </flux:badge>
                        </flux:tooltip>
                    @endif
                </flux:table.cell>
                {{-- Table Row Column Source --}}
                <flux:table.cell class="max-w-md whitespace-normal break-all">
                    <x-translation-workbench::ui.common.text-preview
                        :mono="true"
                        :text="$row['path'] . ':' . $row['source_line'] . ':' . $row['source_column']"
                        :search="$search"
                        :case-sensitive="$searchCaseSensitive"
                        :whole-word="$searchWholeWord"
                        :length="50"
                        side="center"
                        :heading="__('translation-workbench.source.source')"
                    />
                </flux:table.cell>
                {{-- Table Row Column Open in VSC --}}
                <flux:table.cell align="center">
                    @if ($row['status'] === 'active' && $row['path'] !== '')
                        @php
                            $editorPath = str_replace(
                                '%2F',
                                '/',
                                rawurlencode(
                                    str_replace(
                                        '\\',
                                        '/',
                                        app(
                                            \Gunreip\TranslationWorkbench\Support\WorkbenchTestEnvironment::class,
                                        )->root() .
                                            '/' .
                                            $row['path'],
                                    ),
                                ),
                            );
                            $editorUrl =
                                'vscode://vscode-remote/wsl+' .
                                rawurlencode((string) config('translation-workbench.editor.vscode_wsl_distro')) .
                                $editorPath;
                            if ($row['source_line']) {
                                $editorUrl .= ':' . (int) $row['source_line'];
                                if ($row['source_column']) {
                                    $editorUrl .= ':' . (int) $row['source_column'];
                                }
                            }
                        @endphp
                        <flux:tooltip>
                            <flux:button
                                type="button"
                                size="xs"
                                color="sky"
                                variant="ghost"
                                square
                                :href="$editorUrl"
                                :aria-label="__('translation-workbench.source.open_source_in_vs_code')"
                            >
                                <flux:icon.external-link class="size-5" />
                            </flux:button>
                            <x-translation-workbench::ui.common.tooltip-content
                                :heading="__('translation-workbench.source.open_source_in_vs_code')"
                                :text="[__('Open the source file in VS Code using the configured editor.')]"
                            >
                                <x-translation-workbench::ui.common.path-preview
                                    :vsc="false"
                                    :path="$editorUrl"
                                    :tooltip="false"
                                    :length="60"
                                    side="center"
                                />
                            </x-translation-workbench::ui.common.tooltip-content>
                        </flux:tooltip>
                    @else
                        <span
                            class="inline-block items-center justify-center"
                            aria-hidden="true"
                        >
                            <flux:tooltip toggleable>
                                <flux:button
                                    variant="subtle"
                                    color="red"
                                    size="xs"
                                    square
                                >
                                    <flux:icon.x class="size-5" />
                                </flux:button>
                                <x-translation-workbench::ui.common.tooltip-content
                                    :heading="__('Source not available anymore')"
                                    :text="[__('This source code has been deleted and is no longer available.')]"
                                />
                            </flux:tooltip>
                        </span>
                    @endif
                </flux:table.cell>
                {{-- Table Row Column Captured Expression --}}
                <flux:table.cell class="wrap-break-word max-w-md whitespace-normal">
                    <x-translation-workbench::ui.common.text-preview
                        :mono="true"
                        :heading="__('translation-workbench.expression.captured_expression')"
                        :text="$row['raw_expression']"
                        :search="$search"
                        :case-sensitive="$searchCaseSensitive"
                        :whole-word="$searchWholeWord"
                        :length="120"
                        side="center"
                    />
                    <x-translation-workbench::ui.common.nested-call-badges
                        :parents="$row['nested_parents'] ?? []"
                        :members="$row['nested_members'] ?? []"
                    />
                </flux:table.cell>
                {{-- Table Row Column Suggested Key --}}
                <flux:table.cell class="max-w-sm whitespace-normal break-all">
                    @if (($row['suggested_key'] ?? '') !== '')
                        <x-translation-workbench::ui.common.text-preview
                            :mono="true"
                            :heading="__('translation-workbench.key.suggested_key')"
                            :text="$row['suggested_key']"
                            :length="60"
                            side="center"
                        />
                    @else
                        <flux:tooltip
                            :content="__('translation-workbench.finding.capture_inconsistency_this_finding_has_no_suggested_key')"
                        >
                            <flux:badge
                                size="sm"
                                color="red"
                                icon="exclamation"
                            >{{ __('Missing suggested key') }}</flux:badge>
                        </flux:tooltip>
                    @endif
                </flux:table.cell>
                {{-- Table Row Column Translation Key --}}
                <flux:table.cell class="max-w-sm whitespace-normal break-all">
                    @if ($row['key_id'])
                        <x-translation-workbench::ui.common.text-preview
                            :mono="true"
                            :prefix-key="'#' . $row['key_id']"
                            :heading="__('translation-workbench.translation.key.translation-key')"
                            :text="$row['full_name']"
                            :search="$search"
                            :case-sensitive="$searchCaseSensitive"
                            :whole-word="$searchWholeWord"
                            :length="80"
                            side="center"
                        />
                    @else
                        <flux:tooltip toggleable>
                            <flux:badge
                                as="button"
                                size="sm"
                                color="amber"
                                icon="shield-exclamation-point"
                                label="{{ __('translation-workbench.assigned.not_assigned') }}"
                            />
                            <x-translation-workbench::ui.common.tooltip-content
                                heading="{{ __('translation-workbench.assigned.not_assigned') }}"
                                :text="[__('This finding has not been assigned a translation key.')]"
                            />
                        </flux:tooltip>
                    @endif
                </flux:table.cell>
                {{-- Table Row Column Shared / UI candidate: informational only --}}
                <flux:table.cell class="whitespace-normal">
                    @if ($row['status'] !== 'active')
                        <div class="flex flex-col items-start gap-2">
                            <flux:tooltip toggleable>
                                <flux:badge
                                    class="hover:cursor-pointer"
                                    as="button"
                                    size="sm"
                                    color="zinc"
                                    icon="package"
                                    label="{{ __('translation-workbench.archived.archived') }}"
                                />
                                <flux:tooltip.content class="max-w-24 space-y-2 hyphens-auto text-justify">
                                    <p>
                                        {{ __('translation-workbench.archived.archived') }}
                                    </p>
                                    <p class="mt-3 tabular-nums dark:text-zinc-300">
                                        {{ __('This finding is no longer active cause it has been deleted from the system. This finding is archived.') }}
                                    </p>
                                </flux:tooltip.content>
                            </flux:tooltip>
                            @if ($row['successor_id'] ?? null)
                                @php
                                    $successorTooltip =
                                        ($row['successor_kind'] ?? '') === 'nested_updated'
                                            ? __(
                                                'A nested replacement updated the recorded expression of this enclosing call.',
                                            )
                                            : __(
                                                'translation-workbench.finding.the_successor_finding_replaces_this_archived_finding',
                                            );
                                @endphp
                                <flux:tooltip toggleable>
                                    <flux:badge
                                        class="hover:cursor-pointer"
                                        as="button"
                                        size="sm"
                                        color="amber"
                                        label="{{ match ($row['successor_kind'] ?? '') {
                                            'nested_updated' => __('Enclosing call updated'),
                                            'moved' => __('translation-workbench.moved.moved'),
                                            default => __('translation-workbench.replaced.replaced'),
                                        } }}"
                                    />
                                    <x-translation-workbench::ui.common.tooltip-content
                                        :heading="__('Successor finding: #:id', ['id' => $row['successor_id']])"
                                        :text="$successorTooltip"
                                    />
                                </flux:tooltip>
                            @elseif (($row['retired_reason'] ?? '') === 'Absent from completed scan inventory')
                                <flux:tooltip toggleable>
                                    <flux:badge
                                        class="hover:cursor-pointer"
                                        as="button"
                                        size="sm"
                                        color="zinc"
                                        icon="x"
                                        label="{{ __('translation-workbench.deleted.deleted') }}"
                                    />
                                    <x-translation-workbench::ui.common.tooltip-content
                                        heading="{{ __('translation-workbench.deleted.deleted') }}"
                                        :text="[
                                            __(
                                                'The source occurrence was absent from the completed scan. The archived record is retained.',
                                            ),
                                        ]"
                                    />
                                </flux:tooltip>
                            @endif
                        </div>
                    @else
                        <div class="flex flex-col items-start gap-2">
                            @if (!in_array($status, ['open', 'active', 'active_compact', 'shared_candidates'], true))
                                <flux:badge
                                    size="sm"
                                    color="zinc"
                                    icon="square-activity"
                                >{{ __('translation-workbench.active.active') }}</flux:badge>
                            @endif
                            @include(
                                'translation-workbench::livewire.translation-workbench.shared.finding-workflow-status',
                                ['workflowFinding' => $row]
                            )
                            @include(
                                'translation-workbench::livewire.translation-workbench.shared.finding-candidates',
                                [
                                    'candidateFinding' => $row['id'],
                                    'showCandidateCount' => in_array(
                                        $status,
                                        ['active_compact', 'all_compact'],
                                        true),
                                    'candidateDisplayCount' => in_array(
                                        $status,
                                        ['active_compact', 'all_compact'],
                                        true)
                                        ? (int) $row['compact_count']
                                        : null,
                                ]
                            )
                            @include(
                                'translation-workbench::livewire.translation-workbench.shared.linked-candidates',
                                [
                                    'summary' => $sharedSummaries[$row['id']] ?? [],
                                    'asBadge' => true,
                                ]
                            )
                        </div>
                    @endif
                </flux:table.cell>
                {{-- Table Row Column Action --}}
                <flux:table.cell>
                    <div class="flex justify-start gap-1">
                        {{-- Button Workflow Status --}}
                        <flux:tooltip>
                            <flux:button
                                size="sm"
                                variant="outline"
                                square
                                wire:click="openWorkflowStatus({{ $row['id'] }})"
                                :aria-label="__('translation-workbench.workflow.workflow_status')"
                            >
                                <flux:icon.queue-list size="5" />
                            </flux:button>
                            <x-translation-workbench::ui.common.tooltip-content
                                :heading="__('translation-workbench.workflow.workflow_status')"
                                :text="__(
                                    'translation-workbench.workflow.view_the_workflow_status_for_this_finding',
                                )"
                            />
                        </flux:tooltip>
                        @if ($testToken === '' && !empty($row['key_id']))
                            <x-translation-workbench::ui.common.working-history-link
                                :finding="$row['id']"
                                :locale="$tabCountTarget"
                            />
                        @endif
                        {{-- Button Edit Finding --}}
                        <flux:tooltip>
                            <flux:button.group>
                                <flux:button
                                    size="sm"
                                    variant="filled"
                                    color="sky"
                                    square
                                    wire:click="open({{ $row['id'] }})"
                                >
                                    <flux:icon.package-open class="size-5" />
                                </flux:button>
                                <flux:button
                                    size="sm"
                                    variant="filled"
                                    color="sky"
                                    wire:click="open({{ $row['id'] }})"
                                >
                                    {{ __('translation-workbench.finding.edit_finding') }}
                                </flux:button>
                            </flux:button.group>
                            <x-translation-workbench::ui.common.tooltip-content
                                heading="{{ __('translation-workbench.buttons.open') }}"
                                :text="[
                                    __('Open the Edit finding modal for editing finding ID #:id.', [
                                        'id' => $row['id'],
                                    ]),
                                ]"
                            />
                        </flux:tooltip>
                    </div>
                </flux:table.cell>
            </flux:table.row>
        @empty
            {{-- Table Row Empty --}}
            <flux:table.row>
                {{-- Table Row Column Empty --}}
                <flux:table.cell colspan="8">
                    <flux:callout.text>
                        {{ __('translation-workbench.findings.no_findings_match_these_filters') }}
                    </flux:callout.text>
                </flux:table.cell>
            </flux:table.row>
        @endforelse
    </flux:table.rows>
</flux:table>

<flux:pagination :paginator="$rows" />
