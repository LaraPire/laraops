<?php

namespace LaraOps\Console;

use Illuminate\Console\Command;
use LaraOps\Facades\LaraOps;

class ServiceCheckCommand extends Command
{
    protected $signature = 'laraops:services:check
                            {service? : Check specific service}
                            {--a|all : Check all services}
                            {--f|fix : Try to fix issues}';
    
    protected $description = 'Check LaraOps services status';

    public function handle(): int
    {
        $service = $this->argument('service');
        
        if ($service) {
            return $this->checkSingleService($service);
        }

        if ($this->option('all')) {
            return $this->checkAllServices();
        }

        return $this->checkCoreServices();
    }

    protected function checkSingleService(string $serviceName): int
    {
        $service = LaraOps::services()->get($serviceName);
        
        if (!$service) {
            $this->error("Service '{$serviceName}' not found.");
            $available = array_keys(LaraOps::services()->all());
            $this->line("Available services: " . implode(', ', $available));
            return self::FAILURE;
        }

        $this->info("Checking service: {$service->getName()}");
        $requirements = $service->checkRequirements();
        
        $this->displayRequirements($requirements);
        
        return self::SUCCESS;
    }

    protected function checkAllServices(): int
    {
        $services = LaraOps::services()->all();
        
        if (empty($services)) {
            $this->info('No services registered.');
            return self::SUCCESS;
        }

        foreach ($services as $service) {
            $this->line("<fg=cyan>Service:</> {$service->getName()}");
            $this->line("<fg=gray>Available:</> " . ($service->isAvailable() ? '✅ Yes' : '❌ No'));
            
            $requirements = $service->checkRequirements();
            $this->displayRequirements($requirements);
            
            $this->newLine();
        }

        return self::SUCCESS;
    }

    protected function checkCoreServices(): int
    {
        $coreServices = [
            'system-check',
            'path',
            'permission',
        ];

        $hasIssues = false;
        
        foreach ($coreServices as $serviceName) {
            $service = LaraOps::services()->get($serviceName);
            
            if (!$service) {
                $this->error("Core service '{$serviceName}' not found!");
                $hasIssues = true;
                continue;
            }

            $available = $service->isAvailable();
            $status = $available ? '✅' : '❌';
            
            $this->line("{$status} {$serviceName}: " . ($available ? 'Available' : 'Unavailable'));
            
            if (!$available) {
                $hasIssues = true;
            }
        }

        if ($hasIssues) {
            $this->newLine();
            $this->warn('Some core services have issues.');
            $this->line('Run: php artisan laraops:services:check --all for detailed information');
            return self::FAILURE;
        }

        $this->info('✅ All core services are available.');
        return self::SUCCESS;
    }

    protected function displayRequirements(array $requirements): void
    {
        foreach ($requirements as $key => $requirement) {
            if (is_array($requirement) && isset($requirement['valid'])) {
                $status = $requirement['valid'] ? '✅' : '❌';
                $this->line("  {$status} {$key}: {$requirement['message']}");
            } elseif (is_array($requirement)) {
                $this->line("  📋 {$key}:");
                foreach ($requirement as $subKey => $subReq) {
                    if (is_array($subReq) && isset($subReq['available'])) {
                        $status = $subReq['available'] ? '✅' : '❌';
                        $this->line("    {$status} {$subKey}: {$subReq['message']}");
                    }
                }
            } else {
                $this->line("  📝 {$key}: {$requirement}");
            }
        }
    }
}