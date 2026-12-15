<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        if (! $this->migrator->exists('app_general.translationInspectorMode')) {
            $this->migrator->add('app_general.translationInspectorMode', '');
        }
    }

    public function down(): void
    {
        $this->migrator->deleteIfExists('app_general.translationInspectorMode');
    }
};
