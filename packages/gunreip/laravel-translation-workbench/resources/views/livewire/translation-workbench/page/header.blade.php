<x-ui.headers.page
    :data-workbench-testcase-available="app()->environment('local', 'testing') ? 'true' : null"
    :title="__('ui.translation.translation-workbench')"
    :description="__('translation-workbench.literal.findings_key_assignments_and_translation_drafts')"
>
    @if (config('app.env') === 'local' && auth()->check() && $testToken === '')
        <livewire:translation-inspector placement="workbench" />
    @endif
</x-ui.headers.page>
