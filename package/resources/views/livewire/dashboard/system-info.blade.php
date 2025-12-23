<div>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white">
                        System Information
                    </h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Laravel application and server details
                    </p>
                </div>
                <div class="flex items-center space-x-3 rtl:space-x-reverse">
                    <button wire:click="loadSystemInfo" 
                            class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                        <x-icon name="arrow-path" class="h-4 w-4 mr-2 rtl:mr-0 rtl:ml-2" />
                        Refresh
                    </button>
                    <button onclick="window.print()" 
                            class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                        <x-icon name="printer" class="h-4 w-4 mr-2 rtl:mr-0 rtl:ml-2" />
                        Print
                    </button>
                    <button wire:click="exportAsJson" 
                            class="inline-flex items-center px-3 py-2 border border-transparent rounded text-sm font-medium text-white bg-primary hover:bg-primary-dark">
                        <x-icon name="arrow-down-tray" class="h-4 w-4 mr-2 rtl:mr-0 rtl:ml-2" />
                        Export
                    </button>
                </div>
            </div>
        </div>

        <div class="px-4 py-5 sm:p-6">
            <div class="border-b border-gray-200 dark:border-gray-700 mb-6">
                <nav class="-mb-px flex space-x-8 rtl:space-x-reverse">
                    <button wire:click="$set('activeTab', 'overview')"
                            class="py-2 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'overview' ? 'border-primary text-primary' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-600' }}">
                        Overview
                    </button>
                    <button wire:click="$set('activeTab', 'php')"
                            class="py-2 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'php' ? 'border-primary text-primary' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-600' }}">
                        PHP Info
                    </button>
                    <button wire:click="$set('activeTab', 'server')"
                            class="py-2 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'server' ? 'border-primary text-primary' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-600' }}">
                        Server
                    </button>
                    <button wire:click="$set('activeTab', 'database')"
                            class="py-2 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'database' ? 'border-primary text-primary' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-600' }}">
                        Database
                    </button>
                </nav>
            </div>

            @if($activeTab === 'overview')
                <div class="space-y-6">
                    <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4">
                        <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-4 flex items-center">
                            <x-icon name="sparkles" class="h-5 w-5 text-yellow-500 mr-2 rtl:mr-0 rtl:ml-2" />
                            Laravel Information
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Laravel Version</span>
                                    <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $systemInfo['laravel_version'] ?? 'N/A' }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Application Name</span>
                                    <span class="text-sm font-medium text-gray-900 dark:text-white">{{ config('app.name') }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Environment</span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ app()->environment('production') ? 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300' : 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300' }}">
                                        {{ $systemInfo['environment'] ?? 'N/A' }}
                                    </span>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Debug Mode</span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ config('app.debug') ? 'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300' : 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300' }}">
                                        {{ config('app.debug') ? 'Enabled' : 'Disabled' }}
                                    </span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Timezone</span>
                                    <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $systemInfo['timezone'] ?? 'UTC' }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Locale</span>
                                    <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $systemInfo['locale'] ?? 'en' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4">
                        <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-4 flex items-center">
                            <x-icon name="code-bracket" class="h-5 w-5 text-blue-500 mr-2 rtl:mr-0 rtl:ml-2" />
                            PHP Information
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">PHP Version</span>
                                    <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $systemInfo['php_version'] ?? 'N/A' }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Memory Limit</span>
                                    <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $phpInfo['memory_limit'] ?? 'N/A' }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Max Execution Time</span>
                                    <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $phpInfo['max_execution_time'] ?? 'N/A' }}s</span>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Upload Max Filesize</span>
                                    <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $phpInfo['upload_max_filesize'] ?? 'N/A' }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Post Max Size</span>
                                    <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $phpInfo['post_max_size'] ?? 'N/A' }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Extensions Loaded</span>
                                    <span class="text-sm font-medium text-gray-900 dark:text-white">{{ count($phpInfo['extensions'] ?? []) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4">
                        <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-4 flex items-center">
                            <x-icon name="server" class="h-5 w-5 text-green-500 mr-2 rtl:mr-0 rtl:ml-2" />
                            Server Information
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($serverInfo as $key => $value)
                                @if(!is_array($value))
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-gray-600 dark:text-gray-400">{{ ucwords(str_replace('_', ' ', $key)) }}</span>
                                        <span class="text-sm font-medium text-gray-900 dark:text-white truncate max-w-[200px]">{{ $value }}</span>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4">
                        <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-4 flex items-center">
                            <x-icon name="user" class="h-5 w-5 text-purple-500 mr-2 rtl:mr-0 rtl:ml-2" />
                            LaraOps Information
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">LaraOps Version</span>
                                    <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $systemInfo['laraops_version'] ?? '1.0.0' }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Active Modules</span>
                                    <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $systemInfo['modules_count'] ?? 0 }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Available Services</span>
                                    <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $systemInfo['services_count'] ?? 0 }}</span>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Booted Modules</span>
                                    <span class="text-sm font-medium text-gray-900 dark:text-white">{{ count($systemInfo['booted_modules'] ?? []) }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Path</span>
                                    <span class="text-sm font-medium text-gray-900 dark:text-white">/{{ config('laraops.path', '__laraops__') }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Default Locale</span>
                                    <span class="text-sm font-medium text-gray-900 dark:text-white">{{ config('laraops.default_locale', 'en') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if($activeTab === 'php')
                <div class="space-y-6">
                    <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="text-lg font-medium text-gray-900 dark:text-white flex items-center">
                                <x-icon name="puzzle-piece" class="h-5 w-5 text-blue-500 mr-2 rtl:mr-0 rtl:ml-2" />
                                PHP Extensions ({{ count($phpInfo['extensions'] ?? []) }})
                            </h4>
                            <div class="flex items-center space-x-2 rtl:space-x-reverse">
                                <input type="text" 
                                       wire:model.live.debounce.300ms="extensionFilter"
                                       placeholder="Filter extensions..."
                                       class="px-3 py-1 border border-gray-300 dark:border-gray-600 rounded text-sm bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                                <button wire:click="toggleExtensionList"
                                        class="px-3 py-1 text-sm border border-gray-300 dark:border-gray-600 rounded">
                                    {{ $showAllExtensions ? 'Show Less' : 'Show All' }}
                                </button>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-2">
                            @foreach(($showAllExtensions ? $phpInfo['extensions'] : array_slice($phpInfo['extensions'] ?? [], 0, 24)) as $extension)
                                @if(empty($extensionFilter) || stripos($extension, $extensionFilter) !== false)
                                    <div class="p-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded text-center">
                                        <span class="text-xs font-medium text-gray-900 dark:text-white">{{ $extension }}</span>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                        
                        @if(!$showAllExtensions && count($phpInfo['extensions'] ?? []) > 24)
                            <div class="mt-4 text-center">
                                <button wire:click="$set('showAllExtensions', true)"
                                        class="text-sm text-primary hover:text-primary-dark">
                                    Show all {{ count($phpInfo['extensions'] ?? []) }} extensions...
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            @if($activeTab === 'server')
                <div class="space-y-6">
                    <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4">
                        <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-4 flex items-center">
                            <x-icon name="computer-desktop" class="h-5 w-5 text-green-500 mr-2 rtl:mr-0 rtl:ml-2" />
                            Server Details
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($serverInfo as $key => $value)
                                @if(!is_array($value))
                                    <div class="flex flex-col">
                                        <span class="text-xs text-gray-500 dark:text-gray-400 mb-1">{{ ucwords(str_replace('_', ' ', $key)) }}</span>
                                        <span class="text-sm font-medium text-gray-900 dark:text-white bg-gray-100 dark:bg-gray-800 p-2 rounded truncate">{{ $value }}</span>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            @if($activeTab === 'database')
                <div class="space-y-6">
                    <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4">
                        <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-4 flex items-center">
                            <x-icon name="user" class="h-5 w-5 text-yellow-500 mr-2 rtl:mr-0 rtl:ml-2" />
                            Database Connection
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($this->getDatabaseInfo() as $key => $value)
                                <div class="flex flex-col">
                                    <span class="text-xs text-gray-500 dark:text-gray-400 mb-1">{{ ucwords(str_replace('_', ' ', $key)) }}</span>
                                    <span class="text-sm font-medium text-gray-900 dark:text-white bg-gray-100 dark:bg-gray-800 p-2 rounded">
                                        @if(in_array($key, ['password']) && !empty($value))
                                            ••••••••
                                        @else
                                            {{ $value ?? 'N/A' }}
                                        @endif
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4">
                        <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-4 flex items-center">
                            <x-icon name="chart-bar" class="h-5 w-5 text-green-500 mr-2 rtl:mr-0 rtl:ml-2" />
                            Database Statistics
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div class="text-center p-4 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
                                <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $this->getTableCount() }}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">Tables</div>
                            </div>
                            <div class="text-center p-4 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
                                <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $this->getMigrationStatus()['pending'] ?? 0 }}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">Pending Migrations</div>
                            </div>
                            <div class="text-center p-4 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
                                <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $this->getMigrationStatus()['ran'] ?? 0 }}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">Ran Migrations</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                <button wire:click="copyAllInfo"
                        class="w-full px-4 py-3 bg-gray-800 dark:bg-gray-700 hover:bg-gray-900 dark:hover:bg-gray-600 text-white rounded flex items-center justify-center">
                    <x-icon name="clipboard-document" class="h-5 w-5 mr-2 rtl:mr-0 rtl:ml-2" />
                    Copy All System Information to Clipboard
                </button>
            </div>
        </div>
    </div>
</div>