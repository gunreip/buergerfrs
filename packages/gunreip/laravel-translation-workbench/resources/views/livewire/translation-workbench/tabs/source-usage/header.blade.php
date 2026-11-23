{{-- <div class="flex flex-wrap items-center gap-3"> --}}
<flux:callout.heading>
    {{ __('Review source usage') }} · {{ __('translation-workbench.buttons.open') }}: {{ $openCount }}
</flux:callout.heading>
{{-- </div> --}}
<flux:callout.text>
    {{ __('Decide how each source occurrence should be handled. DatabaseValue completes this usage review; Translate queues translation work and does not mean that a translation is finished.') }}
</flux:callout.text>
