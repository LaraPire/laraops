<?php

namespace LaraOps\Services;

use LaraOps\Contracts\ServiceInterface;
use Symfony\Component\Process\Process;

class SystemCheckService implements ServiceInterface
{
    public function getName(): string
    {
        return 'system-check';
    }

    public function isAvailable(): bool
    {
        return true; // Always available
    }

    public function checkRequirements(): array
    {
        return [
            'php_version' => $this->checkPhpVersion(),
            'extensions' => $this->checkExtensions(),
            'permissions' => $this->checkPermissions(),
            'environment' => $this->checkEnvironment(),
        ];
    }

    protected function checkPhpVersion(): array
    {
        $current = PHP_VERSION;
        $required = '8.1';
        $isValid = version_compare($current, $required, '>=');

        return [
            'current' => $current,
            'required' => $required,
            'valid' => $isValid,
            'message' => $isValid ? "PHP {$current} meets requirement ({$required}+)" : "PHP {$current} does not meet requirement ({$required}+)",
        ];
    }

    protected function checkExtensions(): array
    {
        $required = [
            'json',
            'mbstring',
            'openssl',
            'pdo',
            'tokenizer',
            'xml',
            'ctype',
            'curl',
        ];

        $results = [];
        foreach ($required as $extension) {
            $loaded = extension_loaded($extension);
            $results[$extension] = [
                'loaded' => $loaded,
                'message' => $loaded ? "{$extension} extension is loaded" : "{$extension} extension is missing",
            ];
        }

        return $results;
    }

    protected function checkPermissions(): array
    {
        $paths = [
            'storage' => storage_path(),
            'bootstrap/cache' => base_path('bootstrap/cache'),
            'public/vendor' => public_path('vendor'),
        ];

        $results = [];
        foreach ($paths as $name => $path) {
            $writable = is_writable($path);
            $results[$name] = [
                'path' => $path,
                'writable' => $writable,
                'message' => $writable ? "{$name} is writable" : "{$name} is not writable",
            ];
        }

        return $results;
    }

    protected function checkEnvironment(): array
    {
        return [
            'app_env' => app()->environment(),
            'app_debug' => config('app.debug'),
            'app_url' => config('app.url'),
            'timezone' => config('app.timezone'),
            'locale' => config('app.locale'),
        ];
    }

    public function checkCommand(string $command): array
    {
        $process = Process::fromShellCommandline("which {$command}");
        $process->run();

        return [
            'command' => $command,
            'available' => $process->isSuccessful(),
            'path' => $process->isSuccessful() ? trim($process->getOutput()) : null,
            'message' => $process->isSuccessful() ? "{$command} is available" : "{$command} is not available",
        ];
    }

    public function getDiskUsage(): array
    {
        $total = disk_total_space(base_path());
        $free = disk_free_space(base_path());
        $used = $total - $free;

        return [
            'total' => $this->formatBytes($total),
            'free' => $this->formatBytes($free),
            'used' => $this->formatBytes($used),
            'percentage' => $total > 0 ? round(($used / $total) * 100, 2) : 0,
        ];
    }

    public function getMemoryUsage(): array
    {
        $memory = memory_get_usage(true);
        $peak = memory_get_peak_usage(true);

        return [
            'current' => $this->formatBytes($memory),
            'peak' => $this->formatBytes($peak),
            'limit' => ini_get('memory_limit'),
        ];
    }

    protected function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);

        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}