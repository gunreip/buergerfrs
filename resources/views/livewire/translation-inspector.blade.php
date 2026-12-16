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
            <dialog
                data-inspector-dialog
                aria-labelledby="inspector-heading"
                class="fixed inset-0 m-auto w-full max-w-xl rounded-xl bg-white p-6 text-zinc-900 shadow-xl backdrop:bg-black/50 dark:bg-zinc-800 dark:text-white"
            >
                <flux:heading id="inspector-heading" size="xl">{{ __('Translation Inspector') }}</flux:heading>
                <dl class="my-5 space-y-3">
                    <div>
                        <dt class="font-medium">{{ __('Displayed text') }}</dt>
                        <dd class="break-words whitespace-pre-wrap" data-inspector-text></dd>
                    </div>
                    <div>
                        <dt class="font-medium">{{ __('Translation key') }}</dt>
                        <dd>
                            <span class="font-mono break-all select-all" data-inspector-value></span>
                            <span data-inspector-unassigned hidden>
                                <flux:badge size="sm" color="amber">{{ __('Unassigned') }}</flux:badge>
                            </span>
                        </dd>
                    </div>
                    <div data-inspector-location hidden>
                        <dt class="font-medium">{{ __('Source file') }}</dt>
                        <dd>
                            <div class="font-mono break-all select-all" data-inspector-source-label></div>
                            <div class="mt-2 flex flex-wrap items-center gap-4">
                                <a class="inline-flex items-center gap-1 underline" data-inspector-link>
                                    <flux:icon.external-link class="size-4" />
                                    {{ __('Open in VS Code') }}
                                </a>
                                <span data-inspector-finding hidden>
                                    <a class="inline-flex items-center gap-1 underline">
                                        <flux:icon.eye class="size-4" />
                                        {{ __('Open finding') }}
                                        <span data-inspector-id></span>
                                    </a>
                                </span>
                                <span role="status" data-inspector-status
                                    data-loading="{{ __('Looking up finding …') }}"
                                    data-error="{{ __('Could not load the finding. Please try again.') }}"></span>
                            </div>
                        </dd>
                    </div>
                </dl>
                <form method="dialog" class="flex justify-end">
                    <flux:button type="submit" size="sm">{{ __('Close') }}</flux:button>
                </form>
            </dialog>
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
