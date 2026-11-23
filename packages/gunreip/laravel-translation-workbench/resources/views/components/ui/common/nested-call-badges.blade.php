@props(['parents' => [], 'members' => []])

@if ($parents || $members)
    <div class="mt-1 flex flex-wrap gap-1">
        @foreach ([
            [__('Nested call'), __('Contains findings :ids.'), $members],
            [__('Nested call member'), __('Inside findings :ids.'), $parents],
        ] as [$label, $description, $ids])
            @if ($ids)
                <flux:tooltip :content="str_replace(':ids', '#'.implode(', #', $ids), $description)">
                    <flux:badge color="sky" size="sm" tabindex="0">{{ $label }}</flux:badge>
                </flux:tooltip>
            @endif
        @endforeach
    </div>
@endif
