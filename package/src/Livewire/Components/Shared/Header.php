<?php

namespace LaraOps\Livewire\Components\Shared;

use Livewire\Component;
use LaraOps\Livewire\Traits\WithNotifications;
use LaraOps\Facades\LaraOps;

class Header extends Component
{
    use WithNotifications;

    public string $title = '';
    public string $subtitle = '';
    public string $breadcrumbs = '';
    public bool $darkMode = false;
    public string $locale = 'en';
    public array $availableLocales = [];
    public bool $showSearch = false;
    public string $searchQuery = '';
    public array $searchResults = [];
    public bool $isSearching = false;
    public bool $showUserMenu = false;
    public array $quickActions = [];

    public function mount(string $title = '', string $subtitle = '', string $breadcrumbs = ''): void
    {
        $this->title = $title ?: __('laraops::dashboard.title');
        $this->subtitle = $subtitle ?: __('laraops::dashboard.subtitle');
        $this->breadcrumbs = $breadcrumbs ?: $this->generateBreadcrumbs();
        $this->darkMode = session('laraops_theme', 'light') === 'dark';
        $this->locale = session('laraops_locale', config('laraops.default_locale', 'en'));
        $this->availableLocales = config('laraops.locales', ['en' => 'English']);
        
        $this->loadQuickActions();
    }

    protected function generateBreadcrumbs(): string
    {
        $currentRoute = request()->route();
        
        if (!$currentRoute) {
            return 'Dashboard';
        }

        $routeName = $currentRoute->getName();
        
        // Map route names to breadcrumb labels
        $breadcrumbMap = [
            'laraops.dashboard' => 'Dashboard',
            'laraops.system' => 'System Info',
            'laraops.health' => 'Health Check',
            'laraops.settings' => 'Settings',
            'laraops.composer' => 'Composer',
            'laraops.artisan' => 'Artisan',
            'laraops.files' => 'File Manager',
            'laraops.modules' => 'Modules',
            'laraops.docs' => 'Documentation',
        ];

        return $breadcrumbMap[$routeName] ?? $this->title;
    }

    protected function loadQuickActions(): void
    {
        $this->quickActions = [
            [
                'id' => 'refresh',
                'label' => 'Refresh',
                'icon' => 'arrow-path',
                'action' => 'refreshPage',
                'color' => 'gray',
            ],
            [
                'id' => 'fullscreen',
                'label' => 'Fullscreen',
                'icon' => 'arrows-pointing-out',
                'action' => 'toggleFullscreen',
                'color' => 'gray',
            ],
            [
                'id' => 'docs',
                'label' => 'Documentation',
                'icon' => 'book-open',
                'action' => 'openDocs',
                'color' => 'blue',
            ],
            [
                'id' => 'github',
                'label' => 'GitHub',
                'icon' => 'user',
                'action' => 'openGitHub',
                'color' => 'gray',
            ],
        ];
    }

    public function toggleDarkMode(): void
    {
        $this->darkMode = !$this->darkMode;
        
        if ($this->darkMode) {
            session(['laraops_theme' => 'dark']);
            $this->dispatch('theme-changed', theme: 'dark');
            $this->notify('Dark mode enabled', 'success');
        } else {
            session(['laraops_theme' => 'light']);
            $this->dispatch('theme-changed', theme: 'light');
            $this->notify('Light mode enabled', 'success');
        }
    }

    public function changeLocale(string $locale): void
    {
        if (array_key_exists($locale, $this->availableLocales)) {
            $this->locale = $locale;
            session(['laraops_locale' => $locale]);
            $this->dispatch('locale-changed', locale: $locale);
            $this->notify('Language changed to ' . $this->availableLocales[$locale], 'success');
        }
    }

    public function toggleSearch(): void
    {
        $this->showSearch = !$this->showSearch;
        
        if (!$this->showSearch) {
            $this->searchQuery = '';
            $this->searchResults = [];
        }
    }

    public function updatedSearchQuery(): void
    {
        if (strlen($this->searchQuery) < 2) {
            $this->searchResults = [];
            return;
        }

        $this->isSearching = true;
        
        // Simulate search (in real app, you'd search through your content)
        $this->searchResults = $this->simulateSearch($this->searchQuery);
        
        $this->isSearching = false;
    }

    protected function simulateSearch(string $query): array
    {
        $results = [];
        
        // Search in modules
        $modules = LaraOps::getModules();
        foreach ($modules as $module) {
            if (stripos($module->getName(), $query) !== false || 
                stripos($module->getDescription(), $query) !== false) {
                $results[] = [
                    'type' => 'module',
                    'title' => $module->getName(),
                    'description' => $module->getDescription(),
                    'icon' => 'puzzle-piece',
                    'icon_color' => 'text-purple-600',
                    'url' => '#', // In real app, you'd have a route
                ];
            }
        }
        
        // Search in quick actions
        foreach ($this->quickActions as $action) {
            if (stripos($action['label'], $query) !== false) {
                $results[] = [
                    'type' => 'action',
                    'title' => $action['label'],
                    'description' => 'Quick action',
                    'icon' => $action['icon'],
                    'icon_color' => 'text-blue-600',
                    'url' => '#',
                ];
            }
        }
        
        // Common search terms
        $commonSearches = [
            'clear cache' => ['Clear Cache', 'Clear application cache', 'trash', 'text-red-600'],
            'system info' => ['System Info', 'View system information', 'information-circle', 'text-blue-600'],
            'composer' => ['Composer', 'Manage PHP dependencies', 'package', 'text-yellow-600'],
            'artisan' => ['Artisan', 'Run Laravel commands', 'terminal', 'text-green-600'],
            'logs' => ['Logs', 'View application logs', 'document-text', 'text-gray-600'],
            'settings' => ['Settings', 'Configure LaraOps', 'cog', 'text-gray-600'],
        ];
        
        foreach ($commonSearches as $key => $value) {
            if (stripos($key, $query) !== false) {
                $results[] = [
                    'type' => 'common',
                    'title' => $value[0],
                    'description' => $value[1],
                    'icon' => $value[2],
                    'icon_color' => $value[3],
                    'url' => '#',
                ];
            }
        }
        
        return array_slice($results, 0, 10); // Limit to 10 results
    }

    public function refreshPage(): void
    {
        $this->dispatch('refresh-page');
    }

    public function toggleFullscreen(): void
    {
        $this->dispatch('toggle-fullscreen');
    }

    public function openDocs(): void
    {
        $this->dispatch('open-docs');
    }

    public function openGitHub(): void
    {
        $this->dispatch('open-github');
    }

    public function render()
    {
        return view('laraops::livewire.shared.header');
    }
}