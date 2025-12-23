<?php

namespace LaraOps\Services;

use LaraOps\Contracts\ServiceInterface;
use Illuminate\Support\Facades\File;

class PathService implements ServiceInterface
{
    public function getName(): string
    {
        return 'path';
    }

    public function isAvailable(): bool
    {
        return true;
    }

    public function checkRequirements(): array
    {
        return [
            'base_path' => $this->checkPath(base_path()),
            'app_path' => $this->checkPath(app_path()),
            'config_path' => $this->checkPath(config_path()),
            'database_path' => $this->checkPath(database_path()),
            'public_path' => $this->checkPath(public_path()),
            'storage_path' => $this->checkPath(storage_path()),
            'resource_path' => $this->checkPath(resource_path()),
        ];
    }

    protected function checkPath(string $path): array
    {
        $exists = File::exists($path);
        $isDir = File::isDirectory($path);
        $isWritable = File::isWritable($path);

        return [
            'path' => $path,
            'exists' => $exists,
            'is_directory' => $isDir,
            'writable' => $isWritable,
            'message' => $exists ? 
                ($isWritable ? "Path exists and is writable" : "Path exists but is not writable") : 
                "Path does not exist",
        ];
    }

    public function normalizePath(string $path): string
    {
        return str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path);
    }

    public function getRelativePath(string $from, string $to): string
    {
        $from = $this->normalizePath($from);
        $to = $this->normalizePath($to);

        $fromParts = explode(DIRECTORY_SEPARATOR, rtrim($from, DIRECTORY_SEPARATOR));
        $toParts = explode(DIRECTORY_SEPARATOR, rtrim($to, DIRECTORY_SEPARATOR));

        $commonLength = 0;
        $minLength = min(count($fromParts), count($toParts));

        for ($i = 0; $i < $minLength; $i++) {
            if ($fromParts[$i] !== $toParts[$i]) {
                break;
            }
            $commonLength++;
        }

        $upLevels = count($fromParts) - $commonLength;
        $downPath = array_slice($toParts, $commonLength);

        $relativePath = str_repeat('..' . DIRECTORY_SEPARATOR, $upLevels);
        $relativePath .= implode(DIRECTORY_SEPARATOR, $downPath);

        return $relativePath ?: '.';
    }

    public function ensureDirectory(string $path): bool
    {
        if (!File::exists($path)) {
            return File::makeDirectory($path, 0755, true);
        }

        return true;
    }

    public function getDirectorySize(string $path): int
    {
        if (!File::exists($path)) {
            return 0;
        }

        $size = 0;
        foreach (File::allFiles($path) as $file) {
            $size += $file->getSize();
        }

        return $size;
    }

    public function getLaravelPaths(): array
    {
        return [
            'base' => base_path(),
            'app' => app_path(),
            'config' => config_path(),
            'database' => database_path(),
            'public' => public_path(),
            'storage' => storage_path(),
            'resources' => resource_path(),
            'routes' => base_path('routes'),
            'tests' => base_path('tests'),
            'vendor' => base_path('vendor'),
            'node_modules' => base_path('node_modules'),
            'composer' => base_path('composer.json'),
            'env' => base_path('.env'),
        ];
    }

    public function findFiles(string $pattern, string $directory = null): array
    {
        $directory = $directory ?? base_path();
        $files = [];

        foreach (File::glob($directory . DIRECTORY_SEPARATOR . $pattern) as $file) {
            $files[] = [
                'path' => $file,
                'name' => basename($file),
                'size' => File::size($file),
                'modified' => File::lastModified($file),
                'is_file' => File::isFile($file),
                'is_dir' => File::isDirectory($file),
            ];
        }

        return $files;
    }
}