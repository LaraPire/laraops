<?php

namespace LaraOps\Contracts;

interface ServiceInterface
{
    /**
     * Get service name
     */
    public function getName(): string;
    /**
     * Check if service is available
     */
    public function isAvailable(): bool;
    /**
     * Check requirements
     */
    public function checkRequirements(): array;
}