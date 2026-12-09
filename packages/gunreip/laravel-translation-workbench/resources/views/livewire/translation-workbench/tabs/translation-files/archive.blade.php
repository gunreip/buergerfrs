<div>
    @php
        $statusLabel = fn (string $state) => match ($state) {
            'verified' => __('Checksum verified'),
            'missing' => __('Archive file missing'),
            'mismatch' => __('Archive checksum mismatch'),
            'unlinked' => __('No Workbench record'),
            'active_missing' => __('The original file is currently absent.'),
            'comparison_unavailable' => __('The current file and archive could not be compared.'),
            default => __('Archive file unavailable'),
        };
    @endphp

    <flux:callout color="sky" icon="archive-box" :heading="__('Language file archive')">
        <div class="mt-4 overflow-x-auto">
            <flux:table :paginate="$rows">
                <flux:table.columns>
                    <flux:table.column>{{ __('Original file') }}</flux:table.column>
                    <flux:table.column>{{ __('Language') }}</flux:table.column>
                    <flux:table.column>{{ __('Removal type') }}</flux:table.column>
                    <flux:table.column>{{ __('Removed at') }}</flux:table.column>
                    <flux:table.column>{{ __('Edited by') }}</flux:table.column>
                    <flux:table.column>{{ __('Reason') }}</flux:table.column>
                    <flux:table.column>{{ __('Archive status') }}</flux:table.column>
                    <flux:table.column>{{ __('Actions') }}</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse ($rows as $row)
                        <flux:table.row :key="$row['id'] ?? $row['archive']">
                            <flux:table.cell class="whitespace-normal">
                                <span class="break-anywhere font-mono">{{ ($row['path'] ?? '') ?: $row['archive'] }}</span>
                            </flux:table.cell>
                            <flux:table.cell>{{ $row['locale'] ?? '—' }}</flux:table.cell>
                            <flux:table.cell>
                                {{ match ($row['kind'] ?? null) {
                                    'language_entries_removed' => __('Selected translation keys'),
                                    'language_file_removed' => __('Entire file'),
                                    default => '—',
                                } }}
                            </flux:table.cell>
                            <flux:table.cell>
                                @if (isset($row['completed_at']))
                                    <x-ui.date-time.date-time :value="$row['completed_at']" />
                                @else
                                    —
                                @endif
                            </flux:table.cell>
                            <flux:table.cell>{{ ($row['actorName'] ?? '') ?: (isset($row['actor']) ? '#'.$row['actor'] : '—') }}</flux:table.cell>
                            <flux:table.cell class="whitespace-normal">{{ $row['reason'] ?? '—' }}</flux:table.cell>
                            <flux:table.cell>
                                <flux:badge size="sm" :color="match ($row['state']) {
                                    'verified' => 'green',
                                    'missing', 'mismatch' => 'red',
                                    default => 'amber',
                                }">{{ $statusLabel($row['state']) }}</flux:badge>
                            </flux:table.cell>
                            <flux:table.cell>
                                @if ($row['id'] !== null)
                                    <flux:button
                                        size="sm"
                                        variant="outline"
                                        wire:click="openDetails({{ \Illuminate\Support\Js::from($row['id']) }}, '{{ $row['kind'] === 'language_entries_removed' ? 'removed' : 'snapshot' }}')"
                                    >{{ __('View archive details') }}</flux:button>
                                @endif
                            </flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row>
                            <flux:table.cell colspan="8">{{ __('No archived language files found.') }}</flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table>
        </div>
    </flux:callout>

    <flux:modal name="language-file-archive-details" wire:model="detailsOpen" class="w-full max-w-5xl">
        @if ($record !== null)
            <div class="space-y-4">
                <flux:heading size="lg">{{ __('Language file archive') }}</flux:heading>
                <dl>
                    <dt>{{ __('Original file') }}</dt>
                    <dd class="break-anywhere font-mono">{{ $record['path'] }}</dd>
                    <dt>{{ __('Archive file') }}</dt>
                    <dd class="break-anywhere font-mono">{{ $record['archive'] }}</dd>
                    <dt>{{ __('SHA-256 checksum') }}</dt>
                    <dd class="break-anywhere font-mono">{{ $record['sha256'] }}</dd>
                </dl>
                @if (in_array($detail['state'], ['verified', 'active_missing', 'comparison_unavailable'], true))
                    <div class="flex flex-wrap gap-2">
                        @if ($record['kind'] === 'language_entries_removed')
                            <flux:button size="sm" :variant="$mode === 'removed' ? 'filled' : 'outline'"
                                :aria-pressed="$mode === 'removed' ? 'true' : 'false'" wire:click="$set('detailMode', 'removed')"
                            >{{ __('Removed translation keys') }}</flux:button>
                        @endif
                        <flux:button size="sm" :variant="$mode === 'snapshot' ? 'filled' : 'outline'"
                            :aria-pressed="$mode === 'snapshot' ? 'true' : 'false'" wire:click="$set('detailMode', 'snapshot')"
                        >{{ __('Complete archived file') }}</flux:button>
                        <flux:button size="sm" :variant="$mode === 'comparison' ? 'filled' : 'outline'"
                            :aria-pressed="$mode === 'comparison' ? 'true' : 'false'" wire:click="$set('detailMode', 'comparison')"
                        >{{ __('Compare with current file') }}</flux:button>
                    </div>
                @endif

                @if ($detail['state'] !== 'verified')
                    <flux:callout color="amber" :heading="$statusLabel($detail['state'])" />
                @elseif ($mode === 'snapshot')
                    <pre class="max-h-96 overflow-auto text-sm"><code>{{ $detail['snapshot'] }}</code></pre>
                @elseif ($detail['rows'] === [])
                    <flux:text>{{ __('No differences in translation values.') }}</flux:text>
                @else
                    <div class="max-h-96 overflow-auto">
                        <flux:table>
                            <flux:table.columns>
                                <flux:table.column>{{ __('Translation key') }}</flux:table.column>
                                <flux:table.column>{{ __('Archived value') }}</flux:table.column>
                                @if ($mode === 'comparison')
                                    <flux:table.column>{{ __('Current value') }}</flux:table.column>
                                @endif
                            </flux:table.columns>
                            <flux:table.rows>
                                @foreach ($detail['rows'] as $entry)
                                    <flux:table.row :key="$entry['key']">
                                        <flux:table.cell class="break-anywhere whitespace-normal font-mono">{{ $entry['key'] }}</flux:table.cell>
                                        <flux:table.cell class="whitespace-normal"><span class="break-anywhere whitespace-pre-wrap">{{ $entry['value'] === '' ? __('Intentionally empty translation') : ($entry['value'] ?? '—') }}</span></flux:table.cell>
                                        @if ($mode === 'comparison')
                                            <flux:table.cell class="whitespace-normal"><span class="break-anywhere whitespace-pre-wrap">{{ $entry['current'] === '' ? __('Intentionally empty translation') : ($entry['current'] ?? '—') }}</span></flux:table.cell>
                                        @endif
                                    </flux:table.row>
                                @endforeach
                            </flux:table.rows>
                        </flux:table>
                    </div>
                @endif
            </div>
        @elseif ($this->detailsOpen)
            <flux:heading>{{ __('Archive record unavailable') }}</flux:heading>
        @endif
    </flux:modal>
</div>
