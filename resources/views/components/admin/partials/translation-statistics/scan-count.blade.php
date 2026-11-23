@if ($entry[$field] > 0)
    <flux:link
        :href="route('admin.translation-workbench', ['scan' => $entry['id'], 'scan_category' => $field])"
        :aria-label="__('Open :label (:count)', ['label' => $label, 'count' => number_format($entry[$field])])"
        wire:navigate
    >
        {{ number_format($entry[$field]) }}
    </flux:link>
@else
    {{ $entry[$field] === null ? '—' : number_format($entry[$field]) }}
@endif
