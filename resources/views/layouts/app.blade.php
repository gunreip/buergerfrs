<x-layouts::app.sidebar :title="$title ?? null">
    <flux:main>
        {{ $slot }}
        @include('partials.footer')
    </flux:main>

    @if (config('app.env') === 'local' && auth()->check())
        <livewire:translation-inspector placement="floating" />
    @endif
</x-layouts::app.sidebar>
