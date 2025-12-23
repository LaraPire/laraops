<?php

namespace LaraOps\Modules;

use Illuminate\Support\Facades\View;
use LaraOps\Core\BaseModule;

class ModuleInstaller extends BaseModule
{
    protected string $name = 'demo';
    protected string $version = '1.0.0';
    protected string $description = 'Demo module for testing';
    
    protected array $menu = [
        [
            'id' => 'demo',
            'label' => 'Demo',
            'icon' => 'sparkles',
            'route' => 'laraops.demo',
            'order' => 100,
        ],
    ];
    
    protected array $permissions = [
        'demo.view' => 'View demo module',
        'demo.manage' => 'Manage demo module',
    ];
    
    protected array $dependencies = [
        'livewire/livewire',
    ];
    
    protected array $settings = [
        'demo.enabled' => [
            'type' => 'boolean',
            'default' => true,
            'label' => 'Enable Demo',
            'description' => 'Enable or disable the demo module',
        ],
        'demo.message' => [
            'type' => 'string',
            'default' => 'Hello from Demo Module!',
            'label' => 'Demo Message',
            'description' => 'The message to display in the demo',
        ],
    ];

    public function register(): void
    {
        parent::register();
        
        // Register Livewire component
        if (class_exists(\Livewire\Livewire::class)) {
            \Livewire\Livewire::component('laraops::demo.demo-component', \LaraOps\Modules\Demo\DemoComponent::class);
        }
        
        // Register views
        $this->registerViews();
    }

    public function boot(): void
    {
        parent::boot();
        
        // Add routes
        $this->registerRoutes();
    }

    protected function registerViews(): void
    {
        // Get the path to our views
        $viewsPath = __DIR__ . '/../../../resources/views/modules/demo';
        
        if (file_exists($viewsPath)) {
            View::addNamespace('laraops-demo', $viewsPath);
        }
    }

    protected function registerRoutes(): void
    {
        // We'll register routes in a service provider or separate routes file
        // For now, this is a placeholder
    }

    public function install(): bool
    {
        // Create necessary directories
        $viewsDir = resource_path('views/vendor/laraops/modules/demo');
        if (!file_exists($viewsDir)) {
            mkdir($viewsDir, 0755, true);
        }
        
        // Publish views
        $sourceViews = __DIR__ . '/../../../resources/views/modules/demo';
        if (file_exists($sourceViews)) {
            // Copy demo views to vendor directory
            // In a real package, we'd use $this->publishes()
        }
        
        return parent::install();
    }
}