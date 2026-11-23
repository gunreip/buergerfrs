{{-- resources/views/components/admin/⚡translation-statistics.blade.php --}}

<flux:card>

    <x-ui.headers.page
        :title="__('Translation Statistics')"
    />

    @include('components.admin.partials.translation-statistics.workbench')

</flux:card>
