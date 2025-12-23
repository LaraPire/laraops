<?php

namespace LaraOps\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use LaraOps\Facades\LaraOps;

class DashboardController extends Controller
{
    public function index()
    {
        return view('laraops::dashboard', [
            'systemInfo' => LaraOps::systemInfo(),
            'healthCheck' => LaraOps::healthCheck(),
            'modules' => LaraOps::modules()->getRegisteredModules(),
            'services' => LaraOps::services()->getAvailableServices(),
        ]);
    }

    public function system()
    {
        return response()->json(LaraOps::systemInfo());
    }

    public function health()
    {
        return response()->json(LaraOps::healthCheck());
    }

    public function settings()
    {
        return view('laraops::settings', [
            'config' => config('laraops'),
            'locales' => config('laraops.locales', []),
        ]);
    }

    public function updateSettings(Request $request)
    {
        // TODO: Implement settings update
        return back()->with('success', 'Settings updated successfully.');
    }

    public function setLocale(string $locale)
    {
        if (array_key_exists($locale, config('laraops.locales', []))) {
            session()->put('laraops_locale', $locale);
        }
        
        return back();
    }

    public function setTheme(string $theme)
    {
        if (in_array($theme, ['light', 'dark', 'auto'])) {
            session()->put('laraops_theme', $theme);
        }
        
        return back();
    }
}