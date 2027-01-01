@props([
    'path',
    'line' => null,
    'column' => null,
    'optionalPosition' => false,
    'color' => null,
    'heading' => null,
    'description' => null,
    'previewUrl' => false,
])

@php
    $sourcePath = str_replace('\\', '/', (string) $path);
    $absolutePath = str_starts_with($sourcePath, '/')
        ? $sourcePath
        : app(\Gunreip\TranslationWorkbench\Support\WorkbenchTestEnvironment::class)->root() . '/' . $sourcePath;
    $file = str_replace('%2F', '/', rawurlencode(str_replace('\\', '/', $absolutePath)));
    $distro = rawurlencode((string) config('translation-workbench.editor.vscode_wsl_distro'));

    // Findings can point to just a file or a line. Other callers default to the first character.
    $position = max(1, (int) $line) . ':' . max(1, (int) $column);
    if ($optionalPosition) {
        $position = $line ? (int) $line . ($column ? ':' . (int) $column : '') : '';
    }
    $suffix = $position === '' ? '' : ':' . $position;
    $editorUrl = 'vscode://vscode-remote/wsl+' . $distro . $file . $suffix;
    $label = $heading ?? ($position === ''
        ? __('translation-workbench.source.open_source_in_vs_code')
        : __('Open source in VS Code at :position', ['position' => $position]));
@endphp

<flux:tooltip {{ $attributes }}>
    <flux:button
        class="shrink-0"
        size="xs"
        variant="ghost"
        :color="$color"
        square
        :icon="isset($icon) ? null : 'external-link'"
        :href="$editorUrl"
        :aria-label="$label"
    >
        {{ $icon ?? '' }}
    </flux:button>
    <x-translation-workbench::ui.common.tooltip-content
        :heading="$heading ?? __('translation-workbench.source.open_source_in_vs_code')"
        :text="$description ?? ($slot->isEmpty() && !$previewUrl ? $path . $suffix : [])"
    >
        @if ($previewUrl)
            <x-translation-workbench::ui.common.path-preview
                :vsc="false"
                :path="$editorUrl"
                :tooltip="false"
                :length="60"
                side="center"
            />
        @endif
        {{ $slot }}
    </x-translation-workbench::ui.common.tooltip-content>
</flux:tooltip>
