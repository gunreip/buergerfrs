<flux:modal
    class="w-full max-w-6xl"
    name="source-issue-archive"
    data-workbench-notice-form="source-issue-archive"
    wire:model="sourceIssueArchiveOpen"
>
    <x-translation-workbench::ui.common.modal-loading :labels="[
        'applySourceIssueArchive' => __('Archiving selected source findings …'),
        'openWorkflowReason' => __('Loading workflow reasons …'),
    ]" />
    @if ($sourceIssueArchiveOpen)
        <div
            class="space-y-4"
            x-data="{
                get hasArchiveReason() {
                    const length = Array.from(($wire.sourceIssueArchiveReason ?? '').trim()).length;
                    return length >= 3 && length <= 2000;
                },
            }"
        >
            <div class="flex flex-wrap items-center gap-2 pe-10">
                <flux:heading
                    class="flex items-center gap-2"
                    size="xl"
                >
                    <flux:icon.package-x class="size-6 shrink-0" />
                    {{ __('Archive selected findings (:count)', ['count' => count($sourceIssueArchivePreview)]) }}
                </flux:heading>
                <flux:text>
                    {{ __('Review the selected findings before archiving them as removed. Their translation keys and translations are retained.') }}
                </flux:text>
            </div>

            <flux:callout
                class="max-h-90 space-y-3 overflow-auto"
                color="sky"
                icon="package-minus"
                heading="{{ __('translation-workbench.findings.archive_selected_findings') }}"
            >
                @foreach ($sourceIssueArchivePreview as $entry)
                    @php($finding = $entry['finding'])
                    <div class="min-w-0 space-y-1">
                        <x-translation-workbench::ui.common.details label-width="5rem">
                            <x-translation-workbench::ui.common.details.item :label="'#' . $finding['id']">
                                <x-translation-workbench::ui.common.source-position-link
                                    :path="$finding['path']"
                                    :line="$finding['source_line']"
                                    :column="$finding['source_column']"
                                />
                            </x-translation-workbench::ui.common.details.item>
                        </x-translation-workbench::ui.common.details>
                        <x-translation-workbench::ui.common.source-code
                            class="w-full"
                            :text="$finding['raw_expression']"
                            :start-line="$finding['source_line']"
                            :wrap="true"
                        />
                    </div>
                @endforeach
            </flux:callout>

            @include('translation-workbench::livewire.translation-workbench.shared.reason-select', [
                'reasonLabel' => __('Reason for archiving the findings'),
                'reasonField' => 'sourceIssueArchiveReason',
            ])

            <flux:callout
                class="mb-4"
                color="red"
                icon="square-check-big"
                heading="{{ __('Confirm Decision') }}"
            >
                <flux:field
                    class="hover:cursor-pointer"
                    variant="inline"
                >
                    <flux:checkbox
                        wire:model.live="sourceIssueArchiveConfirmed"
                        :invalid="$errors->has('sourceIssueArchiveConfirmed')"
                        x-bind:disabled="!hasArchiveReason"
                        {{-- :label="__('I checked that these occurrences were removed and did not move to another position or file.')" --}}
                    />
                    <flux:label>
                        <flux:callout.text>
                            {{ __('I checked that these occurrences were removed and did not move to another position or file.') }}
                        </flux:callout.text>
                    </flux:label>
                </flux:field>
            </flux:callout>

            <div class="flex justify-end">
                <flux:button.group>
                    <flux:button
                        size="sm"
                        variant="danger"
                        wire:click="applySourceIssueArchive"
                        x-bind:disabled="!hasArchiveReason || !$wire.sourceIssueArchiveConfirmed"
                    >
                        <flux:icon.archive class=size-5 />
                    </flux:button>
                    <flux:button
                        size="sm"
                        variant="danger"
                        wire:click="applySourceIssueArchive"
                        x-bind:disabled="!hasArchiveReason || !$wire.sourceIssueArchiveConfirmed"
                    >{{ __('translation-workbench.findings.archive_selected_findings') }}</flux:button>
                </flux:button.group>
            </div>
        </div>
    @endif
</flux:modal>
