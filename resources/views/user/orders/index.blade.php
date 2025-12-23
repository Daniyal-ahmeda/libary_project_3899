@extends('layouts.guest')

@section('content')
<div class="py-12 relative z-10 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-depth-900 to-ocean-800 dark:from-white dark:to-ocean-200 mb-8">My Orders</h1>

        @if($orders->isEmpty())
            <div class="glass-card rounded-2xl p-12 text-center border border-white/50 dark:border-white/5">
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-ocean-100 dark:bg-white/5 mb-6 text-ocean-500">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
                <p class="text-xl text-depth-600 dark:text-depth-300 mb-8 font-medium">You haven't placed any orders yet.</p>
                <a href="{{ route('user.home') }}" class="inline-flex items-center px-8 py-3 border border-transparent text-base font-bold rounded-xl text-white bg-gradient-to-r from-ocean-600 to-indigo-600 hover:from-ocean-500 hover:to-indigo-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-ocean-500 shadow-lg shadow-ocean-500/30 transform transition-all hover:scale-[1.02]">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                    Browse Books
                </a>
            </div>
        @else
            <div class="space-y-6">
                @foreach($orders as $order)
                    <div class="glass-card rounded-2xl shadow-lg border border-white/50 dark:border-white/5 overflow-hidden transition-all duration-300 hover:shadow-xl hover:shadow-ocean-500/10">
                        <div class="px-6 py-5 sm:px-8 flex flex-col sm:flex-row justify-between items-start sm:items-center bg-ocean-50/50 dark:bg-white/5 border-b border-ocean-100 dark:border-white/5 gap-4">
                            <div>
                                <h3 class="text-lg leading-6 font-bold text-depth-900 dark:text-white flex items-center">
                                    <span class="text-ocean-500 mr-2">#</span>{{ $order->id }}
                                </h3>
                                <p class="mt-1 max-w-2xl text-sm text-depth-500 dark:text-depth-400">
                                    Placed on {{ $order->created_at->format('M d, Y') }}
                                </p>
                            </div>
                            <div class="text-left sm:text-right w-full sm:w-auto flex flex-row sm:flex-col justify-between items-center sm:items-end">
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full uppercase tracking-wide
                                    {{ $order->status === 'completed' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-400' : 
                                       ($order->status === 'cancelled' ? 'bg-red-100 text-red-800 border border-red-200 dark:bg-red-900/30 dark:text-red-400' : 'bg-amber-100 text-amber-800 border border-amber-200 dark:bg-amber-900/30 dark:text-amber-400') }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                                <p class="mt-0 sm:mt-1 text-xl font-bold text-depth-900 dark:text-white">
                                    {{ number_format($order->total, 2) }}
                                </p>
                            </div>
                        </div>
                        <div class="bg-white/40 dark:bg-transparent">
                            <ul class="divide-y divide-ocean-100 dark:divide-white/5">
                                @foreach($order->items as $item)
                                    <li class="px-6 py-4 sm:px-8 flex items-center hover:bg-white/50 dark:hover:bg-white/5 transition-colors">
                                        <div class="flex-shrink-0 h-12 w-12 rounded-lg overflow-hidden border border-white/20 shadow-sm">
                                            @if($item->book->image_url)
                                                <img class="h-full w-full object-cover" src="{{ $item->book->image_url }}" alt="{{ $item->book->title }}">
                                            @else
                                                 <div class="h-full w-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center text-gray-400">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="ml-4 flex-1">
                                            <div class="flex justify-between items-start">
                                                <div>
                                                    <p class="text-sm font-bold text-depth-900 dark:text-white">{{ $item->book->title }}</p>
                                                    <p class="text-xs text-depth-500 dark:text-depth-400 mt-0.5">by {{ $item->book->author }}</p>
                                                </div>
                                                <p class="text-sm font-semibold text-ocean-600 dark:text-ocean-400">x{{ $item->quantity }}</p>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
