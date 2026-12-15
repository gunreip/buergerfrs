<div>
    @if ($visible)
        @if ($placement === 'floating')
            <div
                class="fixed bottom-4 right-4 z-50"
                data-translation-inspector-active
            >
                <flux:button
                    size="sm"
                    variant="primary"
                    icon="eye-slash"
                    wire:click="setEnabled(false)"
                    wire:loading.attr="disabled"
                >
                    {{ __('Turn off Translation Inspector') }}
                </flux:button>
            </div>
        @elseif ($placement === 'settings')
            <flux:callout
                class="mt-6"
                icon="eye"
                color="cyan"
            >
                <flux:callout.heading>{{ __('Translation Inspector') }}</flux:callout.heading>
                <flux:callout.text>
                    {{ __('Allow administrators to activate the Translation Inspector for their own session in the Translation Workbench. Turning this off ends all active inspector sessions.') }}
                </flux:callout.text>
                <x-slot:actions>
                    <flux:toggle
                        class="hover:cursor-pointer"
                        size="sm"
                        variant="outline"
                        :checked="$enabled"
                        wire:loading.attr="disabled"
                        wire:click="setEnabled({{ $enabled ? 'false' : 'true' }})"
                        :on-label="__('Translation Inspector mode ON')"
                        :off-label="__('Translation Inspector mode OFF')"
                    >
                        <x-slot:icon>
                            <flux:icon.check-check
                                class="group-data-checked:block hidden size-6"
                                variant="outline"
                                color="green"
                            />
                            <flux:icon.x
                                class="group-data-checked:hidden size-6"
                                variant="outline"
                                color="red"
                            />
                        </x-slot:icon>
                    </flux:toggle>
                </x-slot:actions>
            </flux:callout>
        @else
            <flux:toggle
                class="hover:cursor-pointer"
                size="sm"
                variant="outline"
                :checked="$enabled"
                wire:loading.attr="disabled"
                wire:click="setEnabled({{ $enabled ? 'false' : 'true' }})"
                :on-label="__('Translation Inspector ON')"
                :off-label="__('Translation Inspector OFF')"
                :tooltip="__('Toggle the Translation Inspector for this session across all app pages.')"
            >
                <x-slot:icon>
                    <flux:icon.check-check
                        class="group-data-checked:block hidden size-5"
                        variant="outline"
                        color="green"
                    />
                    <flux:icon.x
                        class="group-data-checked:hidden size-5"
                        variant="outline"
                        color="red"
                    />
                </x-slot:icon>
            </flux:toggle>
        @endif
    @endif
</div>
