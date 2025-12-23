<?php

namespace LaraOps\Livewire\Components\Dashboard;

use Livewire\Component;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use LaraOps\Livewire\Traits\WithNotifications;
use Symfony\Component\Process\Process;

class QuickActions extends Component
{
    use WithNotifications;

    public array $actions = [];
    public bool $executing = false;
    public string $currentAction = '';
    public array $recentExecutions = [];

    public function mount(): void
    {
        $this->loadActions();
        $this->loadRecentExecutions();
    }

    protected function loadActions(): void
    {
        $this->actions = Config::get('laraops.quick_actions', []);
    }

    public function getActionColor(string $color): string
    {
        $colors = Config::get('laraops.color_classes', [
            'red' => 'bg-red-500',
            'blue' => 'bg-blue-500',
            'green' => 'bg-green-500',
            'yellow' => 'bg-yellow-500',
            'purple' => 'bg-purple-500',
            'pink' => 'bg-pink-500',
            'indigo' => 'bg-indigo-500',
            'gray' => 'bg-gray-500',
        ]);
        
        return $colors[$color] ?? $colors['default'] ?? 'bg-primary';
    }

    protected function loadRecentExecutions(): void
    {
        $cacheKey = Config::get('laraops.execution_history.cache_key', 'laraops:quick-actions:recent');
        $this->recentExecutions = Cache::get($cacheKey, []);
    }

    protected function saveRecentExecution(string $action, bool $success): void
    {
        $execution = [
            'action' => $action,
            'success' => $success,
            'time' => now()->format('H:i:s'),
            'date' => now()->toDateString(),
        ];

        $cacheKey = Config::get('laraops.execution_history.cache_key', 'laraops:quick-actions:recent');
        $maxExecutions = Config::get('laraops.execution_history.max_recent_executions', 10);
        $retentionHours = Config::get('laraops.execution_history.retention_hours', 24);
        
        $recent = Cache::get($cacheKey, []);
        array_unshift($recent, $execution);
        
        if (count($recent) > $maxExecutions) {
            $recent = array_slice($recent, 0, $maxExecutions);
        }
        
        Cache::put($cacheKey, $recent, now()->addHours($retentionHours));
        $this->recentExecutions = $recent;
    }

    public function getCachedData(string $key, $default = null)
    {
        return Cache::get('laraops:quick-actions:' . $key, $default);
    }

    public function executeAction(string $actionId): void
    {
        $action = collect($this->actions)->firstWhere('id', $actionId);
        
        if (!$action) {
            $this->notify('Action not found', 'error');
            return;
        }

        $this->currentAction = $action['label'];
        $this->executing = true;

        try {
            $processConfig = Config::get('laraops.process', []);
            
            $process = Process::fromShellCommandline($action['command']);
            $process->setWorkingDirectory($processConfig['working_directory'] ?? base_path());
            $process->setTimeout($processConfig['timeout'] ?? 300);
            
            if (isset($processConfig['environment']) && is_array($processConfig['environment'])) {
                $process->setEnv($processConfig['environment']);
            }
            
            $process->run();

            $success = $process->isSuccessful();
            
            $this->saveRecentExecution($action['label'], $success);

            if ($success) {
                $this->notify(
                    "{$action['label']} executed successfully",
                    'success',
                    $process->getOutput()
                );
            } else {
                $this->notify(
                    "{$action['label']} failed",
                    'error',
                    $process->getErrorOutput()
                );
            }
        } catch (\Exception $e) {
            $this->saveRecentExecution($action['label'], false);
            $this->notify(
                "Error executing {$action['label']}",
                'error',
                $e->getMessage()
            );
        } finally {
            $this->executing = false;
            $this->currentAction = '';
        }
    }

    public function copyCommand(string $command): void
    {
        $this->dispatch('copy-to-clipboard', text: $command);
        $this->notify('Command copied to clipboard!', 'success');
    }

    public function executeBatch(array $actionIds): void
    {
        $this->executing = true;
        $this->currentAction = 'Batch Operations';
        
        $results = [];
        
        foreach ($actionIds as $actionId) {
            $action = collect($this->actions)->firstWhere('id', $actionId);
            
            if ($action) {
                try {
                    $processConfig = Config::get('laraops.process', []);
                    
                    $process = Process::fromShellCommandline($action['command']);
                    $process->setWorkingDirectory($processConfig['working_directory'] ?? base_path());
                    $process->setTimeout($processConfig['timeout'] ?? 300);
                    
                    if (isset($processConfig['environment']) && is_array($processConfig['environment'])) {
                        $process->setEnv($processConfig['environment']);
                    }
                    
                    $process->run();
                    
                    $success = $process->isSuccessful();
                    $this->saveRecentExecution($action['label'], $success);
                    
                    $results[] = [
                        'action' => $action['label'],
                        'success' => $success,
                        'output' => $process->getOutput(),
                        'error' => $process->getErrorOutput(),
                    ];
                } catch (\Exception $e) {
                    $this->saveRecentExecution($action['label'], false);
                    $results[] = [
                        'action' => $action['label'],
                        'success' => false,
                        'error' => $e->getMessage(),
                    ];
                }
            }
        }
        
        $successCount = count(array_filter($results, fn($r) => $r['success']));
        $totalCount = count($results);
        
        if ($successCount === $totalCount) {
            $this->notify("All {$totalCount} operations completed successfully!", 'success');
        } else {
            $this->notify("{$successCount} of {$totalCount} operations succeeded", 'warning');
        }
        
        $this->executing = false;
        $this->currentAction = '';
    }

    public function confirmAndExecute(string $actionId): void
    {
        $action = collect($this->actions)->firstWhere('id', $actionId);
        
        if ($action) {
            $this->dispatch(
                'confirm-action',
                action: $actionId,
                title: 'Confirm Action',
                message: "Are you sure you want to execute: {$action['label']}?",
                confirmText: 'Execute',
                cancelText: 'Cancel'
            );
        }
    }

    #[On('action-confirmed')]
    public function onActionConfirmed(string $actionId): void
    {
        $this->executeAction($actionId);
    }

    public function clearRecentExecutions(): void
    {
        $cacheKey = Config::get('laraops.execution_history.cache_key', 'laraops:quick-actions:recent');
        Cache::forget($cacheKey);
        $this->recentExecutions = [];
        $this->notify('Recent executions cleared', 'success');
    }

    public function render()
    {
        return view('laraops::livewire.dashboard.quick-actions');
    }
}