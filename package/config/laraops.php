<?php

return [

    /*
    |--------------------------------------------------------------------------
    | LaraOps DevOps Assistant Configuration
    |--------------------------------------------------------------------------
    |
    | Comprehensive configuration for the LaraOps DevOps Assistant, providing
    | development and operational tools within your Laravel application.
    |
    | Version: 1.0.0
    | Package: LaraOps
    | Author: ArshiaMohammadei - LaraPire
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Core Configuration
    |--------------------------------------------------------------------------
    |
    | Fundamental settings that control the basic behavior and accessibility
    | of the LaraOps DevOps Assistant within your application ecosystem.
    |
    */

    'version' => '1.0.0',

    'enabled' => env('LARAOPS_ENABLED', true),

    'path' => env('LARAOPS_PATH', '__laraops__'),

    /*
    |--------------------------------------------------------------------------
    | Menu Configuration
    |--------------------------------------------------------------------------
    |
    | Define the sidebar menu items for the LaraOps interface.
    | Each menu item should include:
    | • id: Unique identifier for the menu item
    | • label: Display name shown in the menu
    | • icon: WireUI icon name
    | • route: Route name to navigate to
    | • active: Whether this item is active by default (optional)
    | • badge: Badge information (optional)
    |
    */

    'menu_items' => [
        [
            'id' => 'dashboard',
            'label' => 'Dashboard',
            'icon' => 'home',
            'route' => 'laraops.dashboard',
            'active' => true,
            'badge' => null,
        ],
        [
            'id' => 'module_installer',
            'label' => 'Module Installer',
            'icon' => 'user',
            'route' => 'modules.module_installer.module-installer-component',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Middleware Configuration
    |--------------------------------------------------------------------------
    |
    | Define the middleware stack that protects the LaraOps interface.
    | The default configuration includes web middleware and a custom
    | LocalEnvironment middleware to restrict access to local environments.
    |
    | Note: It's recommended to add authentication middleware in production
    | to prevent unauthorized access to operational commands.
    |
    */

    'middleware' => [
        'web',
        \LaraOps\Http\Middleware\LocalEnvironment::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Internationalization (i18n) Settings
    |--------------------------------------------------------------------------
    |
    | Configure available locales and default language for the LaraOps interface.
    | Each locale should be defined as 'language_code' => 'Language Name'.
    | The default locale is determined by the LARAOPS_DEFAULT_LOCALE environment
    | variable with a fallback to English ('en').
    |
    */

    'locales' => [
        'en' => 'English',
    ],

    'default_locale' => env('LARAOPS_DEFAULT_LOCALE', 'en'),

    /*
    |--------------------------------------------------------------------------
    | Application Structure Configuration
    |--------------------------------------------------------------------------
    |
    | Define paths to various application directories that LaraOps will monitor
    | and interact with. This is particularly useful for module-based Laravel
    | applications or custom directory structures.
    |
    */

    'modules_path' => base_path('modules'),

    /*
    |--------------------------------------------------------------------------
    | Caching Configuration
    |--------------------------------------------------------------------------
    |
    | Control caching behavior for LaraOps operations. Caching improves
    | performance by storing frequently accessed data such as command
    | execution history and system status checks.
    |
    | • enabled: Toggle caching functionality (true/false)
    | • ttl: Time-to-live for cached items in seconds (default: 3600 = 1 hour)
    |
    */

    'cache' => [
        'enabled' => true,
        'ttl' => 3600,
    ],

    /*
    |--------------------------------------------------------------------------
    | UI/UX & Theme Configuration
    |--------------------------------------------------------------------------
    |
    | Customize the visual appearance and user experience of the LaraOps interface.
    | Supports both light and dark themes with customizable color schemes.
    |
    | • default: Initial theme on page load ('light' or 'dark')
    | • dark_mode: Allow users to toggle dark mode (true/false)
    | • colors: Primary color palette for UI components
    |
    */

    'theme' => [
        'default' => 'light',
        'dark_mode' => true,
        'colors' => [
            'primary' => '#3B82F6',
            'secondary' => '#10B981',
            'danger' => '#EF4444',
            'warning' => '#F59E0B',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Security & Command Restrictions
    |--------------------------------------------------------------------------
    |
    | Define allowed commands to prevent execution of potentially dangerous
    | operations. Commands are categorized by type (Artisan, shell) and
    | specific commands must be explicitly allowed.
    |
    | Important: This is a critical security feature. Only include commands
    | that are necessary for your DevOps workflow.
    |
    */

    'security' => [
        'allowed_commands' => [
            'artisan' => [
                'cache:clear',
                'route:list',
                'migrate:status',
                'config:clear',
                'view:clear',
                'optimize',
                'storage:link',
                'route:clear',
            ],
            'shell' => [
                'git status',
                'composer --version',
                'docker --version',
                'composer dump-autoload',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Quick Actions Configuration
    |--------------------------------------------------------------------------
    |
    | Predefined operational commands that can be executed directly from the
    | LaraOps dashboard. Each action includes metadata for UI display and
    | execution parameters.
    |
    | Structure for each action:
    | • id: Unique identifier for the action (snake_case recommended)
    | • label: Display name shown in the UI
    | • description: Brief explanation of what the action does
    | • icon: WireUI icon name (refer to WireUI documentation for available icons)
    | • color: Color identifier used for UI theming
    | • command: The actual command to execute
    | • confirm: Whether to show a confirmation dialog before execution
    |
    | Note: All commands are executed relative to the application's base path.
    |
    */

    'quick_actions' => [
        [
            'id' => 'clear_cache',
            'label' => 'Clear Cache',
            'description' => 'Clear application cache',
            'icon' => 'trash',
            'color' => 'red',
            'command' => 'php artisan cache:clear',
            'confirm' => true,
        ],
        [
            'id' => 'clear_route',
            'label' => 'Clear Route Cache',
            'description' => 'Clear route cache',
            'icon' => 'user',
            'color' => 'blue',
            'command' => 'php artisan route:clear',
            'confirm' => false,
        ],
        [
            'id' => 'optimize',
            'label' => 'Optimize',
            'description' => 'Optimize application',
            'icon' => 'bolt',
            'color' => 'yellow',
            'command' => 'php artisan optimize',
            'confirm' => true,
        ],
        [
            'id' => 'composer_dump',
            'label' => 'Composer Dump',
            'description' => 'Dump autoload files',
            'icon' => 'user',
            'color' => 'indigo',
            'command' => 'composer dump-autoload',
            'confirm' => false,
        ],
        [
            'id' => 'migrate_status',
            'label' => 'Migration Status',
            'description' => 'Check migration status',
            'icon' => 'user',
            'color' => 'pink',
            'command' => 'php artisan migrate:status',
            'confirm' => false,
        ],
        [
            'id' => 'storage_link',
            'label' => 'Storage Link',
            'description' => 'Create storage link',
            'icon' => 'user',
            'color' => 'gray',
            'command' => 'php artisan storage:link',
            'confirm' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | UI Color Mapping Configuration
    |--------------------------------------------------------------------------
    |
    | Map color identifiers to actual CSS classes for consistent theming
    | throughout the LaraOps interface. This mapping is used by the
    | getActionColor() method to resolve color names to CSS classes.
    |
    | Default mapping uses Tailwind CSS classes, but can be customized
    | to match your application's CSS framework.
    |
    | Available color keys: red, blue, green, yellow, purple, pink, indigo, gray
    |
    */

    'color_classes' => [
        'red' => 'bg-red-500',
        'blue' => 'bg-blue-500',
        'green' => 'bg-green-500',
        'yellow' => 'bg-yellow-500',
        'purple' => 'bg-purple-500',
        'pink' => 'bg-pink-500',
        'indigo' => 'bg-indigo-500',
        'gray' => 'bg-gray-500',
        'default' => 'bg-primary',
    ],

    /*
    |--------------------------------------------------------------------------
    | WireUI Icon Configuration
    |--------------------------------------------------------------------------
    |
    | Available WireUI icons that can be used in quick actions.
    | Refer to the official WireUI documentation for a complete icon list:
    | https://wireui.dev/docs/components/icons
    |
    | Commonly used icons in LaraOps:
    | • trash: Delete/clear operations
    | • route: Routing-related operations
    | • cog: Configuration operations
    | • eye: View-related operations
    | • bolt: Optimization/speed operations
    | • download: Download/dump operations
    | • database: Database operations
    | • link: Linking operations
    |
    */

    'wireui_icons' => [
        // This section documents available icons but doesn't require configuration
        // The actual icon names are specified in the quick_actions array
    ],

    /*
    |--------------------------------------------------------------------------
    | Execution History Configuration
    |--------------------------------------------------------------------------
    |
    | Settings related to tracking and displaying command execution history.
    | History is stored in Laravel's cache system with configurable retention.
    |
    | • max_recent_executions: Maximum number of executions to keep in history
    | • cache_key: The cache key used to store execution history
    | • retention_hours: How long to keep execution history (in hours)
    |
    */

    'execution_history' => [
        'max_recent_executions' => 10,
        'cache_key' => 'laraops:quick-actions:recent',
        'retention_hours' => 24,
    ],

    /*
    |--------------------------------------------------------------------------
    | Process Execution Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for command execution processes including timeouts and
    | working directory settings.
    |
    | • timeout: Maximum execution time in seconds (default: 300 = 5 minutes)
    | • working_directory: Base path for command execution
    | • environment: Environment variables to pass to processes
    |
    */

    'process' => [
        'timeout' => 300,
        'working_directory' => base_path(),
        'environment' => [
            'PATH' => env('PATH', '/usr/local/bin:/usr/bin:/bin'),
        ],
    ],

];