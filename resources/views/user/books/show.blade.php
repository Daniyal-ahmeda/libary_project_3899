@extends('layouts.guest')

@section('content')
    <div class="py-12 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8">
                <a href="{{ route('user.home') }}"
                    class="inline-flex items-center text-sm font-medium text-depth-600 dark:text-depth-300 hover:text-ocean-600 dark:hover:text-ocean-400 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to Books
                </a>
            </div>

            <div class="glass-card rounded-2xl shadow-xl overflow-hidden border border-white/50 dark:border-white/5">
                <div class="md:flex">
                    <div class="md:flex-shrink-0 md:w-1/3 relative group">
                        @if($book->image_url)
                            <img class="h-full w-full object-cover md:h-full md:w-full transform transition-transform duration-700 group-hover:scale-105"
                                src="{{ $book->image_url }}" alt="{{ $book->title }}">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            </div>
                        @else
                            <div
                                class="h-96 md:h-full w-full flex items-center justify-center bg-gradient-to-br from-ocean-50 to-indigo-50 dark:from-depth-800 dark:to-depth-700 text-ocean-300 dark:text-depth-600">
                                <svg class="h-32 w-32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="p-8 md:w-2/3 flex flex-col bg-white/50 dark:bg-depth-900/50 backdrop-blur-sm">
                        <div class="flex justify-between items-start">
                            <div>
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-ocean-100 text-ocean-800 dark:bg-ocean-900/50 dark:text-ocean-200 border border-ocean-200 dark:border-ocean-700 mb-4 tracking-wide uppercase">
                                    {{ $book->type->name ?? 'Book' }}
                                </span>
                                <h1
                                    class="text-3xl md:text-4xl font-bold text-depth-900 dark:text-white mb-2 leading-tight">
                                    {{ $book->title }}</h1>
                                <p class="text-xl text-depth-500 dark:text-depth-400 mb-6 font-medium">by <span
                                        class="text-ocean-600 dark:text-ocean-400">{{ $book->author }}</span></p>
                            </div>
                            <div class="text-right">
                                <p
                                    class="text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-ocean-600 to-indigo-600 dark:from-ocean-400 dark:to-indigo-400">
                                    {{ number_format($book->price, 2) }}</p>
                                <p
                                    class="text-sm font-medium mt-2 flex items-center justify-end {{ $book->quantityStock > 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-red-400' }}">
                                    <span
                                        class="w-2 h-2 rounded-full mr-2 {{ $book->quantityStock > 0 ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                                    {{ $book->quantityStock > 0 ? 'In Stock (' . $book->quantityStock . ' available)' : 'Out of Stock' }}
                                </p>
                            </div>
                        </div>

                        <div
                            class="prose prose-lg dark:prose-invert max-w-none mb-8 flex-grow text-depth-600 dark:text-depth-300">
                            <h3 class="text-lg font-bold text-depth-900 dark:text-white mb-3 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-ocean-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 6h16M4 12h16M4 18h7" />
                                </svg>
                                Description
                            </h3>
                            <p class="whitespace-pre-line leading-relaxed">
                                {{ $book->description ?: 'No description available for this title.' }}
                            </p>
                        </div>

                        <div class="border-t border-ocean-200/50 dark:border-white/10 pt-6 mt-auto">
                            <div class="grid grid-cols-2 gap-8 mb-8">
                                <div class="flex items-start">
                                    <div class="p-2 rounded-lg bg-indigo-50 dark:bg-white/5 text-indigo-500 mr-3">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h4
                                            class="text-sm font-semibold text-depth-500 dark:text-depth-400 uppercase tracking-wider">
                                            Publisher</h4>
                                        <p class="text-base font-medium text-depth-900 dark:text-white mt-1">
                                            {{ $book->publisher ?: 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4">
                                @if(session('success'))
                                    <div
                                        class="mb-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 dark:bg-emerald-900/30 dark:border-emerald-500/30 dark:text-emerald-400 flex items-center animate-fade-in-up">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        {{ session('success') }}
                                    </div>
                                @endif
                                @if(session('error'))
                                    <div
                                        class="mb-4 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 dark:bg-red-900/30 dark:border-red-500/30 dark:text-red-400 flex items-center animate-fade-in-up">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        {{ session('error') }}
                                    </div>
                                @endif

                                <form action="{{ route('user.cart.store') }}" method="POST"
                                    class="flex flex-col sm:flex-row gap-4">
                                    @csrf
                                    <input type="hidden" name="book_id" value="{{ $book->id }}">
                                    <div
                                        class="flex items-center bg-white dark:bg-black/20 rounded-xl border border-ocean-200 dark:border-white/10 px-4 py-2 w-full sm:w-auto">
                                        <label for="quantity"
                                            class="text-sm font-medium text-depth-700 dark:text-depth-300 mr-3">Quantity:</label>
                                        <input type="number" name="quantity" id="quantity" value="1" min="1"
                                            max="{{ $book->quantityStock }}"
                                            class="w-20 bg-transparent border-0 focus:ring-0 text-depth-900 dark:text-white font-bold text-center p-0">
                                    </div>
                                    <button type="submit"
                                        class="flex-1 inline-flex items-center justify-center px-8 py-3 border border-transparent text-base font-bold rounded-xl text-white bg-gradient-to-r from-ocean-600 to-indigo-600 hover:from-ocean-500 hover:to-indigo-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-ocean-500 shadow-lg shadow-ocean-500/30 transform transition-all hover:scale-[1.02] {{ $book->quantityStock <= 0 ? 'opacity-50 cursor-not-allowed grayscale' : '' }}"
                                        {{ $book->quantityStock <= 0 ? 'disabled' : '' }}>
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                        Add to Cart
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection