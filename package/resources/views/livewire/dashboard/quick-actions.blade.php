<div>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white">
                        Quick Actions
                    </h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Quickly execute common Laravel commands
                    </p>
                </div>
                <div class="flex items-center space-x-2 rtl:space-x-reverse">
                    <button wire:click="loadActions" 
                            class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                        <x-icon name="arrow-path" class="h-4 w-4 mr-2 rtl:mr-0 rtl:ml-2" />
                        Reload
                    </button>
                    <button wire:click="$toggle('executing')" 
                            class="inline-flex items-center px-3 py-2 border border-transparent rounded text-sm font-medium text-white bg-primary hover:bg-primary-dark"
                            :disabled="executing">
                        {{ $executing ? 'Cancel' : 'Run All' }}
                    </button>
                </div>
            </div>
        </div>

        <div class="px-4 py-5 sm:p-6">
            @if($executing)
                <div class="mb-6 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
                    <div class="flex items-center">
                        <x-icon name="arrow-path" class="h-5 w-5 text-blue-500 dark:text-blue-400 animate-spin mr-3 rtl:mr-0 rtl:ml-3" />
                        <div class="flex-1">
                            <p class="font-medium text-blue-800 dark:text-blue-300">
                                Executing: {{ $currentAction }}
                            </p>
                            <p class="text-sm text-blue-700 dark:text-blue-400 mt-1">
                                Please wait while the command completes...
                            </p>
                        </div>
                        <button wire:click="$set('executing', false)" 
                                class="px-3 py-1 text-sm bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300 rounded hover:bg-red-200 dark:hover:bg-red-800">
                            Cancel
                        </button>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($actions as $action)
                    <div class="relative rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 p-4 hover:border-primary dark:hover:border-primary">
                        <div class="flex items-start justify-between">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <div class="p-2 rounded-lg {{ $this->getActionColor($action['color']) }}">
                                        <x-icon name="{{ $action['icon'] }}" class="h-5 w-5 text-white" />
                                    </div>
                                </div>
                                <div class="ml-3 rtl:ml-0 rtl:mr-3">
                                    <h4 class="text-sm font-medium text-gray-900 dark:text-white">
                                        {{ $action['label'] }}
                                    </h4>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                        {{ $action['description'] }}
                                    </p>
                                </div>
                            </div>
                            @if($action['confirm'])
                                <button wire:click="confirmAndExecute('{{ $action['id'] }}')"
                                        class="text-xs px-2 py-1 bg-primary hover:bg-primary-dark text-white rounded">
                                    Run
                                </button>
                            @else
                                <button wire:click="executeAction('{{ $action['id'] }}')"
                                        :disabled="$wire.executing"
                                        class="text-xs px-2 py-1 bg-primary hover:bg-primary-dark text-white rounded disabled:opacity-50">
                                    Run
                                </button>
                            @endif
                        </div>
                        
                        <div class="mt-3 pt-3 border-t border-gray-200 dark:border-gray-700">
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-gray-500 dark:text-gray-400">Command:</span>
                                <button wire:click="copyCommand('{{ $action['command'] }}')"
                                        class="text-xs text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300">
                                    Copy
                                </button>
                            </div>
                            <code class="mt-1 block text-xs bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-300 p-2 rounded overflow-x-auto">
                                {{ $action['command'] }}
                            </code>
                        </div>
                    </div>
                @endforeach
            </div>

            @if(count($actions) > 0)
                <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-3 sm:space-y-0">
                        <div>
                            <h4 class="text-sm font-medium text-gray-900 dark:text-white">Batch Operations</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Run multiple commands at once</p>
                        </div>
                        <div class="flex space-x-3 rtl:space-x-reverse">
                            <button wire:click="executeBatch(['clear_cache', 'clear_route', 'clear_config', 'clear_view'])"
                                    class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white text-sm rounded-lg">
                                Clear All Caches
                            </button>
                            <button wire:click="executeBatch(['optimize', 'composer_dump'])"
                                    class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white text-sm rounded-lg">
                                Optimize + Dump
                            </button>
                        </div>
                    </div>
                </div>
            @endif

            <div class="mt-8">
                <h4 class="text-sm font-medium text-gray-900 dark:text-white mb-3">Recent Executions</h4>
                @if(count($this->getCachedData('recent_executions', [])) > 0)
                    <div class="space-y-2">
                        @foreach(array_slice($this->getCachedData('recent_executions', []), 0, 5) as $execution)
                            <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-900 rounded-lg">
                                <div class="flex items-center">
                                    <x-icon name="{{ $execution['success'] ? 'check-circle' : 'x-circle' }}" 
                                            class="h-5 w-5 {{ $execution['success'] ? 'text-green-500' : 'text-red-500' }} mr-3 rtl:mr-0 rtl:ml-3" />
                                    <div>
                                        <p class="text-sm font-medium text-gray-900 dark:text-white">
                                            {{ $execution['action'] }}
                                        </p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">
                                            {{ $execution['time'] }}
                                        </p>
                                    </div>
                                </div>
                                <span class="text-xs px-2 py-1 rounded-full {{ $execution['success'] ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300' : 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300' }}">
                                    {{ $execution['success'] ? 'Success' : 'Failed' }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-6 bg-gray-50 dark:bg-gray-900 rounded-lg">
                        <x-icon name="clock" class="h-10 w-10 text-gray-400 mx-auto" />
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">No recent executions</p>
                        <p class="text-xs text-gray-400 dark:text-gray-500">Run your first command to see it here</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>