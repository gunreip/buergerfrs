@props(['ids', 'label'])

<span
    class="inline-flex items-center gap-1"
    x-data="{
        ids: @js(array_map('strval', $ids)),
        get selected() {
            const checked = new Set($wire.linkedCandidateIds.map(String));
            return this.ids.filter(id => checked.has(id)).length;
        },
        toggle(checked) {
            const next = new Set($wire.linkedCandidateIds.map(String));
            this.ids.forEach(id => checked ? next.add(id) : next.delete(id));
            $wire.linkedCandidateIds = Array.from(next);
        }
    }"
>
    <flux:callout.text class="inline-flex items-center gap-1">
        <flux:checkbox
            :aria-label="$label"
            x-effect="
    $el.checked = selected === ids.length;
    $el.indeterminate = selected > 0 && selected < ids.length;
    "
            x-on:change="toggle($el.checked)"
        />
        <span x-text="'(' + selected + ')'">(0)</span>
    </flux:callout.text>
</span>
