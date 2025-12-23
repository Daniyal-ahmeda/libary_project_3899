<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Library Admin') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
    <script>
        // Check local storage or system preference
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark')
        } else {
            document.documentElement.classList.remove('dark')
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body x-data="{ deleteModalOpen: false, deleteAction: '', logoutModalOpen: false, sidebarOpen: false }"
    class="h-full bg-ocean-50 dark:bg-depth-950 text-depth-900 dark:text-depth-100 antialiased selection:bg-ocean-500/30 selection:text-ocean-600 dark:selection:text-ocean-300 transition-colors duration-300">

    <!-- Background Effects -->
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">
        <div
            class="absolute top-0 left-0 w-full h-full bg-gradient-to-br from-ocean-100/40 via-transparent to-transparent dark:from-ocean-900/20 dark:via-depth-950 dark:to-depth-950">
        </div>
        <div
            class="absolute top-[-20%] left-[-10%] w-[50%] h-[50%] bg-ocean-400/20 dark:bg-ocean-600/10 rounded-full blur-[120px] animate-pulse-glow">
        </div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-indigo-500/10 dark:bg-indigo-600/10 rounded-full blur-[100px] animate-pulse-glow"
            style="animation-delay: 2s;"></div>
    </div>

    <div class="relative z-10 flex h-screen overflow-hidden lg:p-4 gap-4">
        <!-- Sidebar Overlay (Mobile) -->
        <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" class="fixed inset-0 z-40 bg-depth-900/80 backdrop-blur-sm lg:hidden"
            @click="sidebarOpen = false">
        </div>

        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-50 w-72 lg:static lg:block lg:w-72 lg:rounded-2xl glass-sidebar flex flex-col transition-transform duration-300 ease-in-out border-r lg:border border-slate-200/60 dark:border-white/5">

            <div
                class="flex h-20 items-center justify-center px-6 border-b border-slate-200/60 dark:border-white/5 relative overflow-hidden">
                <!-- Logo Gradient Shine -->
                <div class="absolute inset-0 animate-shimmer pointer-events-none opacity-50 dark:opacity-20"></div>

                <div class="flex items-center gap-3 relative z-10">
                    <div
                        class="w-10 h-10 rounded-xl bg-gradient-to-br from-ocean-400 to-indigo-600 flex items-center justify-center shadow-lg shadow-ocean-500/30">
                        <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <span class="text-xl font-bold text-depth-900 dark:text-white tracking-tight">
                        Library<span class="text-ocean-600 dark:text-ocean-400">Pro</span>
                    </span>
                </div>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
                @php
                    $navItems = [
                        ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z'],
                        ['route' => 'admin.books.index', 'label' => 'Books', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
                        ['route' => 'admin.categories.index', 'label' => 'Categories', 'icon' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z'],
                        ['route' => 'admin.classifications.index', 'label' => 'Classifications', 'icon' => 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10'],
                        ['route' => 'admin.types.index', 'label' => 'Types', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01'],
                    ];
                @endphp

                @foreach($navItems as $item)
                    @php
                        $isActive = request()->routeIs($item['route'] . '*') || request()->routeIs(str_replace('.index', '', $item['route']) . '*');
                    @endphp
                    <a href="{{ route($item['route']) }}"
                        class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-300 {{ $isActive ? 'bg-ocean-500/10 dark:bg-ocean-500/20 text-ocean-700 dark:text-ocean-300 shadow-sm border border-ocean-200/50 dark:border-ocean-500/20' : 'text-depth-500 dark:text-depth-400 hover:bg-ocean-50 dark:hover:bg-white/5 hover:text-ocean-600 dark:hover:text-ocean-200 hover:translate-x-1' }}">
                        <svg class="mr-3 h-5 w-5 {{ $isActive ? 'text-ocean-600 dark:text-ocean-400' : 'text-depth-400 dark:text-depth-500 group-hover:text-ocean-500 dark:group-hover:text-ocean-300' }} transition-colors duration-200"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}" />
                        </svg>
                        {{ $item['label'] }}
                        @if($isActive)
                            <div
                                class="ml-auto w-1.5 h-1.5 rounded-full bg-ocean-500 dark:bg-ocean-400 shadow-[0_0_8px_rgba(14,165,233,0.5)]">
                            </div>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="p-4 border-t border-slate-200/60 dark:border-white/5">
                <button @click="logoutModalOpen = true"
                    class="flex items-center gap-3 px-4 py-3 w-full rounded-xl bg-slate-50 dark:bg-white/5 hover:bg-red-50 dark:hover:bg-red-900/20 border border-slate-200 dark:border-white/5 transition-all duration-200 group">
                    <div
                        class="h-9 w-9 rounded-full bg-gradient-to-tr from-ocean-500 to-indigo-600 flex items-center justify-center text-white font-bold text-sm shadow-md">
                        A
                    </div>
                    <div class="flex-1 min-w-0 text-left">
                        <p
                            class="text-sm font-semibold text-depth-900 dark:text-white truncate group-hover:text-red-700 dark:group-hover:text-red-300 transition-colors">
                            Admin User</p>
                        <p class="text-xs text-depth-500 dark:text-depth-400 truncate">Sign out</p>
                    </div>
                    <svg class="w-5 h-5 text-depth-400 group-hover:text-red-500 transition-colors" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </button>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <div
            class="flex flex-1 flex-col overflow-hidden lg:rounded-2xl glass border border-slate-200/60 dark:border-white/5 shadow-2xl relative">
            <!-- Header -->
            <header class="flex h-16 flex-shrink-0 items-center justify-between px-6 glass-header z-20">
                <div class="flex items-center gap-4">
                    <button type="button" @click="sidebarOpen = true"
                        class="lg:hidden text-depth-500 hover:text-ocean-600 transition-colors">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <h1 class="text-xl font-bold text-depth-900 dark:text-white animate-fade-in-up">
                        @yield('header', 'Dashboard')
                    </h1>
                </div>

                <div class="flex items-center gap-4">
                    <!-- Theme Toggle -->
                    <button type="button" onclick="toggleTheme()"
                        class="rounded-full p-2 text-depth-500 dark:text-depth-400 hover:text-ocean-600 dark:hover:text-ocean-300 hover:bg-ocean-50 dark:hover:bg-white/5 transition-all duration-300">
                        <svg class="h-5 w-5 hidden dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <svg class="h-5 w-5 block dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                    </button>

                    <form id="logout-form" method="POST" action="{{ route('admin.logout') }}" class="hidden">
                        @csrf
                    </form>
                </div>
            </header>

            <!-- Main Content Area -->
            <main
                class="flex-1 overflow-y-auto p-6 md:p-8 scrollbar-thin scrollbar-thumb-ocean-200 dark:scrollbar-thumb-white/10 scrollbar-track-transparent">
                <div class="mx-auto w-full max-w-7xl animate-fade-in-up" style="animation-delay: 0.1s;">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <!-- Modals (Re-using provided logic with improved styling) -->
    <!-- Delete Modal -->
    <div x-show="deleteModalOpen" style="display: none;" class="relative z-50">
        <div x-show="deleteModalOpen" x-transition.opacity.duration.300ms
            class="fixed inset-0 bg-depth-950/60 backdrop-blur-sm"></div>
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-center justify-center p-4 text-center">
                <div x-show="deleteModalOpen" x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95" @click.away="deleteModalOpen = false"
                    class="relative transform overflow-hidden rounded-2xl glass-card text-left transition-all sm:w-full sm:max-w-lg">
                    <div class="px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div
                                class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 dark:bg-red-500/10 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-lg font-semibold leading-6 text-depth-900 dark:text-white">Delete Item
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-depth-500 dark:text-depth-400">Are you sure you want to
                                        delete this item? This action cannot be undone.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50/50 dark:bg-white/5 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                        <form :action="deleteAction" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="inline-flex w-full justify-center rounded-xl bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto transition-colors">Delete</button>
                        </form>
                        <button type="button" @click="deleteModalOpen = false"
                            class="mt-3 inline-flex w-full justify-center rounded-xl bg-white dark:bg-transparent border border-slate-300 dark:border-white/10 px-3 py-2 text-sm font-semibold text-depth-900 dark:text-depth-300 hover:bg-slate-50 dark:hover:bg-white/5 sm:mt-0 sm:w-auto transition-colors">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Logout Modal -->
    <div x-show="logoutModalOpen" style="display: none;" class="relative z-50">
        <div x-show="logoutModalOpen" x-transition.opacity.duration.300ms
            class="fixed inset-0 bg-depth-950/60 backdrop-blur-sm"></div>
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-center justify-center p-4 text-center">
                <div x-show="logoutModalOpen" x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95" @click.away="logoutModalOpen = false"
                    class="relative transform overflow-hidden rounded-2xl glass-card text-left transition-all sm:w-full sm:max-w-lg">
                    <div class="px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div
                                class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-ocean-100 dark:bg-ocean-500/10 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-ocean-600 dark:text-ocean-400" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-lg font-semibold leading-6 text-depth-900 dark:text-white">Sign Out</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-depth-500 dark:text-depth-400">Are you sure you want to sign
                                        out?</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50/50 dark:bg-white/5 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                        <button type="button" onclick="document.getElementById('logout-form').submit()"
                            class="inline-flex w-full justify-center rounded-xl bg-ocean-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-ocean-500 sm:ml-3 sm:w-auto transition-colors">Sign
                            Out</button>
                        <button type="button" @click="logoutModalOpen = false"
                            class="mt-3 inline-flex w-full justify-center rounded-xl bg-white dark:bg-transparent border border-slate-300 dark:border-white/10 px-3 py-2 text-sm font-semibold text-depth-900 dark:text-depth-300 hover:bg-slate-50 dark:hover:bg-white/5 sm:mt-0 sm:w-auto transition-colors">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div x-data="{
        show: false,
        message: '',
        type: 'success',
        init() {
            @if(session('success'))
                this.showToast('{{ session('success') }}', 'success');
            @endif
            @if($errors->any())
                this.showToast('Please check the form for errors.', 'error');
            @endif
        },
        showToast(message, type) {
            this.message = message;
            this.type = type;
            this.show = true;
            setTimeout(() => {
                this.show = false;
            }, 3000);
        }
    }" class="fixed top-4 right-4 z-[60] flex flex-col gap-2">
        <div x-show="show" x-transition:enter="transform ease-out duration-300 transition"
            x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
            x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
            x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" :class="{
                'bg-green-500': type === 'success',
                'bg-red-500': type === 'error'
            }"
            class="max-w-sm w-full shadow-lg rounded-xl pointer-events-auto ring-1 ring-black ring-opacity-5 overflow-hidden">
            <div class="p-4">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <template x-if="type === 'success'">
                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                        </template>
                        <template x-if="type === 'error'">
                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </template>
                    </div>
                    <div class="ml-3 w-0 flex-1 pt-0.5">
                        <p x-text="message" class="text-sm font-medium text-white"></p>
                    </div>
                    <div class="ml-4 flex-shrink-0 flex">
                        <button @click="show = false"
                            class="bg-transparent rounded-md inline-flex text-white hover:text-gray-200 focus:outline-none">
                            <span class="sr-only">Close</span>
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                    clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleTheme() {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark')
                localStorage.theme = 'light'
            } else {
                document.documentElement.classList.add('dark')
                localStorage.theme = 'dark'
            }
        }
    </script>
</body>

</html>