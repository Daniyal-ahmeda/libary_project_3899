<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-depth-900 bg-ocean-50 dark:bg-depth-900 dark:text-white transition-colors duration-300">
    <div class="min-h-screen flex flex-col relative overflow-hidden">
        <!-- Background Elements -->
        <div class="fixed inset-0 z-0 pointer-events-none">
            <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] rounded-full bg-ocean-400/20 blur-[100px] animate-float" style="animation-duration: 15s;"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] rounded-full bg-indigo-500/10 blur-[100px] animate-float" style="animation-duration: 20s; animation-delay: 2s;"></div>
        </div>

        <nav class="relative z-50 glass-header border-b border-white/20 dark:border-white/5 sticky top-0">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <!-- Logo -->
                        <div class="shrink-0 flex items-center group">
                            <a href="{{ route('home') }}" class="text-2xl font-bold bg-gradient-to-r from-ocean-600 to-indigo-600 dark:from-ocean-400 dark:to-indigo-400 bg-clip-text text-transparent group-hover:scale-105 transition-transform duration-300">
                                LibraryPro
                            </a>
                        </div>

                        <!-- Navigation Links -->
                        <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                            @foreach([
                                ['route' => 'home', 'label' => 'Home'],
                                ['route' => 'about', 'label' => 'About'],
                                ['route' => 'contact', 'label' => 'Contact'],
                                ['route' => 'user.home', 'label' => 'Books'],
                                // ['route' => 'user.cart.index', 'label' => 'Cart'],
                            ] as $link)
                            <a href="{{ route($link['route']) }}" 
                               class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-300 ease-in-out {{ request()->routeIs($link['route']) ? 'border-ocean-500 text-depth-900 dark:text-white' : 'border-transparent text-depth-600 dark:text-depth-400 hover:text-ocean-600 dark:hover:text-ocean-300 hover:border-ocean-300' }}">
                                {{ $link['label'] }}
                            </a>
                            @endforeach
                            <a href="{{ route('user.cart.index') }}" 
                               class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-300 ease-in-out {{ request()->routeIs('user.cart.index') ? 'border-ocean-500 text-depth-900 dark:text-white' : 'border-transparent text-depth-600 dark:text-depth-400 hover:text-ocean-600 dark:hover:text-ocean-300 hover:border-ocean-300' }}">
                                Cart
                            </a>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        @auth
                            <div class="flex items-center text-sm font-medium text-depth-600 dark:text-depth-300">
                                <span class="mr-3 px-3 py-1 rounded-full bg-ocean-100 dark:bg-white/5 border border-ocean-200 dark:border-white/10">{{ Auth::user()->name }}</span>
                                <form method="POST" action="{{ route('logout') }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-ocean-600 dark:text-ocean-400 hover:text-ocean-800 dark:hover:text-ocean-200 transition-colors">
                                        Log Out
                                    </button>
                                </form>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-medium text-depth-600 dark:text-depth-400 hover:text-ocean-600 dark:hover:text-ocean-300 transition-colors">Log in</a>
                            <a href="{{ route('register') }}" class="ml-4 px-4 py-2 rounded-lg bg-ocean-600 hover:bg-ocean-700 text-white text-sm font-medium shadow-lg shadow-ocean-500/30 transition-all hover:scale-105">Register</a>
                        @endauth
                        <div class="w-px h-6 bg-depth-200 dark:bg-white/10 mx-2"></div>
                        <a href="{{ route('admin.login') }}" class="text-sm text-depth-500 dark:text-depth-500 hover:text-depth-800 dark:hover:text-depth-300 transition-colors">Admin</a>
                    </div>
                </div>
            </div>
        </nav>

        <main class="flex-grow relative z-10">
            @yield('content')
        </main>

        <footer class="glass-card mt-auto border-t border-white/20 dark:border-white/5">
            <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
                <p class="text-center text-sm text-depth-500 dark:text-depth-400">
                    &copy; {{ date('Y') }} Library Management System. Crafted with <span class="text-ocean-500">♥</span> for readers.
                </p>
            </div>
        </footer>
    </div>
</body>
</html>
