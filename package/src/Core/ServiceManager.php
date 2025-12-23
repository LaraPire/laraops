<?php

namespace LaraOps\Core;

use LaraOps\Contracts\ServiceInterface;


class ServiceManager
{
    protected array $services = [];
    protected array $required = [
        'docker' => false,
        'composer' => false,
        'node' => false,
        'git' => false,
    ];

    public function register(string $name, ServiceInterface $service): void
    {
        $this->services[$name] = $service;
    }

    public function get(string $name): ?ServiceInterface
    {
        return $this->services[$name] ?? null;
    }

    public function all(): array
    {
        return $this->services;
    }

    public function checkRequirements(): array
    {
        $results = [];
        
        foreach ($this->required as $service => $isRequired) {
            if (isset($this->services[$service])) {
                $results[$service] = $this->services[$service]->checkRequirements();
            } else {
                $results[$service] = [
                    'available' => false,
                    'message' => 'Service not registered',
                ];
            }
        }

        return $results;
    }

    public function getAvailableServices(): array
    {
        return array_filter($this->services, fn($service) => $service->isAvailable());
    }

    public function execute(string $serviceName, string $method, array $params = [])
    {
        $service = $this->get($serviceName);
        
        if ($service && method_exists($service, $method)) {
            return $service->$method(...$params);
        }

        throw new \Exception("Service or method not found: {$serviceName}::{$method}");
    }
}