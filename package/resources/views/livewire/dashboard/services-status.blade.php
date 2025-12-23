<div>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white">
                        Services Status
                    </h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Check the status of your development services
                    </p>
                </div>
                <div class="flex items-center space-x-2 rtl:space-x-reverse">
                    <button wire:click="checkServices" 
                            class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                        <x-icon name="arrow-path" class="h-4 w-4 mr-2 rtl:mr-0 rtl:ml-2" />
                        Refresh
                    </button>
                    <button wire:click="toggleDetails" 
                            class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                        <x-icon name="{{ $showDetails ? 'eye-slash' : 'eye' }}" class="h-4 w-4 mr-2 rtl:mr-0 rtl:ml-2" />
                        {{ $showDetails ? 'Hide Details' : 'Show Details' }}
                    </button>
                </div>
            </div>
        </div>

        <div class="px-4 py-5 sm:p-6">
            @if($loading)
                <div class="space-y-4">
                    @foreach(range(1, 6) as $i)
                        <div class="animate-pulse">
                            <div class="h-12 bg-gray-200 dark:bg-gray-700 rounded"></div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="space-y-4">
                    @foreach($services as $key => $service)
                        <div class="flex items-center justify-between p-4 rounded-lg border {{ $service['available'] ? 'border-green-200 dark:border-green-800 bg-green-50 dark:bg-green-900/20' : 'border-red-200 dark:border-red-800 bg-red-50 dark:bg-red-900/20' }}">
                            <div class="flex items-center space-x-4 rtl:space-x-reverse">
                                <div class="{{ $service['available'] ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                    <x-icon name="{{ $service['icon'] }}" class="h-8 w-8" />
                                </div>
                                <div>
                                    <h4 class="text-sm font-semibold text-gray-900 dark:text-white">
                                        {{ $service['name'] }}
                                    </h4>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ $service['description'] }}
                                    </p>
                                    @if($showDetails)
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                            Version: {{ $service['version'] }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                            <div class="flex items-center space-x-3 rtl:space-x-reverse">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $service['available'] ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300' : 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300' }}">
                                    {{ $service['available'] ? 'Available' : 'Unavailable' }}
                                </span>
                                @if($service['available'] && in_array($key, ['docker', 'redis', 'mysql']))
                                    <button wire:click="restartService('{{ $key }}')"
                                            class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300">
                                        Restart
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>