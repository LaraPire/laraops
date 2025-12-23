<?php

namespace LaraOps\Contracts;

interface ModuleInterface
{
    /**
     * Get module name
     */
    public function getName(): string;

    /**
     * Get module version
     */
    public function getVersion(): string;

    /**
     * Get module description
     */
    public function getDescription(): string;

    /**
     * Check if module is enabled
     */
    public function isEnabled(): bool;

    /**
     * Enable the module
     */
    public function enable(): void;

    /**
     * Disable the module
     */
    public function disable(): void;

    /**
     * Register module services
     */
    public function register(): void;

    /**
     * Boot module
     */
    public function boot(): void;

    /**
     * Get module menu items
     */
    public function getMenu(): array;

    /**
     * Get module permissions
     */
    public function getPermissions(): array;

    /**
     * Get module dependencies
     */
    public function getDependencies(): array;

    /**
     * Check if dependencies are satisfied
     */
    public function checkDependencies(): array;

    /**
     * Get module settings
     */
    public function getSettings(): array;

    /**
     * Handle module installation
     */
    public function install(): bool;

    /**
     * Handle module uninstallation
     */
    public function uninstall(): bool;

    /**
     * Handle module update
     */
    public function update(string $fromVersion, string $toVersion): bool;
}