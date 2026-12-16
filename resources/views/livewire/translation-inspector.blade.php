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
                    :tooltip="__('Hold Alt and click a highlighted translation to see its key.')"
                    wire:click="setEnabled(false)"
                    wire:loading.attr="disabled"
                >
                    {{ __('Turn off Translation Inspector') }}
                </flux:button>
            </div>
            <flux:modal name="translation-inspector" data-inspector-dialog class="w-full max-w-2xl">
                <div class="space-y-4">
                    <flux:heading
                        id="inspector-heading"
                        size="xl"
                        class="pe-8"
                        x-init="$el.closest('dialog').setAttribute('aria-labelledby', $el.id)"
                    >
                        {{ __('Translation Inspector') }}
                    </flux:heading>

                    <flux:callout icon="language" color="cyan">
                        <flux:callout.heading>{{ __('Displayed text') }}</flux:callout.heading>
                        <flux:callout.text class="break-words whitespace-pre-wrap" data-inspector-text />
                    </flux:callout>

                    <flux:callout icon="key" color="blue">
                        <flux:callout.heading>{{ __('Translation key') }}</flux:callout.heading>
                        <flux:callout.text>
                            <span class="font-mono break-all select-all" data-inspector-value></span>
                            <span data-inspector-unassigned hidden>
                                <flux:badge size="sm" color="amber">{{ __('Unassigned') }}</flux:badge>
                            </span>
                        </flux:callout.text>
                    </flux:callout>

                    <div data-inspector-location hidden>
                        <flux:callout icon="code-bracket">
                            <flux:callout.heading>{{ __('Source file') }}</flux:callout.heading>
                            <flux:callout.text class="font-mono break-all select-all" data-inspector-source-label />
                            <div class="mt-3 flex flex-wrap items-center gap-2">
                                <x-ui.tooltip.trigger
                                    :title="__('Open in VS Code')"
                                    :text="__('Jump to the translation call in the source file.')"
                                >
                                    <flux:button href="#" data-inspector-link size="sm" icon="external-link">
                                        {{ __('Open in VS Code') }}
                                    </flux:button>
                                </x-ui.tooltip.trigger>
                                <span data-inspector-finding hidden>
                                    <x-ui.tooltip.trigger
                                        :title="__('Open finding')"
                                        :text="__('Open this occurrence in the Translation Workbench editor in this tab.')"
                                    >
                                        <flux:button href="#" size="sm" variant="primary" icon="eye">
                                            {{ __('Open finding') }}
                                            <span data-inspector-id></span>
                                        </flux:button>
                                    </x-ui.tooltip.trigger>
                                </span>
                                <span role="status" data-inspector-status
                                    data-loading="{{ __('Looking up finding …') }}"
                                    data-error="{{ __('Could not load the finding. Please try again.') }}"></span>
                            </div>
                        </flux:callout>
                    </div>

                    <div class="flex justify-end">
                        <flux:modal.close>
                            <flux:button size="sm" icon="x-mark">{{ __('Close') }}</flux:button>
                        </flux:modal.close>
                    </div>
                </div>
            </flux:modal>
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
