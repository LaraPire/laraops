<?php

use Illuminate\Support\Facades\Route;
use LaraOps\Modules\ModuleInstaller\ModuleInstallerComponents;

Route::prefix('module_installer')
    ->name('module_installer.')
    ->group(function () {
        Route::get('/', function () {
            return view('laraops::dashboard', [
                'content' => Livewire\Livewire::mount('laraops::module_installer.module_installer-component'),
            ]);
        })->name('index');
        
        Route::get('/component', ModuleInstallerComponents::class)->name('component');
    });