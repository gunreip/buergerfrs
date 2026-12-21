<x-ui.headers.page
    :data-workbench-testcase-available="app()->environment('local', 'testing') ? 'true' : null"
    :title="__('ui.translation.translation-workbench')"
    :description="__('Findings, key assignments and translation drafts.')"
>
    @if (config('app.env') === 'local' && auth()->check() && $testToken === '')
        <livewire:translation-inspector placement="workbench" />
    @endif
</x-ui.headers.page>
