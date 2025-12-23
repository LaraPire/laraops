<?php

namespace LaraOps\Console;

use Illuminate\Console\Command;
use LaraOps\Facades\LaraOps;

class ModuleListCommand extends Command
{
    protected $signature = 'laraops:modules
                            {--a|all : Show all modules including disabled}
                            {--d|detailed : Show detailed information}';

    protected $description = 'List available LaraOps modules';

    public function handle(): int
    {
        $modules = LaraOps::modules()->getRegisteredModules();

        if (empty($modules)) {
            $this->info('No modules installed.');
            $this->line('Use: php artisan laraops:module:discover to discover modules');
            return self::SUCCESS;
        }

        if ($this->option('detailed')) {
            $this->showDetailedList($modules);
        } else {
            $this->showSimpleList($modules);
        }

        return self::SUCCESS;
    }

    protected function showSimpleList(array $modules): void
    {
        $headers = ['Name', 'Status', 'Version', 'Description'];
        $rows = [];

        foreach ($modules as $module) {
            $config = LaraOps::modules()->getModuleConfig($module);

            if ($config || $this->option('all')) {
                $rows[] = [
                    $config['name'] ?? $module,
                    $config['enabled'] ?? false ? '✅ Enabled' : '❌ Disabled',
                    $config['version'] ?? 'N/A',
                    $config['description'] ?? 'No description',
                ];
            }
        }

        $this->table($headers, $rows);
    }

    protected function showDetailedList(array $modules): void
    {
        foreach ($modules as $module) {
            $config = LaraOps::modules()->getModuleConfig($module);

            if ($config || $this->option('all')) {
                $moduleName = $config['name'] ?? $module;
                $this->line("<fg=cyan>Module:</> {$moduleName}");

                $this->line("<fg=gray>ID:</> {$module}");

                $version = $config['version'] ?? 'N/A';
                $this->line("<fg=gray>Version:</> {$version}");

                $status = ($config['enabled'] ?? false) ? '✅ Enabled' : '❌ Disabled';
                $this->line("<fg=gray>Status:</> {$status}");

                $description = $config['description'] ?? 'No description';
                $this->line("<fg=gray>Description:</> {$description}");
                if (!empty($config['menu']) && is_array($config['menu'])) {
                    $menuCount = count($config['menu']);
                    $this->line("<fg=gray>Menu Items:</> {$menuCount}");
                    foreach ($config['menu'] as $item) {
                        $this->line("  - {$item['title']}" ?? $item);
                    }
                }

                if (!empty($config['permissions']) && is_array($config['permissions'])) {
                    $this->line("<fg=gray>Permissions:</> " . implode(', ', $config['permissions']));
                }

                if (!empty($config['dependencies']) && is_array($config['dependencies'])) {
                    $this->line("<fg=gray>Dependencies:</> " . implode(', ', $config['dependencies']));
                }

                $this->newLine();
            }

        }
    }
}