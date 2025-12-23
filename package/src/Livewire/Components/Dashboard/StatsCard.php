<?php

namespace LaraOps\Livewire\Components\Dashboard;

use LaraOps\Facades\LaraOps;
use Livewire\Component;
use LaraOps\Livewire\Traits\WithRealTime;

class StatsCard extends Component
{
    use WithRealTime;

    public array $stats = [];
    public bool $loading = false;

    public function mount(): void
    {
        $this->loadStats();
    }

    public function loadStats(): void
    {
        $this->loading = true;
        
        $this->stats = [
            'laravel' => [
                'label' => 'Laravel',
                'value' => app()->version(),
                'icon' => 'user',
                'color' => 'text-red-500',
                'bg_color' => 'bg-red-100 dark:bg-red-900',
                'trend' => 'stable',
            ],
            'php' => [
                'label' => 'PHP',
                'value' => PHP_VERSION,
                'icon' => 'user',
                'color' => 'text-blue-500',
                'bg_color' => 'bg-blue-100 dark:bg-blue-900',
                'trend' => 'stable',
            ],
            'environment' => [
                'label' => 'Environment',
                'value' => app()->environment(),
                'icon' => 'user',
                'color' => app()->environment('production') 
                    ? 'text-green-500' 
                    : 'text-yellow-500',
                'bg_color' => app()->environment('production')
                    ? 'bg-green-100 dark:bg-green-900'
                    : 'bg-yellow-100 dark:bg-yellow-900',
                'trend' => 'local',
            ],
            'laraops' => [
                'label' => 'LaraOps',
                'value' => LaraOps::version(),
                'icon' => 'user',
                'color' => 'text-purple-500',
                'bg_color' => 'bg-purple-100 dark:bg-purple-900',
                'trend' => 'up',
            ],
        ];

        $this->loading = false;
    }

    protected function refreshComponent(): void
    {
        $this->loadStats();
    }

    public function render()
    {
        return view('laraops::livewire.dashboard.stats-card');
    }
}