<div>
    <header class="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex-1 flex items-center">
                    <button @click="$dispatch('toggle-sidebar')" 
                            class="lg:hidden p-2 rounded-md text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                        <x-icon name="bars-3" class="h-6 w-6" />
                    </button>

                    <nav class="hidden md:flex items-center space-x-4 ml-4 rtl:ml-0 rtl:mr-4 rtl:space-x-reverse">
                        @if($breadcrumbs)
                            <ol class="flex items-center space-x-2 rtl:space-x-reverse">
                                <li>
                                    <a href="{{ route('laraops.dashboard') }}" 
                                       class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300">
                                        <x-icon name="home" class="h-5 w-5" />
                                    </a>
                                </li>
                                <li>
                                    <x-icon name="chevron-right" class="h-4 w-4 text-gray-400 rtl:rotate-180" />
                                </li>
                                <li class="text-sm text-gray-700 dark:text-gray-300">
                                    {{ $breadcrumbs }}
                                </li>
                            </ol>
                        @endif
                    </nav>

                    <div class="ml-4 md:ml-6 rtl:ml-0 rtl:mr-4 rtl:md:mr-6">
                        <h1 class="text-xl font-semibold text-gray-900 dark:text-white truncate">
                            {{ $title }}
                        </h1>
                        @if($subtitle)
                            <p class="text-sm text-gray-500 dark:text-gray-400 truncate">
                                {{ $subtitle }}
                            </p>
                        @endif
                    </div>
                </div>

                <div class="flex items-center space-x-2 rtl:space-x-reverse">
                    <div class="relative">
                        <button @click="$wire.toggleSearch()" 
                                class="p-2 rounded-lg text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                            <x-icon name="magnifying-glass" class="h-5 w-5" />
                        </button>

                        @if($showSearch)
                            <div class="absolute right-0 rtl:right-auto rtl:left-0 mt-2 w-80 bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 z-50">
                                <div class="p-3">
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 rtl:left-auto rtl:right-0 pl-3 rtl:pl-0 rtl:pr-3 flex items-center pointer-events-none">
                                            <x-icon name="magnifying-glass" class="h-5 w-5 text-gray-400" />
                                        </div>
                                        <input type="text" 
                                               wire:model.live.debounce.300ms="searchQuery"
                                               placeholder="Search commands, modules, settings..."
                                               class="w-full pl-10 rtl:pl-4 rtl:pr-10 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent">
                                    </div>

                                    @if(strlen($searchQuery) >= 2)
                                        <div class="mt-2 max-h-64 overflow-y-auto">
                                            @if($isSearching)
                                                <div class="p-4 text-center">
                                                    <x-icon name="arrow-path" class="h-6 w-6 text-gray-400 animate-spin mx-auto" />
                                                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Searching...</p>
                                                </div>
                                            @elseif(count($searchResults) > 0)
                                                <div class="space-y-1">
                                                    @foreach($searchResults as $result)
                                                        <a href="{{ $result['url'] ?? '#' }}" 
                                                           class="flex items-center p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                                                            <div class="p-2 rounded-lg {{ $result['color'] ?? 'bg-gray-100 dark:bg-gray-700' }}">
                                                                <x-icon name="{{ $result['icon'] ?? 'question-mark-circle' }}" 
                                                                        class="h-4 w-4 {{ $result['icon_color'] ?? 'text-gray-600 dark:text-gray-400' }}" />
                                                            </div>
                                                            <div class="ml-3 rtl:ml-0 rtl:mr-3 flex-1">
                                                                <p class="text-sm font-medium text-gray-900 dark:text-white">
                                                                    {{ $result['title'] }}
                                                                </p>
                                                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                                                    {{ $result['description'] ?? '' }}
                                                                </p>
                                                            </div>
                                                            <x-icon name="chevron-right" class="h-4 w-4 text-gray-400 rtl:rotate-180" />
                                                        </a>
                                                    @endforeach
                                                </div>
                                            @else
                                                <div class="p-4 text-center">
                                                    <x-icon name="magnifying-glass" class="h-6 w-6 text-gray-400 mx-auto" />
                                                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">No results found</p>
                                                    <p class="text-xs text-gray-400 dark:text-gray-500">Try different keywords</p>
                                                </div>
                                            @endif
                                        </div>
                                    @elseif(strlen($searchQuery) > 0)
                                        <div class="mt-2 p-4 text-center">
                                            <p class="text-sm text-gray-500 dark:text-gray-400">Type at least 2 characters</p>
                                        </div>
                                    @else
                                        <div class="mt-2">
                                            <p class="text-xs text-gray-500 dark:text-gray-400 mb-2">Quick suggestions:</p>
                                            <div class="flex flex-wrap gap-1">
                                                @foreach(['Clear cache', 'View logs', 'System info', 'Docker status'] as $suggestion)
                                                    <button wire:click="$set('searchQuery', '{{ $suggestion }}')"
                                                            class="px-2 py-1 text-xs bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded hover:bg-gray-200 dark:hover:bg-gray-600">
                                                        {{ $suggestion }}
                                                    </button>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" 
                                class="p-2 rounded-lg text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                            <x-icon name="user" class="h-5 w-5" />
                        </button>

                        <div x-show="open" 
                             @click.away="open = false"
                             x-transition:enter="transition duration-200"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition duration-75"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute right-0 rtl:right-auto rtl:left-0 mt-2 w-64 bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 z-50">
                            <div class="p-2">
                                <h3 class="px-3 py-2 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Quick Actions
                                </h3>
                                <div class="space-y-1">
                                    @foreach($quickActions as $action)
                                        <button wire:click="{{ $action['action'] }}"
                                                class="w-full flex items-center px-3 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                                            <x-icon name="{{ $action['icon'] }}" 
                                                    class="h-4 w-4 mr-3 rtl:mr-0 rtl:ml-3 {{ $action['color'] === 'blue' ? 'text-blue-500' : 'text-gray-500' }}" />
                                            {{ $action['label'] }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <button wire:click="toggleDarkMode" 
                            class="p-2 rounded-lg text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                        @if($darkMode)
                            <x-icon name="sun" class="h-5 w-5" />
                        @else
                            <x-icon name="moon" class="h-5 w-5" />
                        @endif
                    </button>

                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" 
                                class="p-2 rounded-lg text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                            <span class="text-sm font-medium">{{ strtoupper($locale) }}</span>
                        </button>

                        <div x-show="open" 
                             @click.away="open = false"
                             x-transition:enter="transition duration-200"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition duration-75"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute right-0 rtl:right-auto rtl:left-0 mt-2 w-32 bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 z-50">
                            <div class="p-2">
                                @foreach($availableLocales as $code => $name)
                                    <button wire:click="changeLocale('{{ $code }}')"
                                            class="w-full flex items-center justify-between px-3 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                                        <span>{{ $name }}</span>
                                        @if($locale === $code)
                                            <x-icon name="check" class="h-4 w-4 text-green-500" />
                                        @endif
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <livewire:laraops::shared.notification />

                </div>
            </div>
        </div>
    </header>

    <script>
        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                @this.toggleSearch();
            }
            
            if (e.key === 'Escape' && @this.showSearch) {
                @this.toggleSearch();
            }
        });

        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</div>