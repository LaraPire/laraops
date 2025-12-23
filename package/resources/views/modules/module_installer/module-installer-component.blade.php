<div>
    <!-- Header -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow mb-6">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                        Demo Module
                    </h2>
                    <p class="text-gray-600 dark:text-gray-400">
                        {{ $message }}
                    </p>
                </div>
                <div class="flex items-center space-x-3">
                    <button wire:click="toggleAdvanced" 
                            class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-colors">
                        {{ $showAdvanced ? 'Simple View' : 'Advanced View' }}
                    </button>
                    <button wire:click="refreshData" 
                            class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg transition-colors">
                        Refresh
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 dark:bg-blue-900 rounded-lg">
                    <x-icon name="cube" class="h-6 w-6 text-blue-600 dark:text-blue-400" />
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Items</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total_items'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 dark:bg-green-900 rounded-lg">
                    <x-icon name="check-circle" class="h-6 w-6 text-green-600 dark:text-green-400" />
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Active Items</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['active_items'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-3 bg-red-100 dark:bg-red-900 rounded-lg">
                    <x-icon name="x-circle" class="h-6 w-6 text-red-600 dark:text-red-400" />
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Inactive Items</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['inactive_items'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 dark:bg-purple-900 rounded-lg">
                    <x-icon name="calculator" class="h-6 w-6 text-purple-600 dark:text-purple-400" />
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Counter</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['counter_value'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Counter Section -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow mb-6">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Counter Example</h3>
        </div>
        <div class="p-6">
            <div class="flex items-center justify-center space-x-6">
                <button wire:click="decrement" 
                        class="px-6 py-3 bg-red-500 hover:bg-red-600 text-white rounded-lg text-lg font-bold disabled:opacity-50"
                        {{ $counter <= 0 ? 'disabled' : '' }}>
                    <x-icon name="minus" class="h-6 w-6" />
                </button>
                
                <div class="text-center">
                    <div class="text-6xl font-bold text-gray-900 dark:text-white">{{ $counter }}</div>
                    <p class="text-gray-500 dark:text-gray-400 mt-2">Current Value</p>
                </div>
                
                <button wire:click="increment" 
                        class="px-6 py-3 bg-green-500 hover:bg-green-600 text-white rounded-lg text-lg font-bold">
                    <x-icon name="plus" class="h-6 w-6" />
                </button>
            </div>
            
            <div class="mt-6 text-center">
                <button wire:click="resetCounter" 
                        class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">
                    Reset Counter
                </button>
            </div>
        </div>
    </div>

    <!-- Items Management -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow mb-6">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Items Management</h3>
        </div>
        <div class="p-6">
            <!-- Add Item Form -->
            <div class="mb-6">
                <form wire:submit.prevent="addItem" class="flex space-x-3">
                    <div class="flex-1">
                        <input type="text" 
                               wire:model="newItem"
                               placeholder="Enter item name..."
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <button type="submit" 
                            class="px-6 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg">
                        Add Item
                    </button>
                </form>
            </div>

            <!-- Items List -->
            @if(count($items) > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead>
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    ID
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Name
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Status
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($items as $item)
                                <tr>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-white">
                                        #{{ $item['id'] }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-white">
                                        {{ $item['name'] }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            {{ $item['status'] === 'active' ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300' : 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300' }}">
                                            {{ ucfirst($item['status']) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        <div class="flex space-x-2">
                                            <button wire:click="toggleItemStatus({{ $item['id'] }})"
                                                    class="px-3 py-1 bg-yellow-500 hover:bg-yellow-600 text-white rounded text-xs">
                                                Toggle Status
                                            </button>
                                            <button wire:click="removeItem({{ $item['id'] }})"
                                                    class="px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded text-xs">
                                                Remove
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-8">
                    <x-icon name="inbox" class="h-12 w-12 text-gray-400 mx-auto" />
                    <p class="mt-2 text-gray-500 dark:text-gray-400">No items yet. Add your first item!</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Advanced Features (Conditional) -->
    @if($showAdvanced)
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Advanced Features</h3>
            </div>
            <div class="p-6">
                <!-- Auto Refresh Status -->
                <div class="mb-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="font-medium text-gray-900 dark:text-white">Auto Refresh</h4>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Automatically refresh data every {{ $refreshInterval }} seconds
                            </p>
                        </div>
                        <button wire:click="toggleAutoRefresh" 
                                class="px-4 py-2 {{ $autoRefresh ? 'bg-green-500 hover:bg-green-600' : 'bg-gray-500 hover:bg-gray-600' }} text-white rounded-lg">
                            {{ $autoRefresh ? 'Disable' : 'Enable' }} Auto Refresh
                        </button>
                    </div>
                </div>

                <!-- Error Simulation -->
                <div class="mb-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="font-medium text-gray-900 dark:text-white">Error Handling</h4>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Test error handling and notifications
                            </p>
                        </div>
                        <button wire:click="simulateError" 
                                class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg">
                            Simulate Error
                        </button>
                    </div>
                </div>

                <!-- Notifications -->
                <div>
                    <h4 class="font-medium text-gray-900 dark:text-white mb-3">Recent Notifications</h4>
                    @if(count($notifications) > 0)
                        <div class="space-y-2 max-h-60 overflow-y-auto">
                            @foreach(array_slice($notifications, -5) as $notification)
                                <div class="p-3 rounded-lg border 
                                    {{ $notification['type'] === 'success' ? 'border-green-200 dark:border-green-800 bg-green-50 dark:bg-green-900/20' : '' }}
                                    {{ $notification['type'] === 'error' ? 'border-red-200 dark:border-red-800 bg-red-50 dark:bg-red-900/20' : '' }}
                                    {{ $notification['type'] === 'warning' ? 'border-yellow-200 dark:border-yellow-800 bg-yellow-50 dark:bg-yellow-900/20' : '' }}
                                    {{ $notification['type'] === 'info' ? 'border-blue-200 dark:border-blue-800 bg-blue-50 dark:bg-blue-900/20' : '' }}">
                                    <div class="flex items-start justify-between">
                                        <div>
                                            <p class="font-medium text-gray-900 dark:text-white">
                                                {{ $notification['title'] ?? ucfirst($notification['type']) }}
                                            </p>
                                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                                                {{ $notification['message'] }}
                                            </p>
                                        </div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">
                                            {{ $notification['time'] }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 dark:text-gray-400 text-center py-4">
                            No notifications yet
                        </p>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- Instructions -->
    <div class="mt-6 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
        <div class="flex items-start">
            <x-icon name="information-circle" class="h-6 w-6 text-blue-500 dark:text-blue-400 mt-1 mr-3" />
            <div>
                <h4 class="font-medium text-blue-900 dark:text-blue-300">Demo Module Instructions</h4>
                <ul class="mt-2 text-sm text-blue-800 dark:text-blue-400 space-y-1">
                    <li>• Use the counter buttons to increment/decrement values</li>
                    <li>• Add and manage items using the form and table</li>
                    <li>• Toggle item status or remove items as needed</li>
                    <li>• Enable "Advanced View" for more features</li>
                    <li>• Auto-refresh keeps data updated automatically</li>
                    <li>• Notifications show feedback for all actions</li>
                </ul>
            </div>
        </div>
    </div>

    @if($autoRefresh)
        <div class="mt-4 text-center text-sm text-gray-500 dark:text-gray-400">
            Auto-refresh enabled ({{ $refreshInterval }}s intervals)
        </div>
    @endif
</div>