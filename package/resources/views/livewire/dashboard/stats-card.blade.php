<div>
    @if($loading)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach(range(1, 4) as $i)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 animate-pulse">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-gray-200 dark:bg-gray-700 rounded-lg"></div>
                        <div class="ml-4 rtl:ml-0 rtl:mr-4 flex-1">
                            <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-1/4 mb-2"></div>
                            <div class="h-6 bg-gray-200 dark:bg-gray-700 rounded w-1/2"></div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($stats as $key => $stat)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 hover:shadow-md transition-shadow duration-200">
                    <div class="flex items-center">
                        <div class="{{ $stat['bg_color'] }} rounded-lg p-3">
                            <x-icon name="{{ $stat['icon'] }}" class="h-6 w-6 {{ $stat['color'] }}" />
                        </div>
                        <div class="ml-4 rtl:ml-0 rtl:mr-4">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                {{ $stat['label'] }}
                            </p>
                            <p class="text-xl font-semibold text-gray-900 dark:text-white">
                                {{ $stat['value'] }}
                            </p>
                        </div>
                        @if(isset($stat['trend']))
                            <div class="ml-auto rtl:ml-0 rtl:mr-auto">
                                @if($stat['trend'] === 'up')
                                    <x-icon name="arrow-trending-up" class="h-5 w-5 text-green-500" />
                                @elseif($stat['trend'] === 'down')
                                    <x-icon name="arrow-trending-down" class="h-5 w-5 text-red-500" />
                                @else
                                    <x-icon name="minus" class="h-5 w-5 text-gray-500" />
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
    
    @if($autoRefresh)
        <div class="mt-4 text-right rtl:text-left">
            <span class="text-xs text-gray-500 dark:text-gray-400">
                Auto-refresh in <span x-data="{ count: {{ $refreshInterval }} }" x-text="count" x-init="setInterval(() => { if(count > 1) count--; else count = {{ $refreshInterval }} }, 1000)"></span>s
            </span>
            <button wire:click="toggleAutoRefresh" class="ml-2 rtl:ml-0 rtl:mr-2 text-xs text-blue-500 hover:text-blue-700">
                Disable
            </button>
        </div>
    @endif
</div>