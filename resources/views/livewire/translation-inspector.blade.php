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
            <flux:modal
                class="w-full max-w-2xl"
                name="translation-inspector"
                data-inspector-dialog
            >
                <div class="space-y-4">
                    <div class="flex items-center justify-start gap-3">
                        <flux:icon.file-search class="size-8" />
                        <flux:heading
                            class="pe-8"
                            id="inspector-heading"
                            size="xl"
                            x-init="$el.closest('dialog').setAttribute('aria-labelledby', $el.id)"
                        >
                            {{ __('Translation Inspector') }}
                        </flux:heading>
                    </div>
                    <flux:callout
                        icon="language"
                        color="cyan"
                    >
                        <flux:callout.heading>{{ __('Displayed text') }}</flux:callout.heading>
                        <flux:callout.text
                            class="wrap-break-word whitespace-pre-wrap"
                            data-inspector-text
                        />
                    </flux:callout>

                    <flux:callout
                        icon="key"
                        color="blue"
                    >
                        <flux:callout.heading>{{ __('translation-workbench.translation.translation_key') }}</flux:callout.heading>
                        <flux:callout.text>
                            <span
                                class="select-all break-all font-mono"
                                data-inspector-value
                            ></span>
                            <span
                                data-inspector-unassigned
                                hidden
                            >
                                <flux:badge
                                    size="sm"
                                    color="amber"
                                >{{ __('ui.states.unassigned') }}</flux:badge>
                            </span>
                            <div
                                data-inspector-details
                                hidden
                            >
                                <div class="mt-2 flex flex-wrap items-center gap-2">
                                    <span>{{ __('translation-workbench.finding.finding_id') }} #<span data-inspector-finding-id></span></span>
                                    <span
                                        data-inspector-key-id
                                        hidden
                                    >{{ __('Key ID') }} #<span></span></span>
                                    <span
                                        data-inspector-single
                                        hidden
                                    >
                                        <flux:badge
                                            size="sm"
                                            color="green"
                                            icon="key"
                                        >{{ __('Single key') }}</flux:badge>
                                    </span>
                                    <span
                                        data-inspector-shared
                                        hidden
                                    >
                                        <flux:badge
                                            size="sm"
                                            color="amber"
                                            icon="link"
                                        >
                                            {{ __('translation-workbench.key.shared_key') }} · <span
                                                data-inspector-count
                                            ></span>
                                        </flux:badge>
                                    </span>
                                </div>
                                <div
                                    data-inspector-assigned
                                    hidden
                                >
                                    {{ __('Assigned key') }}
                                    <span class="select-all break-all font-mono"></span>
                                </div>
                            </div>
                        </flux:callout.text>
                    </flux:callout>

                    <div
                        data-inspector-location
                        hidden
                    >
                        <flux:callout icon="code-bracket">
                            <flux:callout.heading>{{ __('translation-workbench.literal.source_file') }}</flux:callout.heading>
                            <flux:callout.text
                                class="select-all break-all font-mono"
                                data-inspector-source-label
                            />
                            <div class="mt-3 flex flex-wrap items-center justify-end gap-2">
                                <x-ui.tooltip.trigger
                                    :title="__('translation-workbench.open.open_in_vs_code')"
                                    :text="__('Jump to the translation call in the source file.')"
                                >
                                    <flux:button.group>
                                        <flux:button
                                            data-inspector-link
                                            href="#"
                                            size="sm"
                                            square
                                            variant="outline"
                                            :aria-label="__('translation-workbench.open.open_in_vs_code')"
                                            color="sky"
                                        >
                                            <flux:icon.external-link class="size-5" />
                                        </flux:button>
                                        <flux:button
                                            data-inspector-link
                                            href="#"
                                            size="sm"
                                            variant="outline"
                                            color="sky"
                                        >
                                            {{ __('translation-workbench.open.open_in_vs_code') }}
                                        </flux:button>
                                    </flux:button.group>
                                </x-ui.tooltip.trigger>
                                <span
                                    data-inspector-finding
                                    hidden
                                >
                                    <x-ui.tooltip.trigger
                                        :title="__('Open finding')"
                                        :text="__(
                                            'Open this occurrence in the Translation Workbench editor in this tab.',
                                        )"
                                    >
                                        <flux:button.group>
                                            <flux:button
                                                href="#"
                                                size="sm"
                                                square
                                                variant="outline"
                                                :aria-label="__('Open finding')"
                                                color="green"
                                            >
                                                <flux:icon.eye class="size-5" />
                                            </flux:button>
                                            <flux:button
                                                href="#"
                                                size="sm"
                                                variant="outline"
                                                color="green"
                                            >
                                                {{ __('Open finding') }}
                                                <span data-inspector-id></span>
                                            </flux:button>
                                        </flux:button.group>
                                    </x-ui.tooltip.trigger>
                                </span>
                                <span
                                    data-inspector-status
                                    data-loading="{{ __('Looking up finding …') }}"
                                    data-error="{{ __('Could not load the finding. Please try again.') }}"
                                    role="status"
                                ></span>
                            </div>
                        </flux:callout>
                    </div>

                    <div class="flex justify-end">
                        <flux:modal.close>
                            <flux:button.group>
                                <flux:button
                                    size="sm"
                                    square
                                    variant="outline"
                                    :aria-label="__('ui.button.close.close')"
                                    color="red"
                                >
                                    <flux:icon.x class="size-5" />
                                </flux:button>
                                <flux:button
                                    size="sm"
                                    variant="outline"
                                    color="red"
                                >
                                    {{ __('ui.button.close.close') }}
                                </flux:button>
                            </flux:button.group>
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
            <flux:tooltip>
                <div class="inline-flex">
                    <flux:toggle
                        class="hover:cursor-pointer"
                        size="sm"
                        variant="outline"
                        :checked="$enabled"
                        wire:loading.attr="disabled"
                        wire:click="setEnabled({{ $enabled ? 'false' : 'true' }})"
                        :on-label="__('Translation Inspector ON')"
                        :off-label="__('Translation Inspector OFF')"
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
                </div>
                <x-translation-workbench::ui.common.tooltip-content
                    :heading="__('Translation Inspector')"
                    :text="[
                        __('Hold Alt and click a highlighted translation to inspect its key and source location. If a matching finding is available, you can open it in the editor.'),
                        __('This setting applies across all pages for your current session.'),
                    ]"
                />
            </flux:tooltip>
        @endif
    @endif
</div>
