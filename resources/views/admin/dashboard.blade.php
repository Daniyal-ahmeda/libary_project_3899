@extends('layouts.app')

@section('header', 'Dashboard')

@section('content')
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-8">
        <!-- Total Books -->
        <div class="glass-card rounded-2xl p-6 relative overflow-hidden group">
            <div
                class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-ocean-500/10 rounded-full blur-xl group-hover:bg-ocean-500/20 transition-all duration-500">
            </div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-depth-500 dark:text-depth-400 text-sm font-semibold uppercase tracking-wider">Total
                        Books</h3>
                    <div
                        class="p-2 bg-gradient-to-br from-ocean-100 to-ocean-200 dark:from-ocean-900/40 dark:to-ocean-800/40 rounded-lg text-ocean-600 dark:text-ocean-400 shadow-sm">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                </div>
                <div class="flex items-baseline">
                    <p class="text-3xl font-bold text-depth-900 dark:text-white">{{ $stats['books'] }}</p>
                    <span
                        class="ml-2 text-sm text-emerald-500 flex items-center font-medium bg-emerald-50 dark:bg-emerald-500/10 px-2 py-0.5 rounded-full">
                        <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                        +12%
                    </span>
                </div>
            </div>
        </div>

        <!-- Categories -->
        <div class="glass-card rounded-2xl p-6 relative overflow-hidden group" style="animation-delay: 0.1s;">
            <div
                class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-indigo-500/10 rounded-full blur-xl group-hover:bg-indigo-500/20 transition-all duration-500">
            </div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-depth-500 dark:text-depth-400 text-sm font-semibold uppercase tracking-wider">Categories
                    </h3>
                    <div
                        class="p-2 bg-gradient-to-br from-indigo-100 to-indigo-200 dark:from-indigo-900/40 dark:to-indigo-800/40 rounded-lg text-indigo-600 dark:text-indigo-400 shadow-sm">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                    </div>
                </div>
                <div class="flex items-baseline">
                    <p class="text-3xl font-bold text-depth-900 dark:text-white">{{ $stats['categories'] }}</p>
                    <span
                        class="ml-2 text-sm text-emerald-500 flex items-center font-medium bg-emerald-50 dark:bg-emerald-500/10 px-2 py-0.5 rounded-full">
                        <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                        +5%
                    </span>
                </div>
            </div>
        </div>

        <!-- Classifications -->
        <div class="glass-card rounded-2xl p-6 relative overflow-hidden group" style="animation-delay: 0.2s;">
            <div
                class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-cyan-500/10 rounded-full blur-xl group-hover:bg-cyan-500/20 transition-all duration-500">
            </div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-depth-500 dark:text-depth-400 text-sm font-semibold uppercase tracking-wider">
                        Classifications</h3>
                    <div
                        class="p-2 bg-gradient-to-br from-cyan-100 to-cyan-200 dark:from-cyan-900/40 dark:to-cyan-800/40 rounded-lg text-cyan-600 dark:text-cyan-400 shadow-sm">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                </div>
                <div class="flex items-baseline">
                    <p class="text-3xl font-bold text-depth-900 dark:text-white">{{ $stats['classifications'] }}</p>
                    <span
                        class="ml-2 text-sm text-cyan-600 dark:text-cyan-400 font-medium bg-cyan-50 dark:bg-cyan-500/10 px-2 py-0.5 rounded-full">Active</span>
                </div>
            </div>
        </div>

        <!-- Types -->
        <div class="glass-card rounded-2xl p-6 relative overflow-hidden group" style="animation-delay: 0.3s;">
            <div
                class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-teal-500/10 rounded-full blur-xl group-hover:bg-teal-500/20 transition-all duration-500">
            </div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-depth-500 dark:text-depth-400 text-sm font-semibold uppercase tracking-wider">Types</h3>
                    <div
                        class="p-2 bg-gradient-to-br from-teal-100 to-teal-200 dark:from-teal-900/40 dark:to-teal-800/40 rounded-lg text-teal-600 dark:text-teal-400 shadow-sm">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                    </div>
                </div>
                <div class="flex items-baseline">
                    <p class="text-3xl font-bold text-depth-900 dark:text-white">{{ $stats['types'] }}</p>
                    <span
                        class="ml-2 text-sm text-teal-600 dark:text-teal-400 font-medium bg-teal-50 dark:bg-teal-500/10 px-2 py-0.5 rounded-full">Defined</span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <!-- Left Column: Recent Activity -->
        <div class="lg:col-span-2">
            <div class="glass-card rounded-2xl p-6 animate-fade-in-up" style="animation-delay: 0.4s;">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold text-depth-900 dark:text-white flex items-center gap-2">
                        <span class="w-1.5 h-6 bg-ocean-500 rounded-full"></span>
                        Recent Activity
                    </h3>
                    <button
                        class="text-sm font-medium text-ocean-600 dark:text-ocean-400 hover:text-ocean-700 dark:hover:text-ocean-300 transition-colors">View
                        All</button>
                </div>
                <div class="space-y-4">
                    @for($i = 0; $i < 3; $i++)
                        <div
                            class="flex items-center gap-4 p-4 rounded-xl bg-slate-50/50 dark:bg-white/5 hover:bg-ocean-50 dark:hover:bg-ocean-900/10 transition-colors group border border-transparent hover:border-ocean-100 dark:hover:border-ocean-500/10">
                            <div
                                class="w-10 h-10 rounded-full bg-ocean-100 dark:bg-ocean-500/20 flex items-center justify-center text-ocean-600 dark:text-ocean-400 group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-depth-900 dark:text-white">New book added</p>
                                <p class="text-xs text-depth-500 dark:text-depth-400">The Great Gatsby</p>
                            </div>
                            <span
                                class="text-xs font-medium text-depth-400 dark:text-depth-500 bg-white/50 dark:bg-black/20 px-2 py-1 rounded-lg">2m
                                ago</span>
                        </div>
                    @endfor
                </div>
            </div>
        </div>

        <!-- Right Column: Quick Actions -->
        <div class="space-y-8">
            <div class="glass-card rounded-2xl p-6 animate-fade-in-up" style="animation-delay: 0.5s;">
                <h3 class="text-lg font-bold text-depth-900 dark:text-white mb-6 flex items-center gap-2">
                    <span class="w-1.5 h-6 bg-indigo-500 rounded-full"></span>
                    Quick Actions
                </h3>
                <div class="grid grid-cols-1 gap-4">
                    <a href="{{ route('admin.books.create') }}"
                        class="group flex items-center p-4 rounded-xl bg-slate-50/80 dark:bg-white/5 hover:bg-ocean-500 hover:text-white transition-all duration-300 border border-slate-200/50 dark:border-white/5 hover:border-ocean-500 shadow-sm hover:shadow-lg hover:shadow-ocean-500/20">
                        <div
                            class="p-3 rounded-lg bg-white dark:bg-white/10 text-ocean-600 dark:text-ocean-400 group-hover:bg-white/20 group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-bold text-depth-900 dark:text-white group-hover:text-white">Add New Book
                            </p>
                            <p class="text-xs text-depth-500 dark:text-depth-400 group-hover:text-ocean-100">Create a new
                                book entry</p>
                        </div>
                    </a>

                    <a href="{{ route('admin.categories.create') }}"
                        class="group flex items-center p-4 rounded-xl bg-slate-50/80 dark:bg-white/5 hover:bg-indigo-500 hover:text-white transition-all duration-300 border border-slate-200/50 dark:border-white/5 hover:border-indigo-500 shadow-sm hover:shadow-lg hover:shadow-indigo-500/20">
                        <div
                            class="p-3 rounded-lg bg-white dark:bg-white/10 text-indigo-600 dark:text-indigo-400 group-hover:bg-white/20 group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-bold text-depth-900 dark:text-white group-hover:text-white">Add Category
                            </p>
                            <p class="text-xs text-depth-500 dark:text-depth-400 group-hover:text-indigo-100">Create new
                                category</p>
                        </div>
                    </a>

                    <a href="{{ route('admin.types.create') }}"
                        class="group flex items-center p-4 rounded-xl bg-slate-50/80 dark:bg-white/5 hover:bg-teal-500 hover:text-white transition-all duration-300 border border-slate-200/50 dark:border-white/5 hover:border-teal-500 shadow-sm hover:shadow-lg hover:shadow-teal-500/20">
                        <div
                            class="p-3 rounded-lg bg-white dark:bg-white/10 text-teal-600 dark:text-teal-400 group-hover:bg-white/20 group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-bold text-depth-900 dark:text-white group-hover:text-white">Add Type</p>
                            <p class="text-xs text-depth-500 dark:text-depth-400 group-hover:text-teal-100">Define new book
                                type</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Section: Top Authors -->
    <div class="glass-card rounded-2xl p-6 animate-fade-in-up" style="animation-delay: 0.6s;">
        <h3 class="text-lg font-bold text-depth-900 dark:text-white mb-6 flex items-center gap-2">
            <span class="w-1.5 h-6 bg-cyan-500 rounded-full"></span>
            Top Authors
        </h3>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="border-b border-slate-200/60 dark:border-white/5">
                        <th
                            class="text-left py-4 px-4 text-xs font-semibold text-depth-500 dark:text-depth-400 uppercase tracking-wider">
                            Author</th>
                        <th
                            class="text-right py-4 px-4 text-xs font-semibold text-depth-500 dark:text-depth-400 uppercase tracking-wider">
                            Books Count</th>
                        <th
                            class="text-right py-4 px-4 text-xs font-semibold text-depth-500 dark:text-depth-400 uppercase tracking-wider">
                            Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/60 dark:divide-white/5">
                    @foreach($topAuthors as $author)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-white/5 transition-colors">
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-9 h-9 rounded-full bg-gradient-to-tr from-ocean-100 to-indigo-100 dark:from-ocean-500/20 dark:to-indigo-500/20 flex items-center justify-center text-ocean-700 dark:text-ocean-300 font-bold text-sm shadow-sm border border-white/20">
                                        {{ substr($author->author, 0, 1) }}
                                    </div>
                                    <span
                                        class="text-sm font-semibold text-depth-900 dark:text-white">{{ $author->author }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-4 text-right">
                                <span class="text-sm font-medium text-depth-600 dark:text-depth-400">{{ $author->books_count }}
                                    Books</span>
                            </td>
                            <td class="py-4 px-4 text-right">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/10">
                                    Active
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection