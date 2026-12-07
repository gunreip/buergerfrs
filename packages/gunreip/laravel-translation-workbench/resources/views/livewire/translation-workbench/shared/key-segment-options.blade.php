@if ($segmentOptions)
    <flux:select.group variant="listbox" :label="$optionPrefix">
        @foreach ($segmentOptions as $value)
            <flux:select.option variant="listbox" :value="$value">{{ substr($value, strlen($optionPrefix)) }}</flux:select.option>
        @endforeach
    </flux:select.group>
    @if ($hasMoreOptions)
        <p class="px-3 py-2 text-sm text-zinc-500 dark:text-zinc-400" role="status">
            {{ __('translation-workbench.characters.type_more_characters_to_narrow_the_results') }}
        </p>
    @endif
@else
    <p class="px-3 py-2 text-sm text-zinc-500 dark:text-zinc-400" role="status">
        {{ __('translation-workbench.key.no_matching_key_segments') }}
    </p>
@endif
