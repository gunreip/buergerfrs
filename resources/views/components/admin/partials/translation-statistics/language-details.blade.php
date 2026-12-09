<flux:modal
    name="statistics-language-details"
    class="w-full max-w-4xl"
    wire:model.self="languageDetailsOpen"
>
    @if ($rows = $workbench['language_details'])
        <div class="space-y-4">
            <flux:heading size="lg">
                {{ $detailsCategory === 'unpublished' ? __('Without publication') : __('Open revisions') }}
                · {{ $detailsLocale }}
            </flux:heading>

            @if ($rows->isEmpty())
                <flux:text>{{ __('No matching keys.') }}</flux:text>
            @else
                <flux:table container:class="overflow-x-auto app-table-scrollbar">
                    <flux:table.columns class="app-table-header-rounded">
                        <flux:table.column>{{ __('translation-workbench.key.key_id') }}</flux:table.column>
                        <flux:table.column>{{ __('translation-workbench.translation.translation_key') }}</flux:table.column>
                        <flux:table.column align="end">{{ __('Current revision') }}</flux:table.column>
                        <flux:table.column align="end">{{ __('Published revision') }}</flux:table.column>
                    </flux:table.columns>
                    <flux:table.rows>
                        @foreach ($rows as $row)
                            <flux:table.row :key="$row['key_id']">
                                <flux:table.cell class="tabular-nums">#{{ $row['key_id'] }}</flux:table.cell>
                                <flux:table.cell class="font-mono">{{ $row['namespace'] !== '' ? $row['namespace'].'::' : '' }}{{ $row['full_name'] }}</flux:table.cell>
                                <flux:table.cell align="end" class="tabular-nums">{{ $row['current_revision_id'] ?? '—' }}</flux:table.cell>
                                <flux:table.cell align="end" class="tabular-nums">{{ $row['published_revision'] ?? '—' }}</flux:table.cell>
                            </flux:table.row>
                        @endforeach
                    </flux:table.rows>
                </flux:table>
                @if ($rows->hasPages())
                    <flux:pagination :paginator="$rows" />
                @endif
            @endif
        </div>
    @endif
</flux:modal>
