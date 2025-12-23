@extends('layouts.guest')

@section('content')
    <style>
        @keyframes float {
            0% {
                transform: translateY(0px) rotate(0deg);
            }

            50% {
                transform: translateY(-20px) rotate(2deg);
            }

            100% {
                transform: translateY(0px) rotate(0deg);
            }
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        .fade-in-up {
            animation: fadeInUp 1s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <div class="relative overflow-hidden">
        <!-- Hero Section -->
        <div class="relative pt-16 pb-32 flex content-center items-center justify-center min-h-[85vh]">
            <div class="absolute top-0 w-full h-full bg-center bg-cover"
                style="background-image: url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80');">
                <span id="blackOverlay"
                    class="w-full h-full absolute opacity-70 bg-depth-900/90 dark:bg-depth-950/90"></span>
            </div>

            <div class="container relative mx-auto">
                <div class="items-center flex flex-wrap">
                    <div class="w-full lg:w-8/12 px-4 ml-auto mr-auto text-center fade-in-up">
                        <h1 class="text-white font-bold text-5xl md:text-7xl mb-6 leading-tight">
                            Discover a World of <br>
                            <span
                                class="text-transparent bg-clip-text bg-gradient-to-r from-ocean-300 to-indigo-300">Knowledge
                                & Wisdom</span>
                        </h1>
                        <p class="mt-4 text-lg text-ocean-50">
                            Immerse yourself in our vast collection of books, journals, and digital resources. Your journey
                            to enlightenment starts here.
                        </p>
                        <div class="mt-8 flex justify-center gap-4">
                            <a href="{{ route('about') }}"
                                class="px-8 py-4 rounded-xl bg-gradient-to-r from-ocean-600 to-indigo-600 text-white font-semibold text-lg hover:from-ocean-500 hover:to-indigo-500 transform hover:scale-105 transition-all shadow-lg shadow-ocean-500/25">
                                Explore Now
                            </a>
                            <a href="{{ route('contact') }}"
                                class="px-8 py-4 rounded-xl glass-card text-white font-semibold text-lg hover:bg-white/10 transform hover:scale-105 transition-all border border-white/20">
                                Contact Us
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="relative -mt-24 pb-20 z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div
                    class="glass-card rounded-3xl p-8 md:p-12 border border-white/20 dark:border-white/10 shadow-2xl backdrop-blur-xl">
                    <div
                        class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center divide-y md:divide-y-0 md:divide-x divide-ocean-200/20 dark:divide-white/10">
                        <div class="p-4">
                            <dt class="text-lg font-medium text-depth-600 dark:text-ocean-200">Books Available</dt>
                            <dd
                                class="mt-2 text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-br from-ocean-600 to-indigo-600 dark:from-ocean-400 dark:to-indigo-400">
                                100k+</dd>
                        </div>
                        <div class="p-4">
                            <dt class="text-lg font-medium text-depth-600 dark:text-ocean-200">Active Members</dt>
                            <dd
                                class="mt-2 text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-br from-ocean-600 to-indigo-600 dark:from-ocean-400 dark:to-indigo-400">
                                5k+</dd>
                        </div>
                        <div class="p-4">
                            <dt class="text-lg font-medium text-depth-600 dark:text-ocean-200">Daily Visitors</dt>
                            <dd
                                class="mt-2 text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-br from-ocean-600 to-indigo-600 dark:from-ocean-400 dark:to-indigo-400">
                                500+</dd>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="py-20 bg-ocean-50 dark:bg-depth-900 relative">
            <div class="absolute inset-0 overflow-hidden">
                <div class="absolute -top-40 -right-40 w-96 h-96 rounded-full bg-ocean-400/10 blur-3xl"></div>
                <div class="absolute top-40 -left-20 w-72 h-72 rounded-full bg-indigo-500/10 blur-3xl"></div>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center mb-16">
                    <h2 class="text-base text-ocean-600 dark:text-ocean-400 font-semibold tracking-wide uppercase">Features
                    </h2>
                    <p class="mt-2 text-3xl leading-8 font-extrabold text-depth-900 dark:text-white sm:text-4xl">
                        Why Choose Us?
                    </p>
                    <p class="mt-4 max-w-2xl text-xl text-depth-500 dark:text-depth-400 mx-auto">
                        We offer more than just books. We provide an ecosystem for learning.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                    <!-- Feature 1 -->
                    <div
                        class="glass-card rounded-2xl p-8 hover:translate-y-[-5px] transition-transform duration-300 border border-white/50 dark:border-white/5">
                        <div
                            class="w-14 h-14 rounded-xl bg-gradient-to-br from-ocean-500 to-indigo-600 flex items-center justify-center text-white mb-6 shadow-lg shadow-ocean-500/30">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-depth-900 dark:text-white mb-3">Vast Collection</h3>
                        <p class="text-depth-500 dark:text-depth-400 leading-relaxed">
                            Access thousands of books across various genres and disciplines, carefully curated for every
                            reader.
                        </p>
                    </div>

                    <!-- Feature 2 -->
                    <div
                        class="glass-card rounded-2xl p-8 hover:translate-y-[-5px] transition-transform duration-300 border border-white/50 dark:border-white/5">
                        <div
                            class="w-14 h-14 rounded-xl bg-gradient-to-br from-ocean-500 to-indigo-600 flex items-center justify-center text-white mb-6 shadow-lg shadow-ocean-500/30">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-depth-900 dark:text-white mb-3">Quiet Workspace</h3>
                        <p class="text-depth-500 dark:text-depth-400 leading-relaxed">
                            Enjoy a peaceful environment designed for focus, productivity, and deep reading sessions.
                        </p>
                    </div>

                    <!-- Feature 3 -->
                    <div
                        class="glass-card rounded-2xl p-8 hover:translate-y-[-5px] transition-transform duration-300 border border-white/50 dark:border-white/5">
                        <div
                            class="w-14 h-14 rounded-xl bg-gradient-to-br from-ocean-500 to-indigo-600 flex items-center justify-center text-white mb-6 shadow-lg shadow-ocean-500/30">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-depth-900 dark:text-white mb-3">Digital Access</h3>
                        <p class="text-depth-500 dark:text-depth-400 leading-relaxed">
                            24/7 access to our comprehensive digital library and high-quality online learning resources.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection