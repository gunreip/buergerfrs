<flux:modal
    class="w-full max-w-3xl"
    name="translation-file-removal"
    wire:model="translationFileRemovalOpen"
>
    @if ($translationFileRemovalOpen && $translationFileRemoval)
        @php
            $entryRemoval = isset($translationFileRemoval['entries']);
        @endphp
        <x-translation-workbench::ui.common.modal-loading
            :delay="false"
            :labels="[
                'removeTranslationFile' => $entryRemoval
                    ? __('Removing selected translation entries …')
                    : __('Removing language file …'),
            ]"
        />
        <form
            class="space-y-4"
            wire:submit="removeTranslationFile"
        >
            <flux:heading
                class="flex flex-wrap items-center gap-2"
                size="xl"
            >
                <flux:icon.file-x class="size-6" />
                {{ $entryRemoval ? __('Review translation entry removal') : __('translation-workbench.file.review_file_removal') }}
            </flux:heading>
            <flux:callout
                color="sky"
                icon="document-text"
                :heading="__('Source language file')"
            >
                <x-translation-workbench::ui.common.details label-width="max-content">
                    <x-translation-workbench::ui.common.details.item
                        :label="__('Path to the file')"
                        :item="'lang/' . $translationFileRemoval['path']"
                    />
                    @if ($entryRemoval)
                        <x-translation-workbench::ui.common.details.item
                            :label="__('admin.translation_list.meta.language')"
                            :item="$translationFileRemoval['locale']"
                        />
                    @endif
                    <x-translation-workbench::ui.common.details.item :label="$entryRemoval ? __('Selected translation entries') : __('Translation keys in this file')">
                        <x-ui.number :value="count($translationFileRemoval['entries'] ?? $translationFileRemoval['keys'])" />
                    </x-translation-workbench::ui.common.details.item>
                    <x-translation-workbench::ui.common.details.item :label="__('translation-workbench.scan.last_saved_regular_scan')">
                        <x-ui.date-time.date-time :value="$translationFileRemoval['completed_at']" />
                        @if ($translationFileRemoval['completed_at'])
                            <x-ui.date-time.ago
                                class="ml-1"
                                :value="$translationFileRemoval['completed_at']"
                            />
                        @endif
                    </x-translation-workbench::ui.common.details.item>
                </x-translation-workbench::ui.common.details>
                @if ($entryRemoval)
                    <div class="mt-3 max-h-80 space-y-3 overflow-auto">
                        <flux:item.group>
                            @foreach ($translationFileRemoval['entries'] as $entry)
                                <flux:item class="overflow-auto">
                                    <flux:item.media>
                                        <flux:icon.file-x class="text-red-600!" />
                                    </flux:item.media>
                                    <flux:item.heading class="text=xs">
                                        <flux:callout.heading>
                                            {{ $entry['value'] }}
                                        </flux:callout.heading>
                                    </flux:item.heading>
                                    <flux:item.subheading class="font-mono text-xs">
                                        {{ $entry['key'] }}
                                    </flux:item.subheading>
                                </flux:item>
                            @endforeach
                        </flux:item.group>
                    </div>
                @elseif ($translationFileRemoval['keys'])
                    <flux:item.group class="max-h-90 mt-3 overflow-auto">
                        @foreach ($translationFileRemoval['keys'] as $key)
                            <flux:item class="overflow-auto font-mono">
                                <flux:item.media>
                                    <flux:icon.key />
                                </flux:item.media>
                                <flux:item.heading class="text-xs">
                                    {{ $key }}
                                </flux:item.heading>
                            </flux:item>
                        @endforeach
                    </flux:item.group>
                    {{-- </ul> --}}
                @endif
            </flux:callout>
            @if ($translationFileRemoval['ready'])
                <flux:callout
                    color="amber"
                    icon="exclamation-triangle"
                    :heading="$entryRemoval ? __('Confirm entry removal') : __('Confirm file removal')"
                >
                    <flux:callout.text>
                        {{ $entryRemoval ? __('The file will be backed up before the selected entries are removed.') : __('The file will be moved to a backup. Its translation entries will no longer be loaded from this file.') }}
                    </flux:callout.text>
                    <flux:field>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <flux:label>
                                <flux:callout.text>
                                    {{ $entryRemoval ? __('Reason for removing the translation entries') : __('Reason for removing the language file') }}
                                </flux:callout.text>
                            </flux:label>
                            <x-translation-workbench::ui.common.input-language-selector
                                class="shrink-0"
                                wire:model.live="translationFileRemovalReasonLocale"
                                :target="$this->reasonTargetLocale()"
                                :countries="$translationFlagCountries"
                                :focus="'translation-file-removal-reason-' . $this->getId()"
                            />
                        </div>
                        <flux:textarea
                            class="min-h-12"
                            :id="'translation-file-removal-reason-' . $this->getId()"
                            wire:model="translationFileRemovalReason"
                            :lang="$translationFileRemovalReasonLocale"
                            spellcheck="true"
                            rows="2"
                            maxlength="2000"
                        />
                    </flux:field>
                    <flux:field class="mt-3">
                        <flux:input.group>
                            <flux:checkbox wire:model.live="translationFileRemovalConfirmed" />
                            <flux:label class="ml-2">
                                <flux:callout.text>
                                    {{ $entryRemoval ? __('I checked that the selected entries are no longer needed for dynamic translation keys or language fallbacks.') : __('I checked that this file is no longer needed for dynamic translation keys or language fallbacks.') }}
                                </flux:callout.text>
                            </flux:label>
                        </flux:input.group>
                    </flux:field>
                </flux:callout>
                <div class="flex justify-end">
                    <flux:button.group>
                        <flux:button
                            type="submit"
                            variant="danger"
                            size="sm"
                            square
                            :disabled="!$translationFileRemovalConfirmed"
                            wire:loading.attr="disabled"
                            wire:target="removeTranslationFile"
                        >
                            <flux:icon.trash class="size-5" />
                        </flux:button>
                        <flux:button
                            type="submit"
                            variant="danger"
                            size="sm"
                            :disabled="!$translationFileRemovalConfirmed"
                            wire:loading.attr="disabled"
                            wire:target="removeTranslationFile"
                        >
                            {{ $entryRemoval ? __('Remove selected entries') : __('Remove language file') }}
                        </flux:button>
                    </flux:button.group>
                </div>
            @else
                <flux:callout
                    color="amber"
                    icon="exclamation-triangle"
                    :heading="__('Removal requires review')"
                >
                    <flux:callout.text>
                        {{ $translationFileRemoval['blocker'] }}
                    </flux:callout.text>
                </flux:callout>
            @endif
        </form>
    @endif
</flux:modal>
