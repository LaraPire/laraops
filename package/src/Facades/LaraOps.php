<?php

namespace LaraOps\Facades;

use Illuminate\Support\Facades\Facade;
use LaraOps\Core\ModuleManager;
use LaraOps\Core\ServiceManager;

/**
 * @method static array systemInfo()
 * @method static array healthCheck()
 * @method static array getModules()
 * @method static mixed getModule(string $name)
 * @method static mixed getService(string $name)
 * @method static void registerModule(string $moduleClass)
 * 
 * @see \LaraOps\Core\Kernel
 */
class LaraOps extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'laraops.kernel';
    }

    public static function modules(): ModuleManager
    {
        return app('laraops.modules');
    }

    public static function services(): ServiceManager
    {
        return app('laraops.services');
    }

    public static function version(): string
    {
        return config('laraops.version', '1.0.0');
    }

    public static function isLocal(): bool
    {
        return app()->environment('local');
    }
}