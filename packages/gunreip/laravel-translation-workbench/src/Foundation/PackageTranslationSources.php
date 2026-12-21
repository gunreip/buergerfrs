<?php

namespace Gunreip\TranslationWorkbench\Foundation;

use Composer\InstalledVersions;
use Illuminate\Translation\FileLoader;

class PackageTranslationSources
{
    /**
     * @return array<string, array{name: string, namespaces: array<string, string>}>
     */
    public function groups(): array
    {
        $loader = app('translator')->getLoader();
        if (! $loader instanceof FileLoader || $loader->namespaces() === []) {
            return [];
        }

        $packagePaths = [];
        $rootPackage = InstalledVersions::getRootPackage()['name'];
        foreach (InstalledVersions::getInstalledPackages() as $name) {
            $path = InstalledVersions::getInstallPath($name);
            if ($name !== $rootPackage && $path !== null && ($root = realpath($path)) !== false) {
                $packagePaths[$name] = $root;
            }
        }
        uasort($packagePaths, fn (string $left, string $right) => strlen($right) <=> strlen($left));

        $groups = [];
        foreach ($loader->namespaces() as $namespace => $directory) {
            $root = realpath($directory);
            if ($root === false || ! is_dir($root) || ! is_readable($root)) {
                continue;
            }

            $package = null;
            foreach ($packagePaths as $name => $path) {
                if ($root === $path || str_starts_with($root, $path.DIRECTORY_SEPARATOR)) {
                    $package = $name;
                    break;
                }
            }

            $section = 'package-'.hash('sha256', $package === null ? 'namespace:'.$namespace : 'composer:'.$package);
            $groups[$section]['name'] = $package ?? $namespace;
            $groups[$section]['namespaces'][$namespace] = $root;
        }

        uasort($groups, fn (array $left, array $right) => $left['name'] <=> $right['name']);

        return $groups;
    }
}
