<?php

namespace LaraOps\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use LaraOps\Core\Kernel;
use LaraOps\Core\ModuleManager;
use LaraOps\Core\ServiceManager;
use LaraOps\Http\Livewire\ComponentManager;
use Livewire\Livewire;

class LaraOpsServiceProvider extends ServiceProvider
{
    protected Kernel $kernel;
    protected ModuleManager $moduleManager;
    protected ServiceManager $serviceManager;
    protected ComponentManager $componentManager;

    public function register(): void
    {
        // Register configuration
        $this->mergeConfigFrom(__DIR__ . '/../../config/laraops.php', 'laraops');

        // Register core singletons
        $this->app->singleton('laraops.kernel', function ($app) {
            return new Kernel(config('laraops', []));
        });

        $this->app->singleton('laraops.modules', function ($app) {
            return new ModuleManager($app['laraops.kernel']);
        });

        $this->app->singleton('laraops.services', function ($app) {
            return new ServiceManager();
        });

        $this->app->singleton('laraops.components', function ($app) {
            $manager = new ComponentManager();
            $manager->registerAll(); 
            return $manager;
        });

        // Alias for easy access
        $this->app->alias('laraops.kernel', Kernel::class);
        $this->app->alias('laraops.modules', ModuleManager::class);
        $this->app->alias('laraops.services', ServiceManager::class);
        $this->app->alias('laraops.components', ComponentManager::class);
    }


    public function boot(): void
    {
        $this->kernel = app('laraops.kernel');
        $this->moduleManager = app('laraops.modules');
        $this->serviceManager = app('laraops.services');
        $this->componentManager = app('laraops.components');

        // Load translations
        $this->loadTranslationsFrom(__DIR__ . '/../../resources/lang', 'laraops');

        // Load views
        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'laraops');

        // Load routes
        $this->loadRoutesFrom(__DIR__ . '/../../routes/web.php');

        // Load demo module routes if module exists
        $demoRoutesPath = __DIR__ . '/../../routes/demo.php';
        if (file_exists($demoRoutesPath)) {
            Route::middleware(config('laraops.middleware', []))
                ->prefix(config('laraops.path', '__laraops__') . '/demo')
                ->name('laraops.demo.')
                ->group(function () use ($demoRoutesPath) {
                    require $demoRoutesPath;
                });
        }

        // Publish configurations
        $this->publishConfigurations();

        // Boot modules if not in console
        if (!$this->app->runningInConsole()) {
            $this->kernel->bootModules();
        }

        // Register console commands
        $this->commands([
            \LaraOps\Console\InstallCommand::class,
            \LaraOps\Console\ModuleListCommand::class,
            \LaraOps\Console\DiscoverCommand::class,
        ]);
    }

    protected function publishConfigurations(): void
    {
        $this->publishes([
            __DIR__ . '/../../config/laraops.php' => config_path('laraops.php'),
        ], 'laraops-config');

        $this->publishes([
            __DIR__ . '/../../resources/lang' => resource_path('lang/vendor/laraops'),
        ], 'laraops-lang');

        $this->publishes([
            __DIR__ . '/../../resources/views' => resource_path('views/vendor/laraops'),
        ], 'laraops-views');

        // Publish Livewire components
        $this->publishes([
            __DIR__ . '/../Livewire' => app_path('Livewire/LaraOps'),
        ], 'laraops-livewire');
    }
}