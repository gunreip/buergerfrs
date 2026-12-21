<flux:modal
    data-workbench-notice-form="publication"
    class="w-full max-w-7xl"
    name="generation-publication-confirmation"
    wire:model="publicationOpen"
>
    <x-translation-workbench::ui.common.modal-loading
        :delay="false"
        :labels="[
            'publish' => __('translation-workbench.modals.publishing_language_files'),
            'previewClosure' => __('Preparing publication closure preview …'),
            'closePublication' => __('Closing publication …'),
            'openWorkflowReason' => __('Loading workflow reasons …'),
        ]"
    />
    @if ($publication)
        @php
            [$publicationStatusLabel, $publicationStatusColor] = match ($publication['state']) {
                'prepared' => [__('Prepared'), 'sky'],
                'writing' => [__('Publishing'), 'blue'],
                'interrupted' => [__('Interrupted'), 'red'],
                'complete' => [__('translation-workbench.complete.complete'), 'green'],
                'closed' => [__('Closed'), 'amber'],
                default => [__('Unknown status'), 'zinc'],
            };
            $publicationStatusDetails = [
                ['label' => __('ui.state.status'), 'value' => $publicationStatusLabel],
                ['label' => __('Publication run ID'), 'value' => $publication['run']],
            ];
            if ($publication['error']) {
                $publicationStatusDetails[] = ['label' => __('Error'), 'value' => $publication['error']];
            }
        @endphp
        <div
            class="space-y-4"
            x-bind:inert="publishing"
            x-data="{
                publishing: false,
                async confirmPublication() {
                    if (this.publishing) return;
                    this.publishing = true;
                    const dialog = this.$el.closest('dialog');
                    if (!dialog.hasAttribute('data-awaiting-publication-result')) {
                        dialog.dataset.awaitingPublicationResult = '';
                        dialog.addEventListener('close', () => delete dialog.dataset.awaitingPublicationResult, { once: true });
                    }
                    try {
                        await this.$nextTick();
                        await this.$wire.publish();
                    } finally {
                        this.publishing = false;
                    }
                }
            }"
        >
            <flux:heading
                class="flex items-center justify-between gap-2"
                size="xl"
            >
                <span class="flex items-center gap-2">
                    <flux:icon.workflow
                        class="inline shrink-0"
                        size="sm"
                    />
                    {{ __('Publication preview and result') }}
                </span>
                <flux:tooltip
                    class="mr-8 flex justify-end"
                    toggleable
                >
                    <flux:badge
                        class="shrink-0 hover:cursor-help"
                        as="button"
                        :color="$publicationStatusColor"
                        :aria-label="__('Show publication status details')"
                    >
                        {{ $publicationStatusLabel }}
                    </flux:badge>
                    <x-translation-workbench::ui.common.tooltip-content-tabular
                        :heading="__('Publication status')"
                        :rows="$publicationStatusDetails"
                    />
                </flux:tooltip>
            </flux:heading>
            <flux:callout.text>
                {{ $publication['reason'] }}
            </flux:callout.text>

            <flux:callout
                color="sky"
                icon="user"
            >
                <flux:callout.heading>
                    {{ __('Prepared by user') }}
                </flux:callout.heading>
                <flux:tooltip toggleable>
                    <flux:button
                        variant="ghost"
                        size="xs"
                        :aria-label="__('Show preparing user details')"
                    >
                        <flux:callout.text>
                            {{-- {{ __('User ID: #:id', ['id' => $publication['actor']]) }} --}}
                            @if ($publicationActor)
                                {{ $publicationActor['name'] ?: __('User ID #:id', ['id' => $publication['actor']]) }}
                                @if ($publicationActor['email'] !== '')
                                    · {{ $publicationActor['email'] }}
                                @endif
                            @else
                                {{ __('User #:id · Account no longer available', ['id' => $publication['actor']]) }}
                            @endif
                        </flux:callout.text>
                    </flux:button>
                    <x-translation-workbench::ui.common.tooltip-content-tabular
                        :heading="__('Current user information')"
                        :rows="[
                            ['label' => __('ui.user.user-id'), 'value' => '#' . $publication['actor']],
                            ['label' => __('translation-workbench.name.name'), 'value' => $publicationActor['name'] ?? __('translation-workbench.unavailable.unavailable')],
                            ['label' => __('Email'), 'value' => $publicationActor['email'] ?? __('translation-workbench.unavailable.unavailable')],
                            [
                                'label' => __('Current roles'),
                                'value' => $publicationActor
                                    ? (implode(', ', $publicationActor['roles']) ?:
                                    __('No roles assigned'))
                                    : __('translation-workbench.unavailable.unavailable'),
                            ],
                        ]"
                    />
                </flux:tooltip>
            </flux:callout>

            <flux:callout
                class="mt-4"
                color="sky"
                icon="eye"
                heading="{{ __('Publication review and results') }}"
            >
                {{-- Table --}}
                <flux:table container:class="max-h-[96vh] overflow-x-auto app-table-scrollbar">
                    {{-- Table Header Columns --}}
                    <flux:table.columns
                        class="app-table-header-rounded"
                        sticky
                    >
                        {{-- Table Header Column Key --}}
                        <flux:table.column>
                            <flux:tooltip>
                                <flux:callout.heading class="ml-2">
                                    {{ __('translation-workbench.key.key') }}
                                </flux:callout.heading>
                                <x-translation-workbench::ui.common.tooltip-content
                                    :heading="__('translation-workbench.translation.translation_key_id')"
                                    :text="__(
                                        'Database ID of the translation key record whose language revision is being published. Multiple findings and languages can use the same key record. This is not a finding ID or a revision ID.',
                                    )"
                                />
                            </flux:tooltip>
                        </flux:table.column>
                        {{-- Table Header Column Language --}}
                        <flux:table.column>
                            <flux:tooltip>
                                <flux:callout.heading>
                                    {{ __('admin.translation_list.meta.language') }}
                                </flux:callout.heading>
                                <x-translation-workbench::ui.common.tooltip-content
                                    :heading="__('admin.translation_list.meta.language')"
                                    :text="__(
                                        'Display of the language code for the language and/or language variants translation revision being published. This is the locale code of the language file being written.',
                                    )"
                                />
                            </flux:tooltip>
                        </flux:table.column>
                        {{-- Table Header Column Open in VSC --}}
                        <flux:table.column align="center">
                            <flux:tooltip>
                                <flux:callout.heading>
                                    {{ __('translation-workbench.vsc.vsc') }}
                                </flux:callout.heading>
                                <x-translation-workbench::ui.common.tooltip-content
                                    :heading="__('Open language file in VS Code')"
                                    :text="__(
                                        'This link will open the corresponding language/language variant file. If there are currently no entries in the lines:column section, the language file will open at line 1, column 1—that is, at the beginning of the file.',
                                    )"
                                />
                            </flux:tooltip>
                        </flux:table.column>
                        {{-- Table Header Column File / Translation key --}}
                        <flux:table.column>
                            <flux:tooltip>
                                <flux:callout.heading>
                                    {{ __('File / Translation key') }}
                                </flux:callout.heading>
                                <x-translation-workbench::ui.common.tooltip-content
                                    :heading="__('File / Translation key')"
                                    :text="__(
                                        'Destination language file and the translation key written to it. Select the shortened path or key to view it in full.',
                                    )"
                                />
                            </flux:tooltip>
                        </flux:table.column>
                        {{-- Table Header Column Before preparation --}}
                        <flux:table.column>
                            <flux:tooltip>
                                <flux:callout.heading>
                                    {{ __('Translation before') }}
                                </flux:callout.heading>
                                <x-translation-workbench::ui.common.tooltip-content
                                    :heading="__('Translation before')"
                                    :text="__(
                                        'Value in the language file when this publication was prepared. This snapshot remains unchanged after publication. An absent entry and an empty string are shown separately.',
                                    )"
                                />
                            </flux:tooltip>
                        </flux:table.column>
                        {{-- Table Header Column Planned value --}}
                        <flux:table.column>
                            <flux:tooltip>
                                <flux:callout.heading>
                                    {{ __('translation-workbench.translation.translation') }}
                                </flux:callout.heading>
                                <x-translation-workbench::ui.common.tooltip-content
                                    :heading="__('translation-workbench.translation.translation')"
                                    :text="__(
                                        'Approved translation revision selected for this publication. This is the planned value; the column alone does not confirm that it has already been written.',
                                    )"
                                />
                            </flux:tooltip>
                        </flux:table.column>
                        {{-- Table Header Column Status --}}
                        <flux:table.column align="center">
                            <flux:tooltip>
                                <flux:callout.heading class="mr-2">
                                    {{ __('ui.state.status') }}
                                </flux:callout.heading>
                                <x-translation-workbench::ui.common.tooltip-content
                                    :heading="__('ui.state.status')"
                                    :text="__(
                                        'Compares the entire current language file with this publication plan. Green: matches the planned result. Sky: still matches the initial version. Red: differs from both versions. Select the status icon for details.',
                                    )"
                                />
                            </flux:tooltip>
                        </flux:table.column>
                    </flux:table.columns>
                    {{-- Table Body Rows --}}
                    <flux:table.rows>

                        @foreach ($publication['changes'] as $change)
                            @php
                                $file = $publication['files'][$change['path']];
                                $matchesResult = $file['current'] === $file['after'];
                                $matchesInitial = $file['current'] === $file['before'];
                                $statusText = $matchesResult
                                    ? __('File matches the publication result.')
                                    : ($matchesInitial
                                        ? __('File still matches the initial version.')
                                        : __('File changed outside this publication. Recheck before continuing.'));
                                if (
                                    $change['before'] !== null &&
                                    $change['before'] === $change['after'] &&
                                    $matchesResult
                                ) {
                                    $statusText =
                                        $publication['state'] === 'complete'
                                            ? __(
                                                'Already present in file. Agreement with the approved revision has been confirmed and recorded.',
                                            )
                                            : __(
                                                'Already present in file. Confirm to record agreement with the approved revision; unchanged files will not be rewritten. This confirmation does not establish the original origin of the value.',
                                            );
                                }
                                $statusIcon = $matchesResult
                                    ? 'check-circle'
                                    : ($matchesInitial
                                        ? 'clock'
                                        : 'exclamation-triangle');
                                $statusColor = $matchesResult ? 'green' : ($matchesInitial ? 'sky' : 'red');
                            @endphp

                            {{-- Table Body Row --}}
                            <flux:table.row
                                wire:key="publication-change-{{ $publication['run'] }}-{{ $change['revision'] }}"
                            >
                                {{-- Table Body Row Column Key --}}
                                <flux:table.cell align="end">
                                    <flux:callout.text class="ml-2 tabular-nums">
                                        #{{ $change['key_id'] }}
                                    </flux:callout.text>
                                </flux:table.cell>
                                {{-- Table Body Row Column Locale --}}
                                <flux:table.cell>
                                    <div class="flex items-center gap-2">
                                        <flux:flag
                                            circle
                                            size="xs"
                                            :country="$translationFlagCountries[$change['locale']] ?? null"
                                        />
                                        <flux:callout.text>
                                            {{ $change['locale'] }}
                                        </flux:callout.text>
                                    </div>
                                </flux:table.cell>
                                {{-- Table Body Row Column Open in VSC --}}
                                <flux:table.cell align="center">
                                    @php
                                        $languageRoot =
                                            $testToken !== ''
                                                ? app(
                                                        \Gunreip\TranslationWorkbench\Support\WorkbenchTestEnvironment::class,
                                                    )->root() . '/lang'
                                                : lang_path();
                                        $languageFile = $languageRoot . '/' . $change['path'];
                                        $editorPath = str_replace(
                                            '%2F',
                                            '/',
                                            rawurlencode(str_replace('\\', '/', $languageFile)),
                                        );
                                        $editorUrl =
                                            'vscode://vscode-remote/wsl+' .
                                            rawurlencode(
                                                (string) config('translation-workbench.editor.vscode_wsl_distro'),
                                            ) .
                                            $editorPath .
                                            ':1:1';
                                    @endphp
                                    <flux:tooltip
                                        wire:key="publication-vsc-{{ $publication['run'] }}-{{ $change['revision'] }}"
                                    >
                                        <flux:button
                                            type="button"
                                            size="xs"
                                            color="sky"
                                            variant="ghost"
                                            icon="external-link"
                                            :href="$editorUrl"
                                            :aria-label="__('Open language file in VS Code')"
                                        />
                                        <x-translation-workbench::ui.common.tooltip-content :heading="__('Open language file in VS Code')">
                                            <x-translation-workbench::ui.common.path-preview
                                                :vsc="false"
                                                :path="$languageFile"
                                                :tooltip="false"
                                                :length="60"
                                                side="center"
                                            />
                                        </x-translation-workbench::ui.common.tooltip-content>
                                    </flux:tooltip>
                                </flux:table.cell>
                                {{-- Table Body Row Column File / Translation Key --}}
                                <flux:table.cell class="flex flex-col gap-1">
                                    {{-- <div class="flex flex-col gap-1"> --}}
                                    <div class="flex items-center gap-1">
                                        <flux:icon.document-text
                                            class="size-4 shrink-0"
                                            aria-hidden="true"
                                        />
                                        <x-translation-workbench::ui.common.path-preview
                                            :vsc="false"
                                            :path="'lang/' . $change['path']"
                                            :length="36"
                                            side="center"
                                        />
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <flux:icon.key
                                            class="size-4 shrink-0"
                                            aria-hidden="true"
                                        />
                                        <x-translation-workbench::ui.common.text-preview
                                            :mono="true"
                                            :text="$change['key']"
                                            :length="36"
                                            :heading="__('translation-workbench.translation.translation_key')"
                                        />
                                    </div>
                                    {{-- </div> --}}
                                </flux:table.cell>
                                {{-- Table Body Row Column Before Preperation --}}
                                <flux:table.cell>
                                    @if ($change['before'] === null)
                                        <flux:tooltip toggleable>
                                            <flux:badge
                                                type="button"
                                                as="button"
                                                color="sky"
                                                icon="plus"
                                                label="{{ __('New entry') }}"
                                            />
                                            <x-translation-workbench::ui.common.tooltip-content
                                                :heading="__('New entry')"
                                                :text="__(
                                                    'When this publication was prepared, the language file had no entry for this translation key.',
                                                )"
                                            />
                                        </flux:tooltip>
                                    @elseif ($change['before'] === '')
                                        <span class="text-fuchsia-500">
                                            {{ __('Empty string') }}
                                        </span>
                                    @else
                                        <x-translation-workbench::ui.common.text-preview
                                            :text="$change['before']"
                                            :length="45"
                                            :heading="__('Translation before')"
                                        />
                                    @endif
                                </flux:table.cell>
                                {{-- Table Body Row Column Planned Value --}}
                                <flux:table.cell>
                                    @if ($change['after'] === '')
                                        {{ __('Empty string') }}
                                    @else
                                        <x-translation-workbench::ui.common.text-preview
                                            :text="$change['after']"
                                            :length="45"
                                            :heading="__('translation-workbench.translation.translation')"
                                        />
                                    @endif
                                </flux:table.cell>
                                {{-- Table Body Row Column Status --}}
                                <flux:table.cell align="center">
                                    <flux:tooltip toggleable>
                                        <flux:button
                                            size="sm"
                                            variant="ghost"
                                            :icon="$statusIcon"
                                            :color="$statusColor"
                                            :aria-label="$statusText"
                                        />
                                        <x-translation-workbench::ui.common.tooltip-content
                                            :heading="__('File comparison')"
                                            :text="[
                                                $statusText,
                                                __('Revision #:revision · :locale', [
                                                    'revision' => $change['revision'],
                                                    'locale' => $change['locale'],
                                                ]),
                                            ]"
                                        />
                                    </flux:tooltip>
                                </flux:table.cell>
                            </flux:table.row>
                        @endforeach
                    </flux:table.rows>
                </flux:table>
            </flux:callout>

            @if (in_array($publication['state'], ['prepared', 'writing', 'interrupted'], true))
                @if (!empty($publication['blocker']))
                    <flux:callout
                        color="amber"
                        icon="exclamation-triangle"
                        :heading="$publication['blocker']['heading']"
                    >
                        <flux:callout.text>{{ __('Review closure below to release the reserved language files.') }}
                        </flux:callout.text>
                    </flux:callout>
                @else
                    <flux:callout.text>
                        {{ __('Confirmation writes the planned language files. Current approval and file hashes are checked again. Source code is not rewritten.') }}
                    </flux:callout.text>
                @endif
                <div class="flex flex-wrap justify-end gap-3">
                    <flux:button.group>
                        <flux:button
                            size="sm"
                            color="sky"
                            variant="filled"
                            square
                            wire:click="previewClosure"
                        >
                            <flux:icon.pen-off class="size-5" />
                        </flux:button>
                        <flux:button
                            size="sm"
                            color="sky"
                            variant="filled"
                            wire:click="previewClosure"
                        >
                            {{ __('Review closure without further writes') }}
                        </flux:button>
                    </flux:button.group>
                    @if (empty($publication['blocker']) && (int) $publication['actor'] === (int) auth()->id())
                        <flux:button.group>
                            <flux:button
                                size="sm"
                                color="green"
                                variant="filled"
                                square
                                x-on:click="confirmPublication()"
                                x-bind:disabled="publishing"
                            >
                                <flux:icon.circle-dashed-check class="size-5" />
                            </flux:button>
                            <flux:button
                                size="sm"
                                color="green"
                                variant="filled"
                                x-on:click="confirmPublication()"
                                x-bind:disabled="publishing"
                            >
                                {{ __('Confirm / resume publication') }}
                            </flux:button>
                        </flux:button.group>
                    @elseif (empty($publication['blocker']))
                        <flux:callout.text>
                            {{ __('The preparing user must confirm or resume this run.') }}
                        </flux:callout.text>
                    @endif
                </div>
                @if ($closure)
                    <flux:callout color="amber">
                        <flux:callout.heading>
                            {{ __('Close this run without further writes?') }}
                        </flux:callout.heading>
                        <flux:callout.text>
                            {{ __('Already written files remain as they are. Closing does not roll them back. The current file state is recorded and reservations are released.') }}
                        </flux:callout.text>
                        @include(
                            'translation-workbench::livewire.translation-workbench.shared.reason-select',
                            ['reasonField' => 'closureReason', 'reasonLabel' => __('translation-workbench.closure.reason_for_closure')]
                        )
                        <flux:button.group>
                            <flux:button
                                size="sm"
                                color="green"
                                variant="filled"
                                square
                                wire:click="closePublication"
                            >
                                <flux:icon.check-check class="size-5" />
                            </flux:button>
                            <flux:button
                                size="sm"
                                color="green"
                                variant="filled"
                                wire:click="closePublication"
                            >
                                {{ __('translation-workbench.closure.confirm_closure') }}
                            </flux:button>
                        </flux:button.group>
                    </flux:callout>
                @endif
            @elseif ($publication['state'] === 'complete')
                <flux:callout
                    color="green"
                    icon="check"
                    heading="{{ __('Publication Complete') }}"
                    text="{{ __('Publication was completed. The file comparison above shows whether that result still matches the files now.') }}"
                />
            @else
                <flux:callout
                    color="amber"
                    icon="x-mark"
                    heading="{{ __('Run Closed') }}"
                    text="{{ __('This run is closed. It cannot write files again.') }}"
                />
            @endif
        </div>
    @endif
</flux:modal>
