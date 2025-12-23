<?php

namespace LaraOps\Livewire\Components\Shared;

use Livewire\Component;
use LaraOps\Livewire\Traits\WithNotifications;

class Notification extends Component
{
    use WithNotifications;

    public array $notifications = [];
    public bool $showNotificationPanel = false;
    public array $readNotifications = [];

    protected $listeners = [
        'notification-received' => 'addNotification',
        'clear-notifications' => 'clearNotifications',
        'mark-all-read' => 'markAllAsRead',
    ];

    public function mount(): void
    {
        // Load stored notifications from session
        $this->notifications = session('laraops_notifications', []);
        $this->readNotifications = session('laraops_read_notifications', []);
    }

    public function addNotification(array $notification): void
    {
        $notification = array_merge($notification, [
            'id' => uniqid(),
            'time' => now()->format('H:i:s'),
            'date' => now()->toDateString(),
            'read' => false,
        ]);

        $this->notifications[] = $notification;
        
        // Keep only last 50 notifications
        if (count($this->notifications) > 50) {
            array_shift($this->notifications);
        }

        // Save to session
        session(['laraops_notifications' => $this->notifications]);

        // Auto remove after 5 seconds for success messages
        if (($notification['type'] ?? '') === 'success') {
            $this->dispatch('schedule-notification-removal', id: end($this->notifications)['id']);
        }

        // Dispatch browser notification
        $this->dispatchBrowserEvent('new-notification', $notification);
    }

    public function removeNotification(string $id): void
    {
        $this->notifications = array_filter(
            $this->notifications,
            fn($notification) => $notification['id'] !== $id
        );
        
        session(['laraops_notifications' => $this->notifications]);
    }

    public function clearNotifications(): void
    {
        $this->notifications = [];
        $this->readNotifications = [];
        session([
            'laraops_notifications' => [],
            'laraops_read_notifications' => []
        ]);
    }

    public function toggleNotificationPanel(): void
    {
        $this->showNotificationPanel = !$this->showNotificationPanel;
    }

    #[On('remove-scheduled-notification')]
    public function removeScheduledNotification(string $id): void
    {
        $this->removeNotification($id);
    }

    public function markAllAsRead(): void
    {
        foreach ($this->notifications as &$notification) {
            $notification['read'] = true;
            $this->readNotifications[] = $notification['id'];
        }
        
        session([
            'laraops_notifications' => $this->notifications,
            'laraops_read_notifications' => array_unique($this->readNotifications)
        ]);
    }

    public function markAsRead(string $id): void
    {
        foreach ($this->notifications as &$notification) {
            if ($notification['id'] === $id) {
                $notification['read'] = true;
                break;
            }
        }
        
        $this->readNotifications[] = $id;
        session([
            'laraops_notifications' => $this->notifications,
            'laraops_read_notifications' => array_unique($this->readNotifications)
        ]);
    }

    public function getNotificationIcon(string $type): string
    {
        return match($type) {
            'success' => 'check-circle',
            'error' => 'x-circle',
            'warning' => 'exclamation-triangle',
            'info' => 'information-circle',
            default => 'bell',
        };
    }

    public function handleAction(string $notificationId, string $actionKey)
    {
        // Find the notification
        $notification = collect($this->notifications)->firstWhere('id', $notificationId);
        
        if ($notification && isset($notification['actions'])) {
            $action = collect($notification['actions'])->firstWhere('key', $actionKey);
            
            if ($action) {
                // Execute the action
                if (isset($action['route'])) {
                    return redirect()->route($action['route']);
                }
                
                if (isset($action['event'])) {
                    $this->dispatch($action['event'], ...($action['params'] ?? []));
                }
                
                if (isset($action['method'])) {
                    $this->{$action['method']}(...($action['params'] ?? []));
                }
            }
        }
        
        // Mark as read after action
        $this->markAsRead($notificationId);
    }

    public function getUnreadCount(): int
    {
        return count(array_filter($this->notifications, fn($n) => !$n['read']));
    }

    public function render()
    {
        return view('laraops::livewire.shared.notification');
    }
}