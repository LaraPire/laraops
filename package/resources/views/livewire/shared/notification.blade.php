<div>
    <div class="relative" x-data="{ open: false }">
        <button @click="open = !open; $wire.toggleNotificationPanel()" 
                class="p-2 rounded-lg text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 relative">
            <x-icon name="bell" class="h-5 w-5" />
            
            @if(count($notifications) > 0)
                <span class="absolute -top-1 -right-1 rtl:right-auto rtl:-left-1 flex h-5 w-5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                    <span class="relative inline-flex items-center justify-center h-5 w-5 rounded-full bg-red-500 text-xs text-white font-bold">
                        {{ min(count($notifications), 9) }}{{ count($notifications) > 9 ? '+' : '' }}
                    </span>
                </span>
            @endif
        </button>

        <div x-show="open" 
             @click.away="open = false; $wire.toggleNotificationPanel()"
             x-transition:enter="transition duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition duration-75"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="absolute right-0 rtl:right-auto rtl:left-0 mt-2 w-80 bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 z-50">
            <div class="px-4 py-3 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        Notifications
                    </h3>
                    <div class="flex items-center space-x-2 rtl:space-x-reverse">
                        @if(count($notifications) > 0)
                            <button wire:click="clearNotifications" 
                                    class="text-xs text-gray-500 dark:text-gray-400 hover:text-red-500 dark:hover:text-red-400">
                                Clear All
                            </button>
                        @endif
                        <button @click="open = false; $wire.toggleNotificationPanel()"
                                class="p-1 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">
                            <x-icon name="x-mark" class="h-4 w-4" />
                        </button>
                    </div>
                </div>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                    {{ count($notifications) }} unread notification{{ count($notifications) !== 1 ? 's' : '' }}
                </p>
            </div>

            <div class="max-h-96 overflow-y-auto">
                @if(count($notifications) > 0)
                    <div class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($notifications as $notification)
                            <div class="px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-750"
                                 x-data="{ hover: false }"
                                 @mouseenter="hover = true"
                                 @mouseleave="hover = false">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 mt-1">
                                        <div class="p-2 rounded-lg 
                                            {{ $notification['type'] === 'success' ? 'bg-green-100 dark:bg-green-900' : '' }}
                                            {{ $notification['type'] === 'error' ? 'bg-red-100 dark:bg-red-900' : '' }}
                                            {{ $notification['type'] === 'warning' ? 'bg-yellow-100 dark:bg-yellow-900' : '' }}
                                            {{ $notification['type'] === 'info' ? 'bg-blue-100 dark:bg-blue-900' : '' }}">
                                            <x-icon name="{{ $this->getNotificationIcon($notification['type']) }}" 
                                                    class="h-4 w-4 
                                                    {{ $notification['type'] === 'success' ? 'text-green-600 dark:text-green-400' : '' }}
                                                    {{ $notification['type'] === 'error' ? 'text-red-600 dark:text-red-400' : '' }}
                                                    {{ $notification['type'] === 'warning' ? 'text-yellow-600 dark:text-yellow-400' : '' }}
                                                    {{ $notification['type'] === 'info' ? 'text-blue-600 dark:text-blue-400' : '' }}" />
                                        </div>
                                    </div>

                                    <div class="ml-3 rtl:ml-0 rtl:mr-3 flex-1">
                                        <div class="flex items-center justify-between">
                                            <p class="text-sm font-medium text-gray-900 dark:text-white">
                                                {{ $notification['title'] ?? ucfirst($notification['type']) }}
                                            </p>
                                            <span class="text-xs text-gray-500 dark:text-gray-400">
                                                {{ $notification['time'] }}
                                            </span>
                                        </div>
                                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                            {{ $notification['message'] }}
                                        </p>
                                        
                                        @if(isset($notification['actions']))
                                            <div class="mt-2 flex space-x-2 rtl:space-x-reverse">
                                                @foreach($notification['actions'] as $action)
                                                    <button wire:click="handleAction('{{ $notification['id'] }}', '{{ $action['key'] }}')"
                                                            class="text-xs px-2 py-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded hover:bg-gray-200 dark:hover:bg-gray-600">
                                                        {{ $action['label'] }}
                                                    </button>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>

                                    <button wire:click="removeNotification('{{ $notification['id'] }}')"
                                            x-show="hover"
                                            class="ml-2 rtl:ml-0 rtl:mr-2 flex-shrink-0 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                                        <x-icon name="x-mark" class="h-4 w-4" />
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="px-4 py-8 text-center">
                        <div class="mx-auto h-12 w-12 text-gray-400">
                            <x-icon name="bell-slash" class="h-full w-full" />
                        </div>
                        <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No notifications</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            You're all caught up!
                        </p>
                    </div>
                @endif
            </div>

            @if(count($notifications) > 0)
                <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 rounded-b-lg">
                    <div class="flex items-center justify-between">
                        <a href="#" 
                           class="text-sm text-primary hover:text-primary-dark font-medium">
                            View all notifications
                        </a>
                        <button wire:click="markAllAsRead"
                                class="text-sm text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300">
                            Mark all as read
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @if($showNotificationPanel)
        <div class="fixed bottom-4 right-4 rtl:right-auto rtl:left-4 z-50 space-y-3" 
             x-data="{ toasts: @entangle('notifications').defer }"
             x-init="$watch('toasts', (value) => {
                 if (value.length > 0) {
                     value.filter(n => n.type === 'success').forEach(n => {
                         setTimeout(() => {
                             $wire.removeNotification(n.id);
                         }, 5000);
                     });
                 }
             })">
            @foreach(array_slice($notifications, -3) as $notification)
                <div x-data="{ show: true }" 
                     x-show="show" 
                     x-transition:enter="transition duration-300"
                     x-transition:enter-start="opacity-0 translate-x-full rtl:-translate-x-full"
                     x-transition:enter-end="opacity-100 translate-x-0"
                     x-transition:leave="transition duration-200"
                     x-transition:leave-start="opacity-100 translate-x-0"
                     x-transition:leave-end="opacity-0 translate-x-full rtl:-translate-x-full"
                     class="w-80 bg-white dark:bg-gray-800 rounded-lg shadow-lg border 
                            {{ $notification['type'] === 'success' ? 'border-green-200 dark:border-green-800' : '' }}
                            {{ $notification['type'] === 'error' ? 'border-red-200 dark:border-red-800' : '' }}
                            {{ $notification['type'] === 'warning' ? 'border-yellow-200 dark:border-yellow-800' : '' }}
                            {{ $notification['type'] === 'info' ? 'border-blue-200 dark:border-blue-800' : '' }}">
                    <div class="p-4">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <x-icon name="{{ $this->getNotificationIcon($notification['type']) }}" 
                                        class="h-5 w-5 
                                        {{ $notification['type'] === 'success' ? 'text-green-500' : '' }}
                                        {{ $notification['type'] === 'error' ? 'text-red-500' : '' }}
                                        {{ $notification['type'] === 'warning' ? 'text-yellow-500' : '' }}
                                        {{ $notification['type'] === 'info' ? 'text-blue-500' : '' }}" />
                            </div>
                            <div class="ml-3 rtl:ml-0 rtl:mr-3 flex-1">
                                <p class="text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $notification['title'] ?? ucfirst($notification['type']) }}
                                </p>
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                    {{ $notification['message'] }}
                                </p>
                                @if(isset($notification['details']))
                                    <details class="mt-2">
                                        <summary class="text-xs text-gray-500 dark:text-gray-400 cursor-pointer">
                                            View details
                                        </summary>
                                        <pre class="mt-2 text-xs bg-gray-100 dark:bg-gray-900 p-2 rounded overflow-x-auto">{{ $notification['details'] }}</pre>
                                    </details>
                                @endif
                            </div>
                            <button @click="show = false; setTimeout(() => $wire.removeNotification('{{ $notification['id'] }}'), 200)"
                                    class="ml-4 rtl:ml-0 rtl:mr-4 flex-shrink-0 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                                <x-icon name="x-mark" class="h-5 w-5" />
                            </button>
                        </div>
                        <div class="mt-2 flex items-center justify-between">
                            <span class="text-xs text-gray-500 dark:text-gray-400">
                                {{ $notification['time'] }}
                            </span>
                            @if(isset($notification['action']))
                                <button wire:click="handleAction('{{ $notification['id'] }}', '{{ $notification['action']['key'] }}')"
                                        class="text-xs px-2 py-1 bg-primary hover:bg-primary-dark text-white rounded">
                                    {{ $notification['action']['label'] }}
                                </button>
                            @endif
                        </div>
                    </div>
                    
                    @if($notification['type'] === 'success')
                        <div class="h-1 w-full bg-green-500 rounded-b-lg">
                            <div class="h-full bg-green-400 rounded-b-lg animate-progress" style="animation-duration: 5s"></div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    <audio id="notification-sound" preload="auto">
        <source src="{{ asset('vendor/laraops/sounds/notification.mp3') }}" type="audio/mpeg">
    </audio>

    <style>
        @keyframes progress {
            from { width: 100%; }
            to { width: 0%; }
        }
        .animate-progress {
            animation: progress linear forwards;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Livewire.on('notification-added', (notification) => {
                if (['error', 'warning', 'success'].includes(notification.type)) {
                    const sound = document.getElementById('notification-sound');
                    if (sound) {
                        sound.currentTime = 0;
                        sound.play().catch(e => console.log('Audio play failed:', e));
                    }
                }
                
                if ('Notification' in window && Notification.permission === 'granted') {
                    new Notification(notification.title || 'LaraOps', {
                        body: notification.message,
                        icon: '/vendor/laraops/logo.png'
                    });
                }
            });
            
            if ('Notification' in window && Notification.permission === 'default') {
                Notification.requestPermission();
            }
        });
    </script>
</div>