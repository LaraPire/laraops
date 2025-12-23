<?php

namespace LaraOps\Services;

use LaraOps\Contracts\ServiceInterface;
use Illuminate\Support\Facades\File;

class PermissionService implements ServiceInterface
{
    public function getName(): string
    {
        return 'permission';
    }

    public function isAvailable(): bool
    {
        return function_exists('chmod') && function_exists('chown');
    }

    public function checkRequirements(): array
    {
        return [
            'functions' => $this->checkFunctions(),
            'user' => $this->getCurrentUser(),
            'web_server' => $this->getWebServerUser(),
        ];
    }

    protected function checkFunctions(): array
    {
        $functions = ['chmod', 'chown', 'chgrp', 'posix_getpwuid'];
        $results = [];

        foreach ($functions as $function) {
            $available = function_exists($function);
            $results[$function] = [
                'available' => $available,
                'message' => $available ? "{$function}() is available" : "{$function}() is not available",
            ];
        }

        return $results;
    }

    public function getCurrentUser(): array
    {
        if (function_exists('posix_getpwuid')) {
            $processUser = posix_getpwuid(posix_geteuid());
            return [
                'name' => $processUser['name'] ?? 'unknown',
                'uid' => $processUser['uid'] ?? 'unknown',
                'gid' => $processUser['gid'] ?? 'unknown',
                'dir' => $processUser['dir'] ?? 'unknown',
                'shell' => $processUser['shell'] ?? 'unknown',
            ];
        }

        return [
            'name' => get_current_user(),
            'message' => 'Detailed user info not available',
        ];
    }

    public function getWebServerUser(): array
    {
        if (function_exists('posix_getpwuid')) {
            // Try to get web server user from common places
            $possibleUsers = ['www-data', 'nginx', 'apache', 'httpd', 'nobody'];
            
            foreach ($possibleUsers as $user) {
                if ($info = @posix_getpwnam($user)) {
                    return [
                        'name' => $info['name'],
                        'uid' => $info['uid'],
                        'gid' => $info['gid'],
                        'found' => true,
                    ];
                }
            }
        }

        return [
            'name' => 'unknown',
            'found' => false,
            'message' => 'Web server user could not be determined',
        ];
    }

    public function checkPathPermissions(string $path): array
    {
        if (!File::exists($path)) {
            return [
                'exists' => false,
                'message' => "Path does not exist",
            ];
        }

        $permissions = File::chmod($path);
        $isWritable = File::isWritable($path);
        $isReadable = File::isReadable($path);
        $isExecutable = File::isFile($path) ? is_executable($path) : false;

        return [
            'path' => $path,
            'permissions' => $this->formatPermissions($permissions),
            'octal' => decoct($permissions),
            'writable' => $isWritable,
            'readable' => $isReadable,
            'executable' => $isExecutable,
            'owner' => $this->getFileOwner($path),
            'group' => $this->getFileGroup($path),
            'recommended' => $this->getRecommendedPermissions($path),
        ];
    }

    protected function formatPermissions(int $permissions): string
    {
        $symbolic = '';
        
        // Owner
        $symbolic .= ($permissions & 0x0100) ? 'r' : '-';
        $symbolic .= ($permissions & 0x0080) ? 'w' : '-';
        $symbolic .= ($permissions & 0x0040) ? 'x' : '-';
        
        // Group
        $symbolic .= ($permissions & 0x0020) ? 'r' : '-';
        $symbolic .= ($permissions & 0x0010) ? 'w' : '-';
        $symbolic .= ($permissions & 0x0008) ? 'x' : '-';
        
        // Others
        $symbolic .= ($permissions & 0x0004) ? 'r' : '-';
        $symbolic .= ($permissions & 0x0002) ? 'w' : '-';
        $symbolic .= ($permissions & 0x0001) ? 'x' : '-';
        
        return $symbolic;
    }

    protected function getFileOwner(string $path): array
    {
        if (function_exists('posix_getpwuid') && $uid = @fileowner($path)) {
            $owner = posix_getpwuid($uid);
            return [
                'name' => $owner['name'] ?? 'unknown',
                'uid' => $owner['uid'] ?? $uid,
            ];
        }

        return [
            'name' => 'unknown',
            'uid' => 'unknown',
        ];
    }

    protected function getFileGroup(string $path): array
    {
        if (function_exists('posix_getgrgid') && $gid = @filegroup($path)) {
            $group = posix_getgrgid($gid);
            return [
                'name' => $group['name'] ?? 'unknown',
                'gid' => $group['gid'] ?? $gid,
            ];
        }

        return [
            'name' => 'unknown',
            'gid' => 'unknown',
        ];
    }

    protected function getRecommendedPermissions(string $path): array
    {
        $isFile = File::isFile($path);
        $isDirectory = File::isDirectory($path);
        
        if (str_contains($path, 'storage') || str_contains($path, 'bootstrap/cache')) {
            return [
                'octal' => '0775',
                'symbolic' => 'rwxrwxr-x',
                'reason' => 'Storage and cache directories need write permissions',
            ];
        }
        
        if ($isFile) {
            return [
                'octal' => '0644',
                'symbolic' => 'rw-r--r--',
                'reason' => 'Regular files should be readable by all, writable by owner',
            ];
        }
        
        if ($isDirectory) {
            return [
                'octal' => '0755',
                'symbolic' => 'rwxr-xr-x',
                'reason' => 'Directories should be executable for navigation',
            ];
        }
        
        return [
            'octal' => '0644',
            'symbolic' => 'rw-r--r--',
            'reason' => 'Default recommendation',
        ];
    }

    public function setPermissions(string $path, string $permissions): bool
    {
        if (!File::exists($path)) {
            return false;
        }

        return @chmod($path, octdec($permissions));
    }

    public function getPermissionIssues(): array
    {
        $issues = [];
        $paths = [
            'storage' => storage_path(),
            'bootstrap/cache' => base_path('bootstrap/cache'),
            'public' => public_path(),
        ];

        foreach ($paths as $name => $path) {
            $check = $this->checkPathPermissions($path);
            if (!$check['writable']) {
                $issues[] = [
                    'path' => $path,
                    'name' => $name,
                    'issue' => 'Not writable',
                    'current' => $check['permissions'],
                    'recommended' => $check['recommended']['octal'],
                ];
            }
        }

        return $issues;
    }
}