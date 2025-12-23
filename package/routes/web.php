<?php

use Illuminate\Support\Facades\Route;
use LaraOps\Http\Controllers\DashboardController;

Route::prefix(config('laraops.path', '__laraops__'))
    ->name('laraops.')
    ->middleware(config('laraops.middleware', []))
    ->group(function () {
        // Dashboard
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        
        // Livewire routes for components
        Route::get('/livewire/laraops/{component}', function ($component) {
            return view("laraops::livewire.{$component}");
        })->where('component', '.*')->name('livewire.component');
        
        // Settings
        Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');
        Route::post('/settings', [DashboardController::class, 'updateSettings'])->name('settings.update');
        
        // Language switch
        Route::post('/locale/{locale}', [DashboardController::class, 'setLocale'])->name('locale.set');
        
        // Theme switch
        Route::post('/theme/{theme}', [DashboardController::class, 'setTheme'])->name('theme.set');
    });