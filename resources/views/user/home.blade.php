@extends('layouts.guest')

@section('content')
<div class="py-12 relative z-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <h1 class="text-3xl font-bold bg-gradient-to-r from-ocean-600 to-indigo-600 dark:from-ocean-400 dark:to-indigo-400 bg-clip-text text-transparent">
                Library Books
            </h1>
            
            <!-- Search Form -->
            <form action="{{ route('user.home') }}" method="GET" class="w-full md:w-1/3 relative group">
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" 
                        class="w-full rounded-xl border-white/20 dark:border-white/10 bg-white/50 dark:bg-white/5 backdrop-blur-md text-depth-900 dark:text-white placeholder-depth-400 focus:ring-ocean-500 focus:border-ocean-500 pl-10 pr-4 py-2.5 shadow-sm transition-all group-hover:shadow-md group-hover:bg-white/80 dark:group-hover:bg-white/10"
                        placeholder="Search by title or author...">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-depth-400 group-hover:text-ocean-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </form>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50/80 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-500/20 text-emerald-700 dark:text-emerald-400 backdrop-blur-md animate-fade-in-up">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 p-4 rounded-xl bg-red-50/80 dark:bg-red-900/20 border border-red-200 dark:border-red-500/20 text-red-700 dark:text-red-400 backdrop-blur-md animate-fade-in-up">
                {{ session('error') }}
            </div>
        @endif

        @if($books->isEmpty())
            <div class="text-center py-20 glass-card rounded-2xl">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-ocean-50 dark:bg-white/5 mb-4">
                    <svg class="h-8 w-8 text-depth-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-depth-900 dark:text-white">No books found</h3>
                <p class="mt-1 text-sm text-depth-500 dark:text-depth-400">Try adjusting your search terms.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @foreach($books as $index => $book)
                    <a href="{{ route('user.books.show', $book) }}" class="group block h-full animate-fade-in-up" style="animation-delay: {{ $index * 50 }}ms;">
                        <div class="glass-card rounded-2xl overflow-hidden h-full flex flex-col transition-all duration-300 hover:translate-y-[-4px] hover:shadow-xl hover:shadow-ocean-500/10 border border-white/20 dark:border-white/5 group-hover:border-ocean-300/50 dark:group-hover:border-ocean-500/30">
                            <div class="aspect-w-3 aspect-h-4 bg-ocean-50 dark:bg-depth-800 relative overflow-hidden">
                                @if($book->image_url)
                                    <img src="{{ $book->image_url }}" alt="{{ $book->title }}" class="w-full h-64 object-cover transform transition-transform duration-700 group-hover:scale-110">
                                @else
                                    <div class="w-full h-64 flex items-center justify-center bg-gradient-to-br from-ocean-50 to-indigo-50 dark:from-depth-800 dark:to-depth-700 text-ocean-300 dark:text-depth-600">
                                        <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                    </div>
                                @endif
                                <div class="absolute top-3 right-3">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold backdrop-blur-md border shadow-sm {{ $book->quantityStock > 0 ? 'bg-emerald-50/90 border-emerald-200 text-emerald-700 dark:bg-emerald-500/20 dark:border-emerald-500/30 dark:text-emerald-300' : 'bg-red-50/90 border-red-200 text-red-700 dark:bg-red-500/20 dark:border-red-500/30 dark:text-red-300' }}">
                                        {{ $book->quantityStock > 0 ? 'In Stock' : 'Out of Stock' }}
                                    </span>
                                </div>
                            </div>
                            <div class="p-5 flex-1 flex flex-col relative">
                                <div class="absolute inset-0 bg-gradient-to-b from-transparent to-white/50 dark:to-black/20 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                <h3 class="relative text-lg font-bold text-depth-900 dark:text-white mb-1 line-clamp-1 group-hover:text-ocean-600 dark:group-hover:text-ocean-400 transition-colors" title="{{ $book->title }}">
                                    {{ $book->title }}
                                </h3>
                                <p class="relative text-sm text-depth-500 dark:text-depth-400 mb-3">{{ $book->author }}</p>
                                <div class="mt-auto flex justify-between items-end relative">
                                    <div>
                                        <span class="text-xs text-depth-400 uppercase tracking-wider font-semibold">Price</span>
                                        <div class="text-xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-ocean-600 to-indigo-600 dark:from-ocean-400 dark:to-indigo-400">
                                            {{ number_format($book->price, 2) }}
                                        </div>
                                    </div>
                                    <span class="text-xs font-medium text-depth-600 dark:text-depth-300 bg-ocean-50 dark:bg-white/10 border border-ocean-100 dark:border-white/5 px-2.5 py-1 rounded-lg">
                                        {{ $book->type->name ?? 'Book' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $books->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
