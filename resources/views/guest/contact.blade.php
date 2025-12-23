@extends('layouts.guest')

@section('content')
    <div class="py-20 relative z-10 overflow-hidden min-h-screen flex items-center">
        <!-- Decoration blobs -->
        <div
            class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-full h-full max-w-7xl pointer-events-none">
            <div
                class="absolute top-1/4 left-1/4 w-96 h-96 bg-ocean-400/20 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob">
            </div>
            <div
                class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-indigo-400/20 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000">
            </div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="text-center mb-16">
                <h2 class="text-base text-ocean-600 dark:text-ocean-400 font-bold tracking-wider uppercase mb-2">Get in
                    Touch</h2>
                <h1 class="text-4xl md:text-5xl font-extrabold text-depth-900 dark:text-white tracking-tight mb-4">
                    Contact <span
                        class="text-transparent bg-clip-text bg-gradient-to-r from-ocean-600 to-indigo-600 dark:from-ocean-400 dark:to-indigo-400">Us</span>
                </h1>
                <p class="mt-4 text-xl text-depth-600 dark:text-depth-300 max-w-2xl mx-auto">
                    Have questions or need assistance? We're here to help you finding your next favorite book.
                </p>
            </div>

            <div
                class="max-w-2xl mx-auto glass-card p-10 rounded-3xl border border-white/60 dark:border-white/10 shadow-2xl relative overflow-hidden">
                <!-- Glass reflection effect -->
                <div
                    class="absolute top-0 left-0 w-full h-1/2 bg-gradient-to-b from-white/20 to-transparent pointer-events-none">
                </div>

                <form action="#" method="POST" class="grid grid-cols-1 gap-y-8 sm:grid-cols-2 sm:gap-x-8 relative z-10">
                    <div>
                        <label for="first-name"
                            class="block text-sm font-bold text-depth-700 dark:text-depth-300 mb-2">First name</label>
                        <div class="relative">
                            <input type="text" name="first-name" id="first-name" autocomplete="given-name"
                                class="py-3 px-4 block w-full shadow-sm focus:ring-ocean-500 focus:border-ocean-500 border-white/30 bg-white/50 dark:bg-black/20 dark:border-white/10 dark:text-white rounded-xl backdrop-blur-sm transition-all focus:bg-white dark:focus:bg-black/40 focus:scale-[1.02] duration-200">
                        </div>
                    </div>
                    <div>
                        <label for="last-name" class="block text-sm font-bold text-depth-700 dark:text-depth-300 mb-2">Last
                            name</label>
                        <div class="relative">
                            <input type="text" name="last-name" id="last-name" autocomplete="family-name"
                                class="py-3 px-4 block w-full shadow-sm focus:ring-ocean-500 focus:border-ocean-500 border-white/30 bg-white/50 dark:bg-black/20 dark:border-white/10 dark:text-white rounded-xl backdrop-blur-sm transition-all focus:bg-white dark:focus:bg-black/40 focus:scale-[1.02] duration-200">
                        </div>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="email"
                            class="block text-sm font-bold text-depth-700 dark:text-depth-300 mb-2">Email</label>
                        <div class="relative">
                            <input id="email" name="email" type="email" autocomplete="email"
                                class="py-3 px-4 block w-full shadow-sm focus:ring-ocean-500 focus:border-ocean-500 border-white/30 bg-white/50 dark:bg-black/20 dark:border-white/10 dark:text-white rounded-xl backdrop-blur-sm transition-all focus:bg-white dark:focus:bg-black/40 focus:scale-[1.02] duration-200">
                        </div>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="message"
                            class="block text-sm font-bold text-depth-700 dark:text-depth-300 mb-2">Message</label>
                        <div class="relative">
                            <textarea id="message" name="message" rows="4"
                                class="py-3 px-4 block w-full shadow-sm focus:ring-ocean-500 focus:border-ocean-500 border-white/30 bg-white/50 dark:bg-black/20 dark:border-white/10 dark:text-white rounded-xl backdrop-blur-sm transition-all focus:bg-white dark:focus:bg-black/40 focus:scale-[1.02] duration-200"></textarea>
                        </div>
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit"
                            class="w-full inline-flex items-center justify-center px-8 py-4 border border-transparent rounded-xl shadow-lg shadow-ocean-500/30 text-lg font-bold text-white bg-gradient-to-r from-ocean-600 to-indigo-600 hover:from-ocean-500 hover:to-indigo-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-ocean-500 transform transition-all hover:scale-[1.03] hover:shadow-ocean-500/50 active:scale-95">
                            Let's talk
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection