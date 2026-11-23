@php
    $contextLabels = [
        'blade_echo' => __('Blade echo'),
        'blade_bound_attribute' => __('Bound Blade attribute'),
    ];
@endphp
<div class="grid gap-4 lg:grid-cols-2">
    <flux:callout
        class="min-w-0 space-y-2"
        color="sky"
        icon="bell-dot"
        heading="{{ __('Active findings (:count)', ['count' => count($positionGroup['stored'])]) }}"
    >
        @foreach ($positionGroup['stored'] as $record)
            <flux:callout
                :color="$record['confirmed'] ? 'green' : 'zinc'"
                :icon="$record['confirmed'] ? 'circle-check' : null"
                {{-- heading="{{ __('Source comparsion for') }} #{{ $record['id'] }}" --}}
                icon="file-scan"
            >
                <x-translation-workbench::ui.common.details>
                    <x-translation-workbench::ui.common.details.item
                        label="{{ __('Source comparsion for') }}"
                        item="#{{ $record['id'] }}"
                    />
                    <x-translation-workbench::ui.common.details.item
                        class="flex flex-wrap items-center gap-2 tabular-nums"
                        label="{{ _('Line:Pos') }}"
                    >
                        {{-- <div class="flex items-center justify-between"> --}}
                        {{ $record['source_line'] }}:{{ $record['source_column'] }}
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
                        {{-- </div> --}}
                    </x-translation-workbench::ui.common.details.item>

                    @if ($record['key_id'] !== null)
                        <x-translation-workbench::ui.common.details.item
                            class="tabular-nums"
                            :label="__('Key ID')"
                            :item="'#' . $record['key_id']"
                        />
                    @endif
                    @if (!empty($record['captured_at']))
                        <x-translation-workbench::ui.common.details.item
                            class="flex flex-wrap items-baseline gap-x-2"
                            :label="__('Position captured by scan at')"
                        >
                            <x-ui.date-time.date-time :value="$record['captured_at']" />
                            <x-ui.date-time.ago :value="$record['captured_at']" />
                        </x-translation-workbench::ui.common.details.item>
                    @endif
                    <x-translation-workbench::ui.common.details.item
                        class="flex flex-wrap items-baseline gap-x-2"
                        :label="__('Source context')"
                    >
                        @if (isset($record['snippet']))
                            @if (isset($record['snippet_finding']) && $record['snippet_finding'] !== (int) $record['id'])
                                <flux:callout.text>
                                    {{ __('Earlier finding #:id at :position', ['id' => $record['snippet_finding'], 'position' => $record['snippet_position']]) }}
                                </flux:callout.text>
                            @endif
                            <pre class="overflow-x-auto rounded bg-zinc-100 px-2 py-1 text-xs dark:bg-zinc-950">{{ $record['snippet'] }}</pre>
                        @else
                            @if (isset($contextLabels[$record['captured_context'] ?? '']))
                                <flux:callout.text>
                                    {{ $contextLabels[$record['captured_context']] }}
                                </flux:callout.text>
                            @endif
                        @endif
                    </x-translation-workbench::ui.common.details.item>
                    <x-translation-workbench::ui.common.details.item :label="__('Raw expression')">
                        <flux:callout.text class="block break-all font-mono">
                            {{ $record['raw_expression'] ?? $finding['raw_expression'] }}
                        </flux:callout.text>
                    </x-translation-workbench::ui.common.details.item>

                    @if (!empty($record['attribute_name']))
                        <x-translation-workbench::ui.common.details.item :label="__('Attribute name')">
                            <flux:callout.text>
                                <code>{{ $record['attribute_name'] }}</code>
                                @if (!empty($record['field_binding']))
                                    · <code>wire:model="{{ $record['field_binding'] }}"</code>
                                @endif
                            </flux:callout.text>
                        </x-translation-workbench::ui.common.details.item>
                    @endif
                </x-translation-workbench::ui.common.details>
            </flux:callout>
        @endforeach
    </flux:callout>

    <flux:callout
        class="min-w-0 space-y-2 [&>div]:min-w-0"
        color="sky"
        icon="scan-search"
        heading="{{ __('Current occurrences (:count)', ['count' => count($positionGroup['current'])]) }}"
    >
        @foreach ($positionGroup['current'] as $coordinate => $position)
            <flux:callout
                class="min-w-0 [&>div]:min-w-0"
                color="zinc"
                icon="file-scan"
            >
                <x-translation-workbench::ui.common.details label-width="min(12rem, 35%)">
                    <x-translation-workbench::ui.common.details.item :label="__('translation-workbench.source.source_path')">
                        <x-translation-workbench::ui.common.source-position-link
                            :path="$finding['path']"
                            :line="$position['line']"
                            :column="$position['column']"
                        />
                    </x-translation-workbench::ui.common.details.item>
                    <x-translation-workbench::ui.common.details.item
                        class="flex flex-wrap items-center gap-2 tabular-nums"
                        :label="__('Line / column')"
                    >
                        <flux:callout.text>{{ $coordinate }}</flux:callout.text>
                        @foreach ($position['occupants'] as $id)
                            <flux:button
                                size="xs"
                                variant="ghost"
                                wire:click="inspectSourcePositionOccupant({{ $id }})"
                            >
                                {{ in_array($id, $position['confirmed'], true)
                                    ? __('Finding #:id matches here', ['id' => $id])
                                    : __('Occupied by finding #:id', ['id' => $id]) }}
                            </flux:button>
                        @endforeach
                        @if ($position['occupants'] === [])
                            <flux:badge
                                size="sm"
                                color="zinc"
                                icon="siren-off"
                                icon-variant="outline"
                            >{{ __('No active finding here') }}</flux:badge>
                            @if (isset($moveTargets[$coordinate]))
                                <flux:badge
                                    size="sm"
                                    color="sky"
                                    icon="arrow-right-circle"
                                    icon-variant="outline"
                                >{{ __('Move finding #:id here on save', ['id' => $moveTargets[$coordinate]]) }}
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
                                        {{ __('Select this occurrence') }}
                                    </flux:button>
                                </flux:button.group>
                            @endif
                        @endif
                    </x-translation-workbench::ui.common.details.item>
                    @if (isset($contextLabels[$position['context']]))
                        <x-translation-workbench::ui.common.details.item
                            :label="__('Source context')"
                            :item="$contextLabels[$position['context']]"
                        />
                    @endif
                </x-translation-workbench::ui.common.details>
                <x-translation-workbench::ui.common.source-code
                    :lines="$position['lines'] ?? []"
                    :text="$position['snippet'] ?? ''"
                />
            </flux:callout>
        @endforeach
    </flux:callout>
</div>
