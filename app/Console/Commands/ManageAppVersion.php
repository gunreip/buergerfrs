<?php

namespace App\Console\Commands;

use App\Support\ActivityLog\ConsoleActivityContext;
use App\Support\AppVersion;
use App\Support\VersionManifest;
use App\Support\WatchVersion;
use Illuminate\Console\Command;
use InvalidArgumentException;
use Throwable;

class ManageAppVersion extends Command
{
    protected $signature = 'app:version {component?} {--bump= : major, minor or patch} {--set= : Explicit Major.Minor.Patch version}
        {--dry-run : Preview the change without writing the manifest or logging activity}';

    protected $description = 'Show or update independent application, Workbench and TW-Graph versions.';

    public function handle(VersionManifest $manifest, AppVersion $appVersion): int
    {
        try {
            $component = $this->argument('component');
            $bump = $this->option('bump');
            $set = $this->option('set');
            $dryRun = $this->option('dry-run');
            if ($dryRun && ($component === null || ($bump === null && $set === null))) {
                throw new InvalidArgumentException('Use --dry-run with a component and either --bump or --set.');
            }
            if ($component === null) {
                if ($bump !== null || $set !== null) {
                    throw new InvalidArgumentException('Specify a component to change its version.');
                }
                $this->table(['Component', 'Version'], collect($manifest->all())->map(fn ($version, $name) => [$name, $version])->values()->all());
                $this->line('Git: '.$appVersion->label());
                $watch = app(WatchVersion::class)->current($appVersion->commit());
                if ($watch !== null) {
                    $this->line('Watch: '.$watch['count'].' ('.$watch['updated_at'].')');
                }
            } elseif ($bump === null && $set === null) {
                $version = $manifest->all()[$component] ?? throw new InvalidArgumentException('Unknown component: '.$component);
                $this->line($component.': '.$version);
            } else {
                $before = $manifest->all()[$component] ?? null;
                $version = $manifest->update($component, $bump, $set, dryRun: $dryRun);
                if ($dryRun) {
                    $this->line($component.': '.$before.' -> '.$version);

                    return self::SUCCESS;
                }

                try {
                    activity('project')
                        ->event('app.version.updated')
                        ->withProperties(ConsoleActivityContext::merge($this, [
                            'component' => $component,
                            'before' => $before,
                            'after' => $version,
                        ]))
                        ->log('Application component version updated.');
                } catch (Throwable $exception) {
                    $this->warn('Activity log write failed: '.$exception->getMessage());
                }
                $this->info($component.': '.$version.' — commit versions.json with the corresponding code changes.');
            }

            return self::SUCCESS;
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }
    }
}
