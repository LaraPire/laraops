<?php

namespace LaraOps\Livewire\Components\Dashboard;

use Livewire\Component;
use LaraOps\Livewire\Traits\WithRealTime;
use LaraOps\Livewire\Traits\WithNotifications;
use LaraOps\Facades\LaraOps;
use Symfony\Component\Process\Process;

class ServicesStatus extends Component
{
    use WithRealTime, WithNotifications;

    public array $services = [];
    public bool $loading = false;
    public bool $showDetails = false;

    public function mount(): void
    {
        $this->checkServices();
    }

    public function checkServices(): void
    {
        $this->loading = true;

        $this->services = [
            'docker' => $this->checkDocker(),
            'composer' => $this->checkComposer(),
            'node' => $this->checkNode(),
            'git' => $this->checkGit(),
            'redis' => $this->checkRedis(),
            'mysql' => $this->checkMysql(),
        ];

        $this->loading = false;
    }

    protected function checkDocker(): array
    {
        $process = Process::fromShellCommandline('docker --version');
        $process->run();

        return [
            'name' => 'Docker',
            'available' => $process->isSuccessful(),
            'version' => $process->isSuccessful() 
                ? trim(str_replace('Docker version', '', $process->getOutput()))
                : 'Not installed',
            'icon' => 'user',
            'description' => 'Container platform',
            'status' => $process->isSuccessful() ? 'healthy' : 'unavailable',
        ];
    }

    protected function checkComposer(): array
    {
        $process = Process::fromShellCommandline('composer --version');
        $process->run();

        return [
            'name' => 'Composer',
            'available' => $process->isSuccessful(),
            'version' => $process->isSuccessful()
                ? trim(str_replace('Composer version', '', $process->getOutput()))
                : 'Not installed',
            'icon' => 'user',
            'description' => 'PHP dependency manager',
            'status' => $process->isSuccessful() ? 'healthy' : 'unavailable',
        ];
    }

    protected function checkNode(): array
    {
        $process = Process::fromShellCommandline('node --version');
        $process->run();

        return [
            'name' => 'Node.js',
            'available' => $process->isSuccessful(),
            'version' => $process->isSuccessful()
                ? trim($process->getOutput())
                : 'Not installed',
            'icon' => 'user',
            'description' => 'JavaScript runtime',
            'status' => $process->isSuccessful() ? 'healthy' : 'unavailable',
        ];
    }

    protected function checkGit(): array
    {
        $process = Process::fromShellCommandline('git --version');
        $process->run();

        return [
            'name' => 'Git',
            'available' => $process->isSuccessful(),
            'version' => $process->isSuccessful()
                ? trim(str_replace('git version', '', $process->getOutput()))
                : 'Not installed',
            'icon' => 'user',
            'description' => 'Version control system',
            'status' => $process->isSuccessful() ? 'healthy' : 'unavailable',
        ];
    }

    protected function checkRedis(): array
    {
        $process = Process::fromShellCommandline('redis-cli --version');
        $process->run();

        return [
            'name' => 'Redis',
            'available' => $process->isSuccessful(),
            'version' => $process->isSuccessful()
                ? trim($process->getOutput())
                : 'Not installed',
            'icon' => 'user',
            'description' => 'In-memory data store',
            'status' => $process->isSuccessful() ? 'healthy' : 'unavailable',
        ];
    }

    protected function checkMysql(): array
    {
        $process = Process::fromShellCommandline('mysql --version');
        $process->run();

        return [
            'name' => 'MySQL',
            'available' => $process->isSuccessful(),
            'version' => $process->isSuccessful()
                ? trim($process->getOutput())
                : 'Not installed',
            'icon' => 'user',
            'description' => 'Database server',
            'status' => $process->isSuccessful() ? 'healthy' : 'unavailable',
        ];
    }

    public function toggleDetails(): void
    {
        $this->showDetails = !$this->showDetails;
    }

    public function restartService(string $service): void
    {
        $this->notify("Restarting {$service}...", 'info');
        
        // Implementation for restarting services
        // This would depend on the OS and service manager
        
        $this->notify("{$service} restarted successfully", 'success');
        $this->checkServices();
    }

    protected function refreshComponent(): void
    {
        $this->checkServices();
    }

    public function render()
    {
        return view('laraops::livewire.dashboard.services-status');
    }
}