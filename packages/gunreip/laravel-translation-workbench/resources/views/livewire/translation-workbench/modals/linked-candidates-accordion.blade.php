<flux:callout
    color="cyan"
    icon="table"
    :heading="__('translation-workbench.candidates.automatic_workflow_shared_candidates')"
>
    <div
        class="max-h-120 app-table-scrollbar overflow-auto pe-3"
        data-candidate-accordion
    >
        <div class="min-w-4xl">
            <div
                class="tw-candidate-grid sticky top-0 z-10 rounded-t-lg border-b border-zinc-200 bg-white py-3 text-sm font-medium dark:border-white/10 dark:bg-zinc-800">
                <span>
                    <flux:callout.heading class="mx-2 inline">
                        <x-translation-workbench::ui.common.tooltip-label
                            :label="__('translation-workbench.key.original.key_id')"
                            :text="__('ID of the existing translation key shared by this group.')"
                        />
                    </flux:callout.heading>
                </span>
                <span>
                    <flux:callout.heading class="mx-2 inline">
                        <x-translation-workbench::ui.common.tooltip-label
                            :label="__('Captured source expression')"
                            :text="__('Translation call captured from an unassigned finding in this group. Expand the group to compare occurrences.')"
                        />
                    </flux:callout.heading>
                </span>
                <span>
                    <flux:callout.heading class="mx-2 inline">
                        <x-translation-workbench::ui.common.tooltip-label
                            :label="__('Existing translation key')"
                            :text="__('Selected findings will use this key and its existing translation.')"
                        />
                    </flux:callout.heading>
                </span>
                <div class="tw-candidate-selection">
                    <x-translation-workbench::ui.common.candidate-selection
                        :ids="array_column($linkedCandidateRows, 'id')"
                        :label="__('Select all matching findings')"
                    />
                </div>
            </div>
            <flux:accordion transition>
                @foreach ($groups as $keyId => $group)
                    @php
                        $keyName = $group->first()['full_name'];
                    @endphp
                    <flux:callout
                        class="p-0! mt-1"
                        color="cyan"
                    >
                        <flux:accordion.item
                            class="py-0!"
                            wire:key="candidate-accordion-{{ $keyId }}"
                        >
                            <div class="tw-candidate-grid">
                                <flux:accordion.heading>
                                    <flux:callout.heading class="inline">
                                        #{{ $keyId }}
                                    </flux:callout.heading>
                                    <span class="block">
                                        @foreach ($group->pluck('raw_expression')->uniqueStrict() as $expression)
                                            <flux:callout.heading>{{ $expression }}</flux:callout.heading>
                                        @endforeach
                                    </span>
                                    <flux:callout.heading class="mx-2 inline">
                                        {{ $keyName }}
                                    </flux:callout.heading>
                                </flux:accordion.heading>
                                <div
                                    class="tw-candidate-selection"
                                    class="mx-2"
                                >
                                    <x-translation-workbench::ui.common.candidate-selection
                                        :ids="$group->pluck('id')->all()"
                                        :label="__('Select all findings for :key', ['key' => $keyName])"
                                    />
                                </div>
                            </div>
                            <flux:accordion.content>
                                <div
                                    x-data="{
                                        html: '',
                                        loading: false,
                                        async load() {
                                            if (this.html || this.loading) return;
                                            this.loading = true;
                                            try {
                                                this.html = await $wire.loadLinkedCandidateDetails({{ (int) $keyId }});
                                            } finally {
                                                this.loading = false;
                                            }
                                        }
                                    }"
                                    x-init="$watch('open', expanded => { if (expanded) load() })"
                                >
                                    <flux:callout.text x-show="loading">{{ __('Loading findings …') }}
                                        <flux:icon.loader class="inline size-5" />
                                    </flux:callout.text>
                                    <flux:button.group>
                                        <flux:button
                                            size="sm"
                                            square
                                            x-show="!loading && !html"
                                            x-on:click="load()"
                                        >
                                            <flux:icon.refresh-ccw class="size-5" />
                                        </flux:button>
                                        <flux:button
                                            size="sm"
                                            x-show="!loading && !html"
                                            x-on:click="load()"
                                        >
                                            {{ __('Retry loading findings') }}
                                        </flux:button>
                                    </flux:button.group>
                                    <div x-html="html"></div>
                                </div>
                            </flux:accordion.content>
                        </flux:accordion.item>
                    </flux:callout>
                @endforeach
            </flux:accordion>
        </div>
    </div>
</flux:callout>
