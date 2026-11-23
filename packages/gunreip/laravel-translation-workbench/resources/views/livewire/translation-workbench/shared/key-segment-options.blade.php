        @if ($optionPrefix === '')
            @foreach ($segmentOptions as $value)
                <flux:select.option variant="listbox" :value="$value">{{ $value }}</flux:select.option>
            @endforeach
        @elseif ($segmentOptions)
            <flux:select.group variant="listbox" :label="$optionPrefix" wire:key="assignment-key-group-{{ $optionPrefix }}">
                @foreach ($segmentOptions as $value)
                    <flux:select.option variant="listbox" :value="$value">{{ substr($value, strlen($optionPrefix)) }}</flux:select.option>
                @endforeach
            </flux:select.group>
        @endif
