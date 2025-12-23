<?php

namespace LaraOps\Livewire\Traits;

trait WithNotifications
{
    public array $notifications = [];
    public bool $showNotifications = false;

    protected function notify(string $message, string $type = 'success', ?string $title = null): void
    {
        $notification = [
            'id' => uniqid(),
            'title' => $title ?? $this->getDefaultTitle($type),
            'message' => $message,
            'type' => $type,
            'time' => now()->format('H:i:s'),
        ];

        $this->notifications[] = $notification;
        
        // Keep only last 10 notifications
        if (count($this->notifications) > 10) {
            array_shift($this->notifications);
        }

        $this->dispatch('notification-added', $notification);
    }

    protected function getDefaultTitle(string $type): string
    {
        return match($type) {
            'success' => __('laraops::notifications.success'),
            'error' => __('laraops::notifications.error'),
            'warning' => __('laraops::notifications.warning'),
            'info' => __('laraops::notifications.info'),
            default => __('laraops::notifications.notification'),
        };
    }

    public function removeNotification(string $id): void
    {
        $this->notifications = array_filter(
            $this->notifications,
            fn($notification) => $notification['id'] !== $id
        );
    }

    public function clearNotifications(): void
    {
        $this->notifications = [];
    }

    public function toggleNotifications(): void
    {
        $this->showNotifications = !$this->showNotifications;
    }
}