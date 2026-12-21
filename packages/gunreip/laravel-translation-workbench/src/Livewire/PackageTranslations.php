<?php

namespace Gunreip\TranslationWorkbench\Livewire;

use ErrorException;
use Gunreip\TranslationWorkbench\Foundation\PackageTranslationSources;
use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorAccess;
use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorLocales;
use Gunreip\TranslationWorkbench\Generation\BaselineValueReader;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Illuminate\Translation\FileLoader;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use RuntimeException;

class PackageTranslations extends Component
{
    use WithoutUrlPagination, WithPagination;

    private const FILES_PAGE = 'packageTranslationFilesPage';

    private const PAGE_SIZES = [10, 25, 50, 100];

    #[Locked]
    public string $section = '';

    public bool $detailsOpen = false;

    #[Locked]
    public string $selectedFile = '';

    public string $search = '';

    public string $filterLocale = '';

    public int $filesPerPage = 25;

    public int $keysPerPage = 25;

    public function boot(TranslationWorkbenchEditorAccess $access): void
    {
        $access->authorize();
    }

    public function openDetails(string $id): void
    {
        if (! isset($this->files[$id])) {
            return;
        }

        $this->selectedFile = $id;
        $this->reset('search');
        $this->resetPage('packageTranslationKeysPage');
        $this->detailsOpen = true;
    }

    public function updatedSearch(): void
    {
        $this->resetPage('packageTranslationKeysPage');
    }

    public function updatedFilterLocale(): void
    {
        $this->resetPage(self::FILES_PAGE);
    }

    public function updatedFilesPerPage(): void
    {
        if (! in_array($this->filesPerPage, self::PAGE_SIZES, true)) {
            $this->reset('filesPerPage');
        }

        $this->resetPage(self::FILES_PAGE);
    }

    public function updatedKeysPerPage(): void
    {
        if (! in_array($this->keysPerPage, self::PAGE_SIZES, true)) {
            $this->reset('keysPerPage');
        }

        $this->resetPage('packageTranslationKeysPage');
    }

    #[Computed]
    public function source(): ?array
    {
        return app(PackageTranslationSources::class)->groups()[$this->section] ?? null;
    }

    #[Computed]
    public function files(): array
    {
        $loader = app('translator')->getLoader();
        if (! $loader instanceof FileLoader) {
            return [];
        }

        $files = [];
        $filesystem = app(Filesystem::class);
        foreach ($this->source['namespaces'] ?? [] as $namespace => $root) {
            foreach ($filesystem->allFiles($root) as $file) {
                $relative = $file->getRelativePathname();
                if ($file->isLink() || ! str_contains($relative, '/') || $file->getExtension() !== 'php') {
                    continue;
                }

                [$locale, $group] = explode('/', substr($relative, 0, -4), 2);
                $path = $file->getPathname();
                $overrides = [];
                foreach ($loader->paths() as $localRoot) {
                    $override = rtrim($localRoot, '/').'/vendor/'.$namespace.'/'.$relative;
                    if (is_file($override)) {
                        $overrides[] = $override;
                    }
                }

                $id = hash('sha256', $namespace.'/'.$relative);
                $files[$id] = compact('id', 'namespace', 'locale', 'group', 'path', 'overrides');
            }
        }

        uasort($files, fn ($left, $right) => [$left['namespace'], $left['locale'], $left['group']]
            <=> [$right['namespace'], $right['locale'], $right['group']]);

        return $files;
    }

    private function readKeys(string $path, string $locale, string $group): ?array
    {
        $hash = @hash_file('sha256', $path);
        if ($hash === false) {
            return null;
        }

        return cache()->remember('tw-package-translation:'.hash('sha256', $path.$hash.$locale.$group), 300, function () use ($path, $locale, $group, $hash) {
            try {
                $rows = (new BaselineValueReader)->phpFile($path, $locale, $group, $hash);

                return array_column($rows, 'value', 'key');
            } catch (RuntimeException|ErrorException) {
                return null;
            }
        });
    }

    private function details(?array $file): array
    {
        if ($file === null) {
            return [[], false];
        }

        $group = $file['namespace'].'::'.$file['group'];
        $packageKeys = $this->readKeys($file['path'], $file['locale'], $group);
        $unreadable = $packageKeys === null;
        $localKeys = [];
        foreach ($file['overrides'] as $path) {
            $keys = $this->readKeys($path, $file['locale'], $group);
            $unreadable = $unreadable || $keys === null;
            $localKeys = array_replace($localKeys, $keys ?? []);
        }

        $rows = [];
        $search = trim($this->search);
        foreach (array_keys(($packageKeys ?? []) + $localKeys) as $key) {
            $package = $packageKeys[$key] ?? null;
            $local = $localKeys[$key] ?? null;
            if ($search === '' || Str::contains($key, $search, ignoreCase: true)
                || Str::contains($package ?? '', $search, ignoreCase: true)
                || Str::contains($local ?? '', $search, ignoreCase: true)) {
                $rows[] = compact('key', 'package', 'local');
            }
        }

        return [$rows, $unreadable];
    }

    private function paginate(array $rows, string $name, int $perPage): LengthAwarePaginator
    {
        $total = count($rows);
        $page = max(1, min((int) $this->getPage($name), (int) ceil($total / $perPage)));

        return new LengthAwarePaginator(array_slice($rows, ($page - 1) * $perPage, $perPage), $total, $perPage, $page, ['pageName' => $name]);
    }

    public function render()
    {
        $inventory = $this->files;
        $locales = array_unique(array_column($inventory, 'locale'));
        natcasesort($locales);
        $filtered = $this->filterLocale === '' ? $inventory : array_filter(
            $inventory, fn (array $file) => $file['locale'] === $this->filterLocale,
        );
        $files = $this->paginate(array_values($filtered), self::FILES_PAGE, $this->filesPerPage);
        $files->through(function (array $file): array {
            $keys = $this->readKeys($file['path'], $file['locale'], $file['namespace'].'::'.$file['group']);

            return $file + ['count' => $keys === null ? null : count($keys)];
        });
        $file = $this->detailsOpen ? ($inventory[$this->selectedFile] ?? null) : null;
        [$entries, $unreadable] = $this->details($file);

        return view('translation-workbench::livewire.translation-workbench.tabs.translation-files.packages', [
            'packageName' => $this->source['name'] ?? __('Package translations'),
            'files' => $files,
            'file' => $file,
            'localeOptions' => $locales,
            'flags' => TranslationWorkbenchEditorLocales::flagCountries($locales),
            'entries' => $this->paginate($entries, 'packageTranslationKeysPage', $this->keysPerPage),
            'pageSizes' => self::PAGE_SIZES,
            'unreadable' => $unreadable,
        ]);
    }
}
