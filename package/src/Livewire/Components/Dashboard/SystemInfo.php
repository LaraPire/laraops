<?php

namespace LaraOps\Livewire\Components\Dashboard;

use Livewire\Component;
use LaraOps\Livewire\Traits\WithRealTime;
use LaraOps\Facades\LaraOps;

class SystemInfo extends Component
{
    use WithRealTime;

    public array $systemInfo = [];
    public array $phpInfo = [];
    public array $serverInfo = [];
    public bool $showPhpInfo = false;
    public bool $showServerInfo = false;

    public $activeTab = 'overview';
    public bool $showAllExtensions = false;
    public string $extensionFilter = '';
    public array $tables = [];
    public ?array $selectedTable = null;

    public function getPhpConfig(): array
    {
        $config = [];
        $directives = [
            'memory_limit',
            'upload_max_filesize',
            'post_max_size',
            'max_execution_time',
            'max_input_time',
            'max_input_vars',
            'display_errors',
            'error_reporting',
        ];

        foreach ($directives as $directive) {
            $config[$directive] = [
                'local' => ini_get($directive),
                'master' => ini_get($directive) // In real implementation, you'd get master value differently
            ];
        }

        return $config;
    }

    public function getHttpHeaders(): array
    {
        $headers = [];

        if (function_exists('getallheaders')) {
            $headers = getallheaders();
        } else {
            foreach ($_SERVER as $key => $value) {
                if (str_starts_with($key, 'HTTP_')) {
                    $header = str_replace(' ', '-', ucwords(str_replace('_', ' ', strtolower(substr($key, 5)))));
                    $headers[$header] = $value;
                }
            }
        }

        return $headers;
    }

    public function getDatabaseInfo(): array
    {
        $connection = config('database.default');
        $config = config("database.connections.{$connection}");

        return [
            'driver' => $config['driver'] ?? 'N/A',
            'host' => $config['host'] ?? 'N/A',
            'port' => $config['port'] ?? 'N/A',
            'database' => $config['database'] ?? 'N/A',
            'username' => $config['username'] ?? 'N/A',
            'password' => !empty($config['password']) ? '••••••••' : 'N/A',
            'charset' => $config['charset'] ?? 'N/A',
            'collation' => $config['collation'] ?? 'N/A',
            'prefix' => $config['prefix'] ?? 'N/A',
        ];
    }

    public function getTableCount(): int
    {
        try {
            return count(\DB::select('SHOW TABLES'));
        } catch (\Exception $e) {
            return 0;
        }
    }

    public function getMigrationStatus(): array
    {
        try {
            $migrations = \DB::table('migrations')->get();
            $allFiles = collect(\File::files(database_path('migrations')));

            return [
                'ran' => $migrations->count(),
                'pending' => $allFiles->count() - $migrations->count(),
                'total' => $allFiles->count(),
            ];
        } catch (\Exception $e) {
            return ['ran' => 0, 'pending' => 0, 'total' => 0];
        }
    }

    public function loadTables(): void
    {
        try {
            $tables = \DB::select('SHOW TABLE STATUS');
            $this->tables = [];

            foreach ($tables as $table) {
                $this->tables[] = [
                    'name' => $table->Name,
                    'rows' => $table->Rows,
                    'size' => $this->formatBytes($table->Data_length + $table->Index_length),
                    'engine' => $table->Engine,
                    'collation' => $table->Collation,
                ];
            }
        } catch (\Exception $e) {
            $this->notify('Failed to load tables: ' . $e->getMessage(), 'error');
        }
    }

    public function showTableInfo(string $tableName): void
    {
        try {
            $table = \DB::select("SHOW CREATE TABLE {$tableName}")[0];
            $columns = \DB::select("SHOW COLUMNS FROM {$tableName}");

            $this->selectedTable = [
                'name' => $tableName,
                'create_syntax' => $table->{'Create Table'},
                'columns' => array_map(function ($column) {
                    return [
                        'name' => $column->Field,
                        'type' => $column->Type,
                        'nullable' => $column->Null === 'YES',
                        'default' => $column->Default,
                        'extra' => $column->Extra,
                    ];
                }, $columns),
            ];
        } catch (\Exception $e) {
            $this->notify('Failed to get table info: ' . $e->getMessage(), 'error');
        }
    }

    public function copyAllInfo(): void
    {
        $data = [
            'laravel' => $this->systemInfo,
            'php' => $this->phpInfo,
            'server' => $this->serverInfo,
            'database' => $this->getDatabaseInfo(),
            'timestamp' => now()->toISOString(),
        ];

        $json = json_encode($data, JSON_PRETTY_PRINT);
        $this->dispatch('copy-to-clipboard', text: $json);
        $this->notify('All system information copied to clipboard!', 'success');
    }

    public function exportAsJson(): void
    {
        $data = [
            'laravel' => $this->systemInfo,
            'php' => $this->phpInfo,
            'server' => $this->serverInfo,
            'database' => $this->getDatabaseInfo(),
            'timestamp' => now()->toISOString(),
        ];

        $json = json_encode($data, JSON_PRETTY_PRINT);
        $this->dispatch('export-json', data: $json, filename: 'system-info-' . date('Y-m-d') . '.json');
        $this->notify('System information exported as JSON!', 'success');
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

    public function mount(): void
    {
        $this->loadSystemInfo();
    }

    public function loadSystemInfo(): void
    {
        $this->systemInfo = LaraOps::systemInfo();

        $this->phpInfo = [
            'version' => PHP_VERSION,
            'extensions' => get_loaded_extensions(),
            'memory_limit' => ini_get('memory_limit'),
            'max_execution_time' => ini_get('max_execution_time'),
            'upload_max_filesize' => ini_get('upload_max_filesize'),
            'post_max_size' => ini_get('post_max_size'),
        ];

        $this->serverInfo = [
            'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
            'server_protocol' => $_SERVER['SERVER_PROTOCOL'] ?? 'Unknown',
            'server_name' => $_SERVER['SERVER_NAME'] ?? 'Unknown',
            'server_addr' => $_SERVER['SERVER_ADDR'] ?? 'Unknown',
            'server_port' => $_SERVER['SERVER_PORT'] ?? 'Unknown',
            'document_root' => $_SERVER['DOCUMENT_ROOT'] ?? 'Unknown',
            'request_method' => $_SERVER['REQUEST_METHOD'] ?? 'Unknown',
            'script_name' => $_SERVER['SCRIPT_NAME'] ?? 'Unknown',
            'request_time' => $_SERVER['REQUEST_TIME'] ?? 'Unknown',
        ];
    }

    public function togglePhpInfo(): void
    {
        $this->showPhpInfo = !$this->showPhpInfo;
    }

    public function toggleServerInfo(): void
    {
        $this->showServerInfo = !$this->showServerInfo;
    }

    public function copyToClipboard(string $text): void
    {
        $this->dispatch('copy-to-clipboard', text: $text);
        $this->dispatch('notify', message: 'Copied to clipboard!', type: 'success');
    }

    protected function refreshComponent(): void
    {
        $this->loadSystemInfo();
    }

    public function render()
    {
        return view('laraops::livewire.dashboard.system-info');
    }
}