@php($summary = $sharedSummaries[$candidateFinding] ?? [])
@if (($summary['candidates'] ?? 0) >= 2 || ($summary['shared'] ?? 0) >= 2)
    <div class="flex flex-col items-start gap-2">
        @if (($summary['candidates'] ?? 0) >= 2 && ($summary['shared'] ?? 0) < 2)
            <flux:tooltip>
                <flux:badge
                    size="sm"
                    color="sky"
                    icon="search-exclamation-point"
                    icon-variant="outline"
                    label="{{ __('Shared candidate') }}{{ $showCandidateCount ?? true ? ' · ' . ($candidateDisplayCount ?? $summary['candidates']) : '' }}"
                />
                <x-translation-workbench::ui.common.tooltip-content
                    :heading="__('Shared candidate :summary', ['summary' => $summary['candidates']])"
                    :text="__(
                        'These findings use the same source text, translation function and arguments. They may share a translation key.',
                    )"
                />
            </flux:tooltip>
        @endif
        @if (($summary['shared'] ?? 0) >= 2)
            <flux:tooltip>
                <flux:badge
                    size="sm"
                    color="green"
                    icon="search-check"
                    icon-variant="outline"
                    label="{{ __('translation-workbench.key.shared_key') }} · {{ $summary['shared'] }}"
                />
                <x-translation-workbench::ui.common.tooltip-content
                    :heading="__('translation-workbench.key.shared_key :summary', ['summary' => $summary['shared']])"
                    :text="__(
                        'Because the translation key is used in multiple entries, this entry shares the same key.',
                    )"
                />
            </flux:tooltip>
        @endif
    </div>
@endif
