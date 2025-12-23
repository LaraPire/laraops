<?php

namespace LaraOps\Core;

use Illuminate\Support\Facades\File;

class ModuleManager
{
    protected Kernel $kernel;
    protected array $registered = [];
    protected array $booted = [];

    public function __construct(Kernel $kernel)
    {
        $this->kernel = $kernel;
    }

    public function discoverModules(string $path): array
    {
        $modules = [];
        
        if (!File::exists($path)) {
            return $modules;
        }

        $moduleFiles = File::glob($path . '/*/module.json');
        
        foreach ($moduleFiles as $moduleFile) {
            $moduleConfig = json_decode(File::get($moduleFile), true);
            $modulePath = dirname($moduleFile);
            
            if (isset($moduleConfig['provider'])) {
                $modules[] = [
                    'path' => $modulePath,
                    'config' => $moduleConfig,
                    'provider' => $moduleConfig['provider'],
                ];
            }
        }

        return $modules;
    }

    public function loadModule(array $moduleInfo): bool
    {
        $providerClass = $moduleInfo['provider'];
        
        if (!class_exists($providerClass)) {
            require_once $moduleInfo['path'] . '/src/Providers/' . class_basename($providerClass) . '.php';
        }

        if (class_exists($providerClass)) {
            $this->kernel->registerModule($providerClass);
            $this->registered[] = $moduleInfo['config']['name'];
            return true;
        }

        return false;
    }

    public function getRegisteredModules(): array
    {
        return $this->registered;
    }

    public function getModuleConfig(string $moduleName): ?array
    {
        $module = $this->kernel->getModule($moduleName);
        
        if ($module) {
            return [
                'name' => $module->getName(),
                'version' => $module->getVersion(),
                'description' => $module->getDescription(),
                'enabled' => $module->isEnabled(),
                'menu' => $module->getMenu(),
                'permissions' => $module->getPermissions(),
            ];
        }

        return null;
    }

    public function enableModule(string $moduleName): bool
    {
        // Implementation for enabling modules
        return true;
    }

    public function disableModule(string $moduleName): bool
    {
        // Implementation for disabling modules
        return true;
    }
}