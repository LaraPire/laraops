<?php

namespace LaraOps\Modules\ModuleInstaller;

use LaraOps\Livewire\Traits\WithNotifications;
use LaraOps\Livewire\Traits\WithRealTime;
use Livewire\Component;

class ModuleInstallerComponents extends Component
{
    use WithNotifications, WithRealTime;

    public string $message = 'Hello from Demo Module!';
    public int $counter = 0;
    public array $items = [];
    public bool $showAdvanced = false;
    public string $newItem = '';

    public function mount(): void
    {
        $this->loadItems();
        $this->notify('Demo module loaded successfully!', 'success');
    }

    public function loadItems(): void
    {
        $this->items = [
            ['id' => 1, 'name' => 'First Item', 'status' => 'active'],
            ['id' => 2, 'name' => 'Second Item', 'status' => 'inactive'],
            ['id' => 3, 'name' => 'Third Item', 'status' => 'pending'],
        ];
    }

    public function increment(): void
    {
        $this->counter++;
        $this->notify('Counter incremented!', 'info');
    }

    public function decrement(): void
    {
        if ($this->counter > 0) {
            $this->counter--;
            $this->notify('Counter decremented!', 'info');
        }
    }

    public function resetCounter(): void
    {
        $this->counter = 0;
        $this->notify('Counter reset!', 'warning');
    }

    public function toggleAdvanced(): void
    {
        $this->showAdvanced = !$this->showAdvanced;
    }

    public function addItem(): void
    {
        if (empty(trim($this->newItem))) {
            $this->notify('Item name cannot be empty!', 'error');
            return;
        }

        $newId = count($this->items) + 1;
        $this->items[] = [
            'id' => $newId,
            'name' => $this->newItem,
            'status' => 'active',
        ];

        $this->newItem = '';
        $this->notify('Item added successfully!', 'success');
    }

    public function removeItem(int $id): void
    {
        $this->items = array_filter($this->items, fn($item) => $item['id'] !== $id);
        $this->notify('Item removed!', 'warning');
    }

    public function toggleItemStatus(int $id): void
    {
        foreach ($this->items as &$item) {
            if ($item['id'] === $id) {
                $item['status'] = $item['status'] === 'active' ? 'inactive' : 'active';
                $this->notify('Item status updated!', 'info');
                break;
            }
        }
    }

    public function simulateError(): void
    {
        try {
            throw new \Exception('This is a simulated error for demonstration purposes.');
        } catch (\Exception $e) {
            $this->notify($e->getMessage(), 'error', 'Simulated Error');
        }
    }

    public function getStats(): array
    {
        $activeItems = array_filter($this->items, fn($item) => $item['status'] === 'active');
        $inactiveItems = array_filter($this->items, fn($item) => $item['status'] === 'inactive');

        return [
            'total_items' => count($this->items),
            'active_items' => count($activeItems),
            'inactive_items' => count($inactiveItems),
            'counter_value' => $this->counter,
        ];
    }

    public function refreshData(): void
    {
        $this->loadItems();
        $this->notify('Data refreshed!', 'success');
    }

    protected function refreshComponent(): void
    {
        $this->loadItems();
    }

    public function render()
    {
        return view('laraops::modules.module_installer.module-installer-component', [
            'stats' => $this->getStats(),
        ]);
    }
}