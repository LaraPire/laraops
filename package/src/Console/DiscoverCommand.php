<?php

namespace LaraOps\Console;

use Illuminate\Console\Command;
use LaraOps\Facades\LaraOps;

class DiscoverCommand extends Command
{
    protected $signature = 'laraops:module:discover';
    protected $description = 'Discover LaraOps modules';

    public function handle(): int
    {
        $this->info('🔍 Discovering LaraOps modules...');
        
        $modulesPath = config('laraops.modules_path', base_path('modules'));
        $moduleManager = LaraOps::modules();
        
        $discovered = $moduleManager->discoverModules($modulesPath);
        
        if (empty($discovered)) {
            $this->warn('No modules found.');
            $this->line("Modules path: {$modulesPath}");
            $this->line('Create modules in this directory with a module.json file');
            return self::SUCCESS;
        }

        $this->info("Found " . count($discovered) . " module(s):");
        
        $headers = ['Name', 'Path', 'Provider', 'Status'];
        $rows = [];

        foreach ($discovered as $module) {
            $loaded = $moduleManager->loadModule($module);
            
            $rows[] = [
                $module['config']['name'] ?? 'Unknown',
                basename($module['path']),
                $module['config']['provider'] ?? 'N/A',
                $loaded ? '✅ Loaded' : '❌ Failed',
            ];
        }

        $this->table($headers, $rows);
        
        $this->newLine();
        $this->info('✅ Module discovery complete.');
        $this->line('Run: php artisan laraops:modules to see loaded modules');

        return self::SUCCESS;
    }
}