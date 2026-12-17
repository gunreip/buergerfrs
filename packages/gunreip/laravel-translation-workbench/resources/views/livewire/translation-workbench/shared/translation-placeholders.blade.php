@php
    $states = $field === 'sourceLanguageValue'
        ? ['source' => ['amber', 'exclamation-circle', __('Source placeholder'), __('Keep this placeholder unchanged in the translation.')]]
        : [
            'matching' => ['green', 'check', __('Matching placeholder'), __('This placeholder appears in both the source and the translation.')],
            'missing' => ['red', 'exclamation-circle', __('Missing source placeholder'), __('Add this source placeholder to the translation.')],
            'unexpected' => ['red', 'exclamation-circle', __('Unexpected target placeholder'), __('This placeholder appears only in the translation. Check its spelling.')],
        ];
@endphp
<div
    x-data="{
        names(text) {
            const sequences = (text ?? '').match(/(?<![:\p{L}\p{N}_]):[\p{L}_][\p{L}\p{N}_]*(?:::[\p{L}_][\p{L}\p{N}_]*)*/gu) ?? [];
            return [...new Set(sequences.flatMap(sequence => sequence.slice(1).split('::').map(name => ':' + name)))];
        },
        get groups() {
            const source = this.names(this.$wire.sourceLanguageValue);
            @if ($field === 'sourceLanguageValue')
                return { source };
            @else
                const target = this.names(this.$wire.$get(@js($field)));
                return {
                    matching: source.filter(name => target.includes(name)),
                    missing: source.filter(name => !target.includes(name)),
                    unexpected: target.filter(name => !source.includes(name)),
                };
            @endif
        }
    }"
    x-show="Object.values(groups).some(names => names.length)"
    x-cloak
    class="flex flex-wrap items-center gap-1"
>
    @foreach ($states as $state => [$color, $icon, $description, $hint])
        <template x-for="name in groups['{{ $state }}']" :key="name">
            <flux:tooltip>
                <flux:badge tabindex="0" :color="$color" :icon="$icon" size="sm">
                    <span class="sr-only">{{ $description }}</span>
                    <span x-text="name"></span>
                </flux:badge>
                <x-translation-workbench::ui.common.tooltip-content :heading="$description" :text="$hint" />
            </flux:tooltip>
        </template>
    @endforeach
</div>
