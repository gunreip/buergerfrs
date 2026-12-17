@php
    $contextLabels = [
        'blade_echo' => __('Blade echo'),
        'blade_bound_attribute' => __('Bound Blade attribute'),
    ];
    $storedById = array_column($positionGroup['stored'], null, 'id');
    $showKeys = array_filter(array_column($positionGroup['stored'], 'key_id')) !== [];
    $showContexts =
        array_intersect(array_keys($contextLabels), [
            ...array_column($positionGroup['stored'], 'captured_context'),
            ...array_column($positionGroup['current'], 'context'),
        ]) !== [];
    $showAttributes =
        array_filter([
            ...array_column($positionGroup['stored'], 'attribute_name'),
            ...array_column($positionGroup['current'], 'attribute_name'),
        ]) !== [];
@endphp
<div class="grid gap-4 lg:grid-cols-2">
    <flux:callout
        class="min-w-0 space-y-2 [&>div]:min-w-0"
        color="sky"
        icon="bell-dot"
        heading="{{ __('Active findings (:count)', ['count' => count($positionGroup['stored'])]) }}"
    >
        <x-translation-workbench::ui.common.details label-width="min(12rem, 35%)">
            <x-translation-workbench::ui.common.details.item label="{{ __('admin.translation_list.modal.path') }}">
                <x-translation-workbench::ui.common.path-preview
                    :path="$finding['path']"
                    :length="70"
                    side="right"
                    :vsc="false"
                />
            </x-translation-workbench::ui.common.details.item>
        </x-translation-workbench::ui.common.details>

        @foreach ($positionGroup['stored'] as $record)
            <flux:callout
                class="min-w-0 [&>div]:min-w-0"
                :color="$record['confirmed'] ? 'green' : 'zinc'"
                icon="file-scan"
            >
                <x-translation-workbench::ui.common.details label-width="min(12rem, 35%)">
                    <x-translation-workbench::ui.common.details.item
                        class="flex min-h-6 items-center tabular-nums"
                        :label="__('translation-workbench.finding.finding_id')"
                        item="#{{ $record['id'] }}"
                    />
                    <x-translation-workbench::ui.common.details.item
                        class="flex flex-wrap items-center gap-2 tabular-nums"
                        :label="__('translation-workbench.line.line_column')"
                    >
                        <flux:callout.text class="tabular-nums">
                            {{ $record['source_line'] }}:{{ $record['source_column'] }}
                        </flux:callout.text>
                        <x-translation-workbench::ui.common.vsc-link
                            :path="$finding['path']"
                            :line="$record['source_line']"
                            :column="$record['source_column']"
                        />
                        @if ((int) $record['id'] === (int) $finding['id'])
                            <flux:badge
                                size="sm"
                                color="sky"
                                icon="scan-search"
                            >{{ __('Selected finding') }}</flux:badge>
                        @elseif (!$record['confirmed'])
                            <flux:button.group inset>
                                <flux:button
                                    size="xs"
                                    variant="outline"
                                    square
                                    wire:click="inspectCompetingSourceFinding({{ $record['id'] }})"
                                >
                                    <flux:icon.file-search class="size-4" />
                                </flux:button>
                                <flux:button
                                    size="xs"
                                    variant="outline"
                                    wire:click="inspectCompetingSourceFinding({{ $record['id'] }})"
                                >
                                    {{ __('Inspect finding') }}
                                </flux:button>
                            </flux:button.group>
                        @endif
                    </x-translation-workbench::ui.common.details.item>

                    @include(
                        'translation-workbench::livewire.translation-workbench.scan.position-metadata',
                        [
                            'keyId' => $record['key_id'],
                            'capturedAt' => $record['captured_at'] ?? null,
                            'sourceContext' => $record['captured_context'] ?? null,
                            'attributeName' => $record['attribute_name'] ?? null,
                            'fieldBinding' => $record['field_binding'] ?? null,
                        ]
                    )
                </x-translation-workbench::ui.common.details>
                @if (isset($record['snippet_finding']) && $record['snippet_finding'] !== (int) $record['id'])
                    <flux:callout.text>
                        {{ __('Earlier finding #:id at :position', ['id' => $record['snippet_finding'], 'position' => $record['snippet_position']]) }}
                    </flux:callout.text>
                @endif
                @php
                    $lines = $record['lines'] ?? [];
                    $expression = $record['raw_expression'] ?? $finding['raw_expression'];
                @endphp
                @if ($lines === [] && $expression !== '')
                    <flux:callout.text>
                        {{ __('Only the captured expression is available. The surrounding source lines could not be recovered.') }}
                    </flux:callout.text>
                    @php
                        foreach (explode("\n", $expression) as $offset => $line) {
                            $lines[] = [
                                'number' => $record['source_line'] + $offset,
                                'before' => '',
                                'match' => $line,
                                'after' => '',
                                'focus' => true,
                            ];
                        }
                    @endphp
                @endif
                @php
                    $windowCheck = $windowChecks[$record['id']] ?? null;
                    $windowMatch = array_search($record['id'], $windowTargets, true);
                    $windowColor = match (true) {
                        $windowMatch !== false => 'cyan',
                        $windowCheck === 'different' => 'red',
                        $windowCheck !== null => 'amber',
                        default => null,
                    };
                @endphp
                @if ($windowCheck)
                    <flux:callout :color="$windowColor" class="my-2">
                        <flux:callout.heading>{{ __('Matching evidence') }}</flux:callout.heading>
                        <flux:callout.text>
                            {{ match ($windowCheck) {
                                'unique' => $windowMatch !== false
                                    ? __('The expression, column, source line and adjacent lines match only at :position. The scan will move this finding.', ['position' => $windowMatch])
                                    : __('The source window matches, but the destination is blocked.'),
                                'different' => __('No remaining call matches the source line, adjacent lines and column together.'),
                                'reformatted' => __('A differently formatted call may still belong to one of these findings.'),
                                'incomplete' => __('At least one historical source window is unavailable.'),
                                'incompatible' => __('The matching call is blocked or its source context differs.'),
                                default => __('Multiple findings or positions share the same source window.'),
                            } }}
                            @if (in_array($record['id'], $plannedSurplus, true))
                                {{ __('The scan will archive this finding because all current occurrences are accounted for.') }}
                            @endif
                        </flux:callout.text>
                    </flux:callout>
                @endif
                <x-translation-workbench::ui.common.source-code
                    :window-color="($record['snippet_finding'] ?? null) === (int) $record['id'] ? $windowColor : null"
                    :lines="$lines"
                />
            </flux:callout>
        @endforeach
    </flux:callout>

    <flux:callout
        class="min-w-0 space-y-2 [&>div]:min-w-0"
        color="sky"
        icon="scan-search"
        heading="{{ __('Current occurrences (:count)', ['count' => count($positionGroup['current'])]) }}"
    >
        <x-translation-workbench::ui.common.details label-width="min(12rem, 35%)">
            <x-translation-workbench::ui.common.details.item label="{{ __('admin.translation_list.modal.path') }}">
                <x-translation-workbench::ui.common.path-preview
                    :path="$finding['path']"
                    :length="70"
                    side="right"
                    :vsc="false"
                />
            </x-translation-workbench::ui.common.details.item>
        </x-translation-workbench::ui.common.details>
        @foreach ($positionGroup['current'] as $coordinate => $position)
            @php
                $matchedRecord =
                    count($position['confirmed']) === 1 ? $storedById[$position['confirmed'][0]] ?? null : null;
            @endphp
            <flux:callout
                class="min-w-0 [&>div]:min-w-0"
                color="zinc"
                icon="file-scan"
            >
                <x-translation-workbench::ui.common.details label-width="min(12rem, 35%)">
                    <x-translation-workbench::ui.common.details.item
                        class="flex min-h-6 flex-wrap items-center gap-2 tabular-nums"
                        :label="__('translation-workbench.finding.finding_id')"
                    >
                        @foreach ($position['occupants'] as $id)
                            <flux:button.group>
                                <flux:button
                                    size="xs"
                                    variant="filled"
                                    color="sky"
                                    square
                                    wire:click="inspectSourcePositionOccupant({{ $id }})"
                                >
                                    <flux:icon.square-dashed-plus class="size-4" />
                                </flux:button>
                                <flux:button
                                    size="xs"
                                    variant="filled"
                                    color="sky"
                                    wire:click="inspectSourcePositionOccupant({{ $id }})"
                                >
                                    {{ in_array($id, $position['confirmed'], true)
                                        ? __('Finding #:id matches here', ['id' => $id])
                                        : __('translation-workbench.finding.occupied_by_finding_id', ['id' => $id]) }}
                                </flux:button>
                            </flux:button.group>
                        @endforeach
                        @if ($position['occupants'] === [])
                            <flux:badge
                                size="sm"
                                color="zinc"
                                icon="siren-off"
                                icon-variant="outline"
                            >{{ __('No active finding here') }}</flux:badge>
                        @endif
                    </x-translation-workbench::ui.common.details.item>
                    <x-translation-workbench::ui.common.details.item
                        class="flex flex-wrap items-center gap-2 tabular-nums"
                        :label="__('translation-workbench.line.line_column')"
                    >
                        <flux:callout.text>{{ $coordinate }}</flux:callout.text>
                        <x-translation-workbench::ui.common.vsc-link
                            :path="$finding['path']"
                            :line="$position['line']"
                            :column="$position['column']"
                        />
                        @if ($position['occupants'] === [])
                            @if (isset($moveTargets[$coordinate]) || isset($windowTargets[$coordinate]))
                                <flux:badge
                                    size="sm"
                                    color="sky"
                                    icon="arrow-right-circle"
                                    icon-variant="outline"
                                >{{ __('Move finding #:id here on save', ['id' => $moveTargets[$coordinate] ?? $windowTargets[$coordinate]]) }}
                                </flux:badge>
                            @elseif (isset($plannedNew[$coordinate]))
                                <flux:badge
                                    size="sm"
                                    color="sky"
                                    icon="save-plus"
                                    icon-variant="outline"
                                >{{ __('New occurrence — create finding on save') }}</flux:badge>
                            @elseif ($sourcePositionChoice === 'moved' && $sourcePositionTarget === $coordinate)
                                <flux:badge
                                    size="sm"
                                    color="green"
                                    icon="square-check-big"
                                    icon-variant="outline"
                                >{{ __('Selected position') }}</flux:badge>
                            @elseif (!$plannedMoves && $sourceComparison['decision']['can_move'])
                                <flux:button.group>
                                    <flux:button
                                        size="xs"
                                        variant="outline"
                                        square
                                        wire:click="selectSourcePosition({{ $position['line'] }}, {{ $position['column'] }})"
                                    >
                                        <flux:icon.mouse-pointer-click class="size-4" />
                                    </flux:button>
                                    <flux:button
                                        size="xs"
                                        variant="outline"
                                        wire:click="selectSourcePosition({{ $position['line'] }}, {{ $position['column'] }})"
                                    >
                                        {{ __('translation-workbench.occurrence.select_this_occurrence') }}
                                    </flux:button>
                                </flux:button.group>
                            @endif
                        @endif
                    </x-translation-workbench::ui.common.details.item>
                    @include(
                        'translation-workbench::livewire.translation-workbench.scan.position-metadata',
                        [
                            'keyId' => $matchedRecord['key_id'] ?? null,
                            'capturedAt' => $sourceComparison['observed_at'] ?? null,
                            'captureLabel' => __('Occurrence captured at'),
                            'sourceContext' => $position['context'] ?? null,
                            'attributeName' => $position['attribute_name'] ?? null,
                            'fieldBinding' => $position['field_binding'] ?? null,
                        ]
                    )
                </x-translation-workbench::ui.common.details>
                <x-translation-workbench::ui.common.source-code
                    :window-color="isset($windowTargets[$coordinate]) ? 'cyan' : ($windowChecks && !$position['confirmed'] ? 'amber' : null)"
                    :lines="$position['lines'] ?? []"
                    :text="$position['snippet'] ?? ''"
                />
            </flux:callout>
        @endforeach
    </flux:callout>
</div>
