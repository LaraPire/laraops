<?php

namespace LaraOps\Livewire\Traits;

use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\On;

trait WithRealTime
{
    public bool $autoRefresh = true;
    public int $refreshInterval = 30; // seconds
    protected string $cachePrefix = 'laraops:realtime:';

    public function initializeWithRealTime(): void
    {
        $this->initializeAutoRefresh();
    }

    protected function initializeAutoRefresh(): void
    {
        if ($this->autoRefresh && !app()->runningInConsole()) {
            $this->dispatch('start-auto-refresh', interval: $this->refreshInterval * 1000);
        }
    }

    #[On('refresh-data')]
    public function refreshData(): void
    {
        $this->refreshComponent();
    }

    protected function refreshComponent(): void
    {
        // This method should be overridden in components
        $this->dispatch('$refresh');
    }

    protected function cacheKey(string $key): string
    {
        return $this->cachePrefix . $key . ':' . $this->getId();
    }

    protected function cacheData(string $key, $data, int $ttl = 60): void
    {
        Cache::put($this->cacheKey($key), $data, $ttl);
    }

    protected function getCachedData(string $key, $default = null)
    {
        return Cache::get($this->cacheKey($key), $default);
    }

    public function toggleAutoRefresh(): void
    {
        $this->autoRefresh = !$this->autoRefresh;
        
        if ($this->autoRefresh) {
            $this->dispatch('start-auto-refresh', interval: $this->refreshInterval * 1000);
        } else {
            $this->dispatch('stop-auto-refresh');
        }
    }
}