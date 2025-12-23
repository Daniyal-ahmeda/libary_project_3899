@extends('layouts.guest')

@section('content')
<div class="py-12 relative z-10 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-depth-900 to-ocean-800 dark:from-white dark:to-ocean-200 mb-8">Your Cart</h1>

        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 dark:bg-emerald-900/30 dark:border-emerald-500/30 dark:text-emerald-400 flex items-center animate-fade-in-up">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 dark:bg-red-900/30 dark:border-red-500/30 dark:text-red-400 flex items-center animate-fade-in-up">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ session('error') }}
            </div>
        @endif

        @if($cartItems->isEmpty())
            <div class="glass-card rounded-2xl p-12 text-center border border-white/50 dark:border-white/5">
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-ocean-100 dark:bg-white/5 mb-6 text-ocean-500">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <p class="text-xl text-depth-600 dark:text-depth-300 mb-8 font-medium">Your cart is currently empty.</p>
                <a href="{{ route('user.home') }}" class="inline-flex items-center px-8 py-3 border border-transparent text-base font-bold rounded-xl text-white bg-gradient-to-r from-ocean-600 to-indigo-600 hover:from-ocean-500 hover:to-indigo-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-ocean-500 shadow-lg shadow-ocean-500/30 transform transition-all hover:scale-[1.02]">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                    Browse Books
                </a>
            </div>
        @else
            <div class="glass-card rounded-2xl shadow-xl overflow-hidden border border-white/50 dark:border-white/5">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-ocean-200/50 dark:divide-white/10">
                        <thead class="bg-ocean-50/50 dark:bg-white/5">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-depth-500 dark:text-depth-400 uppercase tracking-wider">Book</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-depth-500 dark:text-depth-400 uppercase tracking-wider">Price</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-depth-500 dark:text-depth-400 uppercase tracking-wider">Quantity</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-depth-500 dark:text-depth-400 uppercase tracking-wider">Total</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-depth-500 dark:text-depth-400 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-ocean-200/50 dark:divide-white/10 bg-trasparent">
                            @php $grandTotal = 0; @endphp
                            @foreach($cartItems as $item)
                                @php 
                                    $itemTotal = $item->book->price * $item->quantity;
                                    $grandTotal += $itemTotal;
                                @endphp
                                <tr class="hover:bg-white/50 dark:hover:bg-white/5 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-12 w-12 rounded-lg overflow-hidden shadow-sm border border-white/20">
                                                @if($item->book->image_url)
                                                    <img class="h-full w-full object-cover" src="{{ $item->book->image_url }}" alt="{{ $item->book->title }}">
                                                @else
                                                    <div class="h-full w-full bg-gradient-to-br from-ocean-50 to-indigo-50 dark:from-depth-800 dark:to-depth-700 flex items-center justify-center text-ocean-300 dark:text-depth-500">
                                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-bold text-depth-900 dark:text-white">{{ $item->book->title }}</div>
                                                <div class="text-xs text-depth-500 dark:text-depth-400">{{ $item->book->author }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-depth-600 dark:text-depth-300 font-medium">
                                        {{ number_format($item->book->price, 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-depth-600 dark:text-depth-300">
                                        <div class="flex items-center space-x-2 bg-white/50 dark:bg-black/20 rounded-lg p-1 w-max border border-ocean-200/50 dark:border-white/10">
                                            <form action="{{ route('user.cart.update', $item) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="quantity" value="{{ $item->quantity - 1 }}">
                                                <button type="submit" class="p-1 rounded-md text-depth-500 hover:bg-white hover:text-ocean-600 dark:hover:bg-white/10 dark:hover:text-ocean-400 transition-colors focus:outline-none" {{ $item->quantity <= 1 ? 'disabled style=opacity:0.5' : '' }}>
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                                    </svg>
                                                </button>
                                            </form>

                                            <span class="text-depth-900 dark:text-white font-bold w-6 text-center text-sm">{{ $item->quantity }}</span>

                                            <form action="{{ route('user.cart.update', $item) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="quantity" value="{{ $item->quantity + 1 }}">
                                                <button type="submit" class="p-1 rounded-md text-depth-500 hover:bg-white hover:text-ocean-600 dark:hover:bg-white/10 dark:hover:text-ocean-400 transition-colors focus:outline-none" {{ $item->quantity >= $item->book->quantityStock ? 'disabled style=opacity:0.5' : '' }}>
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-ocean-600 dark:text-ocean-400 font-bold">
                                        {{ number_format($itemTotal, 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <form action="{{ route('user.cart.destroy', $item) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300 font-medium transition-colors" onclick="return confirm('Are you sure you want to remove this item?')">Remove</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="px-8 py-6 bg-ocean-50/50 dark:bg-white/5 border-t border-ocean-200/50 dark:border-white/10 flex flex-col sm:flex-row justify-between items-center gap-4">
                    <span class="text-2xl font-bold text-depth-900 dark:text-white">Total: <span class="text-ocean-600 dark:text-ocean-400">{{ number_format($grandTotal, 2) }}</span></span>
                    <a href="{{ route('user.orders.create') }}" class="w-full sm:w-auto px-8 py-3 bg-gradient-to-r from-ocean-600 to-indigo-600 text-white font-bold rounded-xl shadow-lg shadow-ocean-500/30 hover:from-ocean-500 hover:to-indigo-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-ocean-500 transform transition-all hover:scale-[1.02] text-center">
                        Checkout
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
