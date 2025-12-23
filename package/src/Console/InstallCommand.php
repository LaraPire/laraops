<?php

namespace LaraOps\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class InstallCommand extends Command
{
    protected $signature = 'laraops:install';
    protected $description = 'Install LaraOps core system';

    public function handle(): int
    {
        $this->info('🚀 Installing LaraOps Core...');
        
        // Publish configuration
        $this->call('vendor:publish', [
            '--provider' => 'LaraOps\Core\Providers\LaraOpsServiceProvider',
            '--tag' => 'laraops-config',
            '--force' => true,
        ]);

        // Publish views
        $this->call('vendor:publish', [
            '--provider' => 'LaraOps\Core\Providers\LaraOpsServiceProvider',
            '--tag' => 'laraops-views',
            '--force' => true,
        ]);

        // Publish translations
        $this->call('vendor:publish', [
            '--provider' => 'LaraOps\Core\Providers\LaraOpsServiceProvider',
            '--tag' => 'laraops-lang',
            '--force' => true,
        ]);

        // Create modules directory
        $modulesPath = config('laraops.modules_path', base_path('modules'));
        if (!File::exists($modulesPath)) {
            File::makeDirectory($modulesPath, 0755, true);
            $this->info("✅ Created modules directory: {$modulesPath}");
        }

        // Add .env variables
        $this->addEnvVariables();

        $this->info('✅ LaraOps Core installed successfully!');
        $this->info('👉 Access at: http://127.0.0.1:8000/' . config('laraops.path', '__laraops__'));
        $this->info('📚 Run: php artisan laraops:modules to see available modules');

        return self::SUCCESS;
    }

    protected function addEnvVariables(): void
    {
        $envPath = base_path('.env');
        
        if (!File::exists($envPath)) {
            return;
        }

        $envContent = File::get($envPath);
        $variables = [
            'LARAOPS_ENABLED' => 'true',
            'LARAOPS_PATH' => '__laraops__',
            'LARAOPS_DEFAULT_LOCALE' => 'en',
        ];

        foreach ($variables as $key => $value) {
            if (!str_contains($envContent, $key)) {
                File::append($envPath, "\n{$key}={$value}");
                $this->info("✅ Added {$key} to .env");
            }
        }
    }
}