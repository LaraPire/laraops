<?php

namespace LaraOps\Core;

use LaraOps\Contracts\ModuleInterface;

abstract class BaseModule implements ModuleInterface
{
    protected string $name = 'base-module';
    protected string $version = '1.0.0';
    protected string $description = 'Base module';
    protected bool $enabled = true;
    protected array $menu = [];
    protected array $permissions = [];
    protected array $dependencies = [];
    protected array $settings = [];

    public function getName(): string
    {
        return $this->name;
    }

    public function getVersion(): string
    {
        return $this->version;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function isEnabled(): bool
    {
        return $this->enabled;
    }

    public function enable(): void
    {
        $this->enabled = true;
    }

    public function disable(): void
    {
        $this->enabled = false;
    }

    public function register(): void
    {
        // Default registration - can be overridden
    }

    public function boot(): void
    {
        // Default boot - can be overridden
    }

    public function getMenu(): array
    {
        return $this->menu;
    }

    public function getPermissions(): array
    {
        return $this->permissions;
    }

    public function getDependencies(): array
    {
        return $this->dependencies;
    }

    public function checkDependencies(): array
    {
        $results = [];
        
        foreach ($this->dependencies as $dependency) {
            if (is_string($dependency)) {
                $results[$dependency] = [
                    'required' => $dependency,
                    'installed' => class_exists($dependency) || interface_exists($dependency),
                    'message' => class_exists($dependency) || interface_exists($dependency) 
                        ? "Dependency {$dependency} is available" 
                        : "Dependency {$dependency} is missing",
                ];
            } elseif (is_array($dependency)) {
                // Handle array dependencies with version constraints
                $name = $dependency['name'] ?? '';
                $version = $dependency['version'] ?? '*';
                
                $results[$name] = [
                    'required' => $name . ($version !== '*' ? " ({$version})" : ''),
                    'installed' => $this->checkPackageDependency($name, $version),
                    'message' => $this->checkPackageDependency($name, $version)
                        ? "Package {$name} is available" 
                        : "Package {$name} is missing or version mismatch",
                ];
            }
        }
        
        return $results;
    }

    protected function checkPackageDependency(string $package, string $version): bool
    {
        // Simple check - in real implementation, you'd check composer.json
        return class_exists($package);
    }

    public function getSettings(): array
    {
        return $this->settings;
    }

    public function install(): bool
    {
        return true;
    }

    public function uninstall(): bool
    {
        return true;
    }

    public function update(string $fromVersion, string $toVersion): bool
    {
        return true;
    }

    /**
     * Add a menu item
     */
    protected function addMenuItem(array $item): void
    {
        $this->menu[] = $item;
    }

    /**
     * Add a permission
     */
    protected function addPermission(string $name, string $description): void
    {
        $this->permissions[$name] = $description;
    }

    /**
     * Add a setting
     */
    protected function addSetting(string $key, array $config): void
    {
        $this->settings[$key] = $config;
    }
}