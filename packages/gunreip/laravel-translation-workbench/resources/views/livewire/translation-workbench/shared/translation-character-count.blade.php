@props(['field'])

<div
    class="text-end text-xs tabular-nums"
    x-data="{
        segmenter: typeof Intl.Segmenter === 'function' ? new Intl.Segmenter() : null,
        get count() {
            const text = this.$wire.$get(@js($field)) ?? '';

            return Array.from(this.segmenter ? this.segmenter.segment(text) : text)
                .length.toLocaleString(@js(str_replace('_', '-', app()->getLocale())));
        }
    }"
    x-cloak
>
    <flux:callout.text>
        {{ __('translation-workbench.characters.characters') }}
        <output
            data-translation-character-count="{{ $field }}"
            aria-live="off"
            x-text="count"
        ></output>
    </flux:callout.text>
</div>
