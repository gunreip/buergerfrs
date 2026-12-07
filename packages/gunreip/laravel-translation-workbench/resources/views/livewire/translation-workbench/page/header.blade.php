<x-ui.headers.page
    :title="__('Translation Workbench')"
    :description="__('Findings, key assignments and translation drafts.')"
>
    @if (app()->environment('local', 'testing'))
        <flux:toggle
            class="hover:cursor-pointer"
            size="sm"
            disabled
            wire:click="toggleTestcase"
            wire:loading.attr="disabled"
            wire:target="toggleTestcase"
            :checked="$testToken !== ''"
            :on-label="__('translation-workbench.testcase.button.testcase-on')"
            :off-label="__('translation-workbench.testcase.button.testcase-off')"
            :tooltip="__('translation-workbench.testcase.literals.each_activation_starts_with_fresh_test_datasets_saving_only_changes_the_test_database')"
        >
            <x-slot:icon>
                <flux:icon.check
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
    @endif
</x-ui.headers.page>
