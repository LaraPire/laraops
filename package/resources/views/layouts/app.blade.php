<!DOCTYPE html>
<html lang="{{ session('laraops_locale', config('laraops.default_locale', 'en')) }}"
      dir="{{ in_array(session('laraops_locale', config('laraops.default_locale', 'en')), ['fa', 'ar']) ? 'rtl' : 'ltr' }}"
      class="{{ session('laraops_theme', config('laraops.theme.default', 'light')) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LaraOps') - {{ config('app.name', 'Laravel') }}</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/@wireui/wireui-icons-2.0.3/dist/index.browser.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    @livewireStyles
    @livewireScripts
    
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            DEFAULT: '{{ config('laraops.theme.colors.primary', '#3B82F6') }}',
                            dark: '{{ config('laraops.theme.colors.primary', '#2563EB') }}',
                        }
                    }
                }
            }
        }
    </script>
    
    @stack('styles')
</head>
<body class="bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-200 min-h-screen">
    <livewire:laraops::shared.sidebar />

    <main class="lg:ml-64">
        <div class=" mx-auto px-4 sm:px-6 lg:px-8 py-8">
            @yield('content')
        </div>
    </main>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const theme = localStorage.getItem('laraops-theme') || 
                         '{{ session('laraops_theme', config('laraops.theme.default', 'light')) }}';
            
            if (theme === 'dark') {
                document.documentElement.classList.add('dark');
            }

            Livewire.on('theme-changed', (data) => {
                if (data.theme === 'dark') {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
                localStorage.setItem('laraops-theme', data.theme);
            });

            Livewire.on('locale-changed', () => {
                window.location.reload();
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>