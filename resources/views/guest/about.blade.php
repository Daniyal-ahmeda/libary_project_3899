@extends('layouts.guest')

@section('content')
    <div class="py-20 relative z-10 overflow-hidden">
        <!-- Decoration blobs -->
        <div
            class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-full h-full max-w-7xl pointer-events-none">
            <div
                class="absolute top-0 right-0 w-96 h-96 bg-ocean-400/20 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob">
            </div>
            <div
                class="absolute top-0 left-0 w-96 h-96 bg-indigo-400/20 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000">
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center mb-16 max-w-3xl mx-auto">
                <h2 class="text-base text-ocean-600 dark:text-ocean-400 font-bold tracking-wider uppercase mb-2">About Us
                </h2>
                <h1 class="text-4xl md:text-5xl font-extrabold text-depth-900 dark:text-white tracking-tight mb-4">
                    A Center for <span
                        class="text-transparent bg-clip-text bg-gradient-to-r from-ocean-600 to-indigo-600 dark:from-ocean-400 dark:to-indigo-400">Knowledge</span>
                    & Learning
                </h1>
                <p class="mt-4 text-xl text-depth-600 dark:text-depth-300 leading-relaxed">
                    Our library is dedicated to providing access to information and resources to support the educational and
                    research needs of our community.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12">
                <!-- Card 1 -->
                <div
                    class="glass-card p-8 rounded-2xl border border-white/60 dark:border-white/10 shadow-lg hover:shadow-xl hover:shadow-ocean-500/10 transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-start space-x-6">
                        <div class="flex-shrink-0">
                            <div
                                class="flex items-center justify-center h-14 w-14 rounded-xl bg-gradient-to-br from-ocean-500 to-indigo-600 text-white shadow-lg shadow-ocean-500/30">
                                <svg class="h-7 w-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                                </svg>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-depth-900 dark:text-white mb-2">Global Access</h3>
                            <p class="text-base text-depth-600 dark:text-depth-300 leading-relaxed">
                                Access our digital resources from anywhere in the world. We offer a wide range of e-books,
                                journals, and databases.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div
                    class="glass-card p-8 rounded-2xl border border-white/60 dark:border-white/10 shadow-lg hover:shadow-xl hover:shadow-ocean-500/10 transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-start space-x-6">
                        <div class="flex-shrink-0">
                            <div
                                class="flex items-center justify-center h-14 w-14 rounded-xl bg-gradient-to-br from-ocean-500 to-indigo-600 text-white shadow-lg shadow-ocean-500/30">
                                <svg class="h-7 w-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                                </svg>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-depth-900 dark:text-white mb-2">Diverse Collection</h3>
                            <p class="text-base text-depth-600 dark:text-depth-300 leading-relaxed">
                                Our collection includes books, periodicals, and multimedia materials covering a wide range
                                of subjects and disciplines.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div
                    class="glass-card p-8 rounded-2xl border border-white/60 dark:border-white/10 shadow-lg hover:shadow-xl hover:shadow-ocean-500/10 transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-start space-x-6">
                        <div class="flex-shrink-0">
                            <div
                                class="flex items-center justify-center h-14 w-14 rounded-xl bg-gradient-to-br from-ocean-500 to-indigo-600 text-white shadow-lg shadow-ocean-500/30">
                                <svg class="h-7 w-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-depth-900 dark:text-white mb-2">Fast & Efficient</h3>
                            <p class="text-base text-depth-600 dark:text-depth-300 leading-relaxed">
                                Our library system is designed to be fast and efficient, making it easy for you to find and
                                borrow the materials you need.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Card 4 -->
                <div
                    class="glass-card p-8 rounded-2xl border border-white/60 dark:border-white/10 shadow-lg hover:shadow-xl hover:shadow-ocean-500/10 transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-start space-x-6">
                        <div class="flex-shrink-0">
                            <div
                                class="flex items-center justify-center h-14 w-14 rounded-xl bg-gradient-to-br from-ocean-500 to-indigo-600 text-white shadow-lg shadow-ocean-500/30">
                                <svg class="h-7 w-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                                </svg>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-depth-900 dark:text-white mb-2">Community Support</h3>
                            <p class="text-base text-depth-600 dark:text-depth-300 leading-relaxed">
                                We are committed to supporting our community through various programs and events, including
                                book clubs, workshops, and author talks.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection