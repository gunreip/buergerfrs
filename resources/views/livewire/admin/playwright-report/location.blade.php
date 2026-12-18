@if (isset($location['file'], $location['line']))
    <span class="inline-flex items-center gap-1 font-mono text-xs">
        {{ $location['file'] }}:{{ $location['line'] }}:{{ $location['column'] ?? 1 }}
        @if (preg_match('~^[\w./-]+$~D', $location['file']) && !str_contains($location['file'], '..'))
            <x-translation-workbench::ui.common.vsc-link
                :path="'tests/Browser/'.$location['file']"
                :line="$location['line']"
                :column="$location['column'] ?? 1"
            />
        @endif
    </span>
@endif
