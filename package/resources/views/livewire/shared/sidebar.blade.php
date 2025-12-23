<div>
    <!-- Mobile menu button -->
    <div class="lg:hidden fixed top-4 left-4 rtl:left-auto rtl:right-4 z-50">
        <button @click="$wire.toggleSidebar()"
                class="p-2 rounded-md bg-white dark:bg-gray-800 shadow-lg">
            <x-icon name="bars-3" class="h-6 w-6" />
        </button>
    </div>

    <!-- Desktop Sidebar -->
    <div class="hidden lg:flex flex-col h-screen fixed left-0 rtl:left-auto rtl:right-0 top-0 z-40 w-64 bg-white dark:bg-gray-800 shadow-xl transition-all duration-300 {{ $collapsed ? '-translate-x-full rtl:translate-x-full' : 'translate-x-0' }}">
        <!-- Logo -->
        <div class="flex items-center justify-center h-16 border-b border-gray-200 dark:border-gray-700 px-4">
            <div class="flex items-center space-x-3 rtl:space-x-reverse">
                <div class="bg-primary rounded-lg p-2">
                    <x-icon name="user" class="h-6 w-6 text-white" />
                </div>
                <div>
                    <h1 class="text-xl font-bold text-gray-900 dark:text-white">LaraOps</h1>
                    <p class="text-xs text-gray-500 dark:text-gray-400">DevOps Assistant</p>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto">
            @foreach($menuItems as $item)
                <a href="{{ route($item['route']) }}"
                   wire:click="setActiveModule('{{ $item['id'] }}')"
                   class="flex items-center px-3 py-2 rounded-lg text-sm font-medium transition-colors duration-200 {{ $item['active'] ? 'bg-primary text-white' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                    <x-icon name="{{ $item['icon'] }}" class="h-5 w-5 mr-3 rtl:mr-0 rtl:ml-3" />
                    <span class="flex-1">{{ $item['label'] }}</span>
                    @if($item['badge'])
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $item['badge'] === 'new' ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300' : 'bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300' }}">
                            {{ $item['badge'] }}
                        </span>
                    @endif
                </a>
            @endforeach
        </nav>

        <!-- Footer -->
        <div class="border-t border-gray-200 dark:border-gray-700 p-4">
            <div class="flex items-center justify-between">
                <button @click="$wire.toggleSidebar()"
                        class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                    <x-icon name="chevron-double-left" class="h-5 w-5 rtl:rotate-180" />
                </button>
                <div class="text-xs text-gray-500 dark:text-gray-400">
                    v{{ \LaraOps\Facades\LaraOps::version() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile sidebar overlay -->
    <div x-show="$wire.collapsed" 
         x-transition:enter="transition-opacity duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="lg:hidden fixed inset-0 z-30 bg-black bg-opacity-50"
         @click="$wire.toggleSidebar()">
    </div>

    <!-- Mobile sidebar -->
    <div x-show="$wire.collapsed"
         x-transition:enter="transition duration-300 transform"
         x-transition:enter-start="-translate-x-full rtl:translate-x-full"
         x-transition:enter-end="translate-x-0"
         x-transition:leave="transition duration-300 transform"
         x-transition:leave-start="translate-x-0"
         x-transition:leave-end="-translate-x-full rtl:translate-x-full"
         class="lg:hidden fixed inset-y-0 left-0 rtl:left-auto rtl:right-0 z-40 w-64 bg-white dark:bg-gray-800 shadow-xl">
        <div class="flex flex-col h-full">
            <div class="flex items-center justify-between h-16 px-4 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center space-x-3 rtl:space-x-reverse">
                    <div class="bg-primary rounded-lg p-2">
                        <x-icon name="user" class="h-6 w-6 text-white" />
                    </div>
                    <h1 class="text-xl font-bold text-gray-900 dark:text-white">LaraOps</h1>
                </div>
                <button @click="$wire.toggleSidebar()"
                        class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                    <x-icon name="x-mark" class="h-6 w-6" />
                </button>
            </div>
            
            <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto">
                @foreach($menuItems as $item)
                    <a href="{{ route($item['route']) }}"
                       wire:click="setActiveModule('{{ $item['id'] }}')"
                       class="flex items-center px-3 py-2 rounded-lg text-sm font-medium {{ $item['active'] ? 'bg-primary text-white' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <x-icon name="{{ $item['icon'] }}" class="h-5 w-5 mr-3 rtl:mr-0 rtl:ml-3" />
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>
        </div>
    </div>
</div>