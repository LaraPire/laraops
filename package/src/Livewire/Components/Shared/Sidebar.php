<?php

namespace LaraOps\Livewire\Components\Shared;

use Livewire\Component;
use Illuminate\Support\Facades\Config;
use LaraOps\Livewire\Traits\WithNotifications;
use LaraOps\Facades\LaraOps;

class Sidebar extends Component
{
    use WithNotifications;

    public bool $collapsed = false;
    public array $menuItems = [];
    public string $activeModule = 'dashboard';

    public function mount(): void
    {
        $this->loadMenuItems();
    }

    protected function loadMenuItems(): void
    {
        $this->menuItems = Config::get('laraops.menu_items', [
            [
                'id' => 'dashboard',
                'label' => 'Dashboard',
                'icon' => 'home',
                'route' => 'laraops.dashboard',
                'active' => true,
                'badge' => null,
            ],
        ]);
    }

    public function toggleSidebar(): void
    {
        $this->collapsed = !$this->collapsed;
        $this->dispatch('sidebar-toggled', collapsed: $this->collapsed);
    }

    public function setActiveModule(string $moduleId): void
    {
        $this->activeModule = $moduleId;
        
        foreach ($this->menuItems as &$item) {
            $item['active'] = $item['id'] === $moduleId;
        }
    }

    public function render()
    {
        return view('laraops::livewire.shared.sidebar');
    }
}