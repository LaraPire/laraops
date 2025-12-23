<?php

namespace LaraOps\Http\Livewire;

use Illuminate\Support\Facades\Cache;
use Livewire\Livewire;

class ComponentManager
{
    protected array $components = [];
    protected array $registered = [];

    public function __construct()
    {
        $this->discoverComponents();
    }

    protected function discoverComponents(): void
    {
        $this->components = [
            // Dashboard Components
            'dashboard.stats-card' => \LaraOps\Livewire\Components\Dashboard\StatsCard::class,
            'dashboard.services-status' => \LaraOps\Livewire\Components\Dashboard\ServicesStatus::class,
            'dashboard.quick-actions' => \LaraOps\Livewire\Components\Dashboard\QuickActions::class,
            'dashboard.system-info' => \LaraOps\Livewire\Components\Dashboard\SystemInfo::class,

            // Shared Components
            'shared.sidebar' => \LaraOps\Livewire\Components\Shared\Sidebar::class,
            'shared.header' => \LaraOps\Livewire\Components\Shared\Header::class,
            'shared.notification' => \LaraOps\Livewire\Components\Shared\Notification::class,
        ];
    }

    public function registerComponent(string $alias, string $componentClass): void
    {
        if (class_exists($componentClass)) {
            $this->components[$alias] = $componentClass;
            Livewire::component($alias, $componentClass);
            $this->registered[] = $alias;
        }
    }

    public function registerAll(): void
    {
        foreach ($this->components as $alias => $componentClass) {
            if (class_exists($componentClass)) {
                Livewire::component("laraops::$alias", $componentClass);
            }
        }
    }

    public function getComponent(string $alias): ?string
    {
        return $this->components[$alias] ?? null;
    }

    public function getAllComponents(): array
    {
        return $this->components;
    }

    public function renderComponent(string $alias, array $data = []): string
    {
        $componentClass = $this->getComponent($alias);
        
        if ($componentClass) {
            return view('laraops::livewire.' . str_replace('.', '/', $alias), $data);
        }

        return '';
    }
}