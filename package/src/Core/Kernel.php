<?php

namespace LaraOps\Core;

use File;
use LaraOps\Contracts\ModuleInterface;
use LaraOps\Contracts\ServiceInterface;


class Kernel
{
    protected array $modules = [];
    protected array $services = [];
    protected array $config = [];
    protected array $bootedModules = [];

    public function __construct(array $config = [])
    {
        $this->config = $config;
        $this->bootCore();
    }

    protected function bootCore(): void
    {
        // Load core services
        $this->loadCoreServices();
        
        // Load modules
        $this->loadModules();
    }

    protected function loadCoreServices(): void
    {
        $services = [
            \LaraOps\Services\SystemCheckService::class,
            \LaraOps\Services\PathService::class,
            \LaraOps\Services\PermissionService::class,
        ];

        foreach ($services as $service) {
            if (class_exists($service)) {
                $instance = new $service();
                if ($instance instanceof ServiceInterface) {
                    $this->services[$instance->getName()] = $instance;
                }
            }
        }
    }

    public function loadModules(): void
    {
        // Clear previous modules
        $this->modules = [];
        $this->bootedModules = [];

        // Get modules path from config
        $modulesPath = config('laraops.modules_path', base_path('modules'));
        
        // Check if modules directory exists
        if (!File::exists($modulesPath)) {
            return;
        }

        // Discover modules
        $moduleDirs = File::directories($modulesPath);
        
        foreach ($moduleDirs as $moduleDir) {
            $this->loadModuleFromPath($moduleDir);
        }

        // Also check for built-in modules
        $this->loadBuiltInModules();
    }

    protected function loadModuleFromPath(string $path): bool
    {
        $moduleConfigPath = $path . DIRECTORY_SEPARATOR . 'module.json';
        
        if (!File::exists($moduleConfigPath)) {
            return false;
        }

        try {
            $config = json_decode(File::get($moduleConfigPath), true, 512, JSON_THROW_ON_ERROR);
            
            if (!isset($config['enabled']) || $config['enabled'] !== true) {
                return false;
            }

            if (!isset($config['provider'])) {
                return false;
            }

            $providerClass = $config['provider'];
            
            // Check if provider class exists
            if (!class_exists($providerClass)) {
                // Try to autoload from module's src directory
                $providerPath = $path . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR . 
                              str_replace('\\', DIRECTORY_SEPARATOR, $providerClass) . '.php';
                
                if (File::exists($providerPath)) {
                    require_once $providerPath;
                }
            }

            if (class_exists($providerClass)) {
                $module = new $providerClass();
                
                if ($module instanceof ModuleInterface) {
                    $this->modules[$config['name']] = $module;
                    $module->register();
                    
                    // Boot if auto-boot is enabled
                    if (($config['auto_boot'] ?? true) === true) {
                        $module->boot();
                        $this->bootedModules[] = $config['name'];
                    }
                    
                    return true;
                }
            }
        } catch (\Exception $e) {
            // Log error but don't break the application
            if (function_exists('logger')) {
                logger()->error("Failed to load module from {$path}: " . $e->getMessage());
            }
        }

        return false;
    }

    protected function loadBuiltInModules(): void
    {
        $builtInModules = [
            // Add built-in module classes here when they're created
            // Example: \LaraOps\Modules\Docker\DockerModule::class,
            // Example: \LaraOps\Modules\Composer\ComposerModule::class,
        ];

        foreach ($builtInModules as $moduleClass) {
            if (class_exists($moduleClass)) {
                try {
                    $module = new $moduleClass();
                    
                    if ($module instanceof ModuleInterface) {
                        $this->modules[$module->getName()] = $module;
                        $module->register();
                        
                        if ($module->isEnabled()) {
                            $module->boot();
                            $this->bootedModules[] = $module->getName();
                        }
                    }
                } catch (\Exception $e) {
                    // Log error
                    if (function_exists('logger')) {
                        logger()->error("Failed to load built-in module {$moduleClass}: " . $e->getMessage());
                    }
                }
            }
        }
    }

    public function registerModule(string $moduleClass): void
    {
        if (class_exists($moduleClass)) {
            $module = new $moduleClass();
            if ($module instanceof ModuleInterface) {
                $this->modules[$module->getName()] = $module;
                $module->register();
                
                if ($module->isEnabled()) {
                    $module->boot();
                    $this->bootedModules[] = $module->getName();
                }
            }
        }
    }

    public function bootModules(): void
    {
        foreach ($this->modules as $name => $module) {
            if ($module->isEnabled() && !in_array($name, $this->bootedModules)) {
                $module->boot();
                $this->bootedModules[] = $name;
            }
        }
    }

    public function getModules(): array
    {
        return array_filter($this->modules, fn($module) => $module->isEnabled());
    }

    public function getModule(string $name): ?ModuleInterface
    {
        return $this->modules[$name] ?? null;
    }

    public function getService(string $name): ?ServiceInterface
    {
        return $this->services[$name] ?? null;
    }

    public function systemInfo(): array
    {
        return [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'laraops_version' => $this->config['version'] ?? '1.0.0',
            'environment' => app()->environment(),
            'timezone' => config('app.timezone'),
            'locale' => app()->getLocale(),
            'modules_count' => count($this->getModules()),
            'services_count' => count($this->services),
            'booted_modules' => $this->bootedModules,
        ];
    }

    public function healthCheck(): array
    {
        $checks = [];

        foreach ($this->services as $service) {
            $checks[$service->getName()] = [
                'available' => $service->isAvailable(),
                'requirements' => $service->checkRequirements(),
            ];
        }

        // Add module health checks
        foreach ($this->getModules() as $module) {
            $checks['module_' . $module->getName()] = [
                'available' => true,
                'enabled' => $module->isEnabled(),
                'booted' => in_array($module->getName(), $this->bootedModules),
            ];
        }

        return $checks;
    }

    public function reloadModules(): void
    {
        $this->loadModules();
    }

    public function enableModule(string $name): bool
    {
        $module = $this->getModule($name);
        
        if ($module) {
            // Implementation would depend on how modules store their enabled state
            // For now, we just mark it as booted if not already
            if (!in_array($name, $this->bootedModules)) {
                $module->boot();
                $this->bootedModules[] = $name;
            }
            return true;
        }

        return false;
    }

    public function disableModule(string $name): bool
    {
        // Implementation would depend on how modules store their enabled state
        // For now, we just remove from booted modules
        $this->bootedModules = array_filter(
            $this->bootedModules,
            fn($moduleName) => $moduleName !== $name
        );
        
        return true;
    }

    public function getBootedModules(): array
    {
        return $this->bootedModules;
    }

    public function getAvailableServices(): array
    {
        return array_filter($this->services, fn($service) => $service->isAvailable());
    }
}