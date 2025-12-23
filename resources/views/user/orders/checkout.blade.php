@extends('layouts.guest')

@section('content')
    <div class="py-12 relative z-10 min-h-screen">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1
                class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-depth-900 to-ocean-800 dark:from-white dark:to-ocean-200 mb-8">
                Checkout</h1>

            @if(session('error'))
                <div
                    class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 dark:bg-red-900/30 dark:border-red-500/30 dark:text-red-400 flex items-center animate-fade-in-up">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            <div class="glass-card rounded-2xl shadow-lg border border-white/50 dark:border-white/5 overflow-hidden mb-8">
                <div class="px-6 py-5 sm:px-8 border-b border-white/20 dark:border-white/5 bg-ocean-50/30 dark:bg-white/5">
                    <h3 class="text-lg leading-6 font-bold text-depth-900 dark:text-white">Order Summary</h3>
                </div>
                <div class="bg-white/40 dark:bg-transparent">
                    <dl class="divide-y divide-white/20 dark:divide-white/5">
                        @foreach($cartItems as $item)
                            <div
                                class="px-6 py-4 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-8 hover:bg-white/30 dark:hover:bg-white/5 transition-colors">
                                <dt class="text-sm font-medium text-depth-600 dark:text-depth-300">
                                    {{ $item->book->title }} <span
                                        class="text-ocean-500 font-bold">x{{ $item->quantity }}</span>
                                </dt>
                                <dd
                                    class="mt-1 text-sm text-depth-900 dark:text-white sm:mt-0 sm:col-span-2 text-right font-medium">
                                    {{ number_format($item->book->price * $item->quantity, 2) }}
                                </dd>
                            </div>
                        @endforeach
                        <div
                            class="px-6 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-8 bg-ocean-50/50 dark:bg-white/5 border-t border-white/20 dark:border-white/10">
                            <dt class="text-base font-bold text-depth-900 dark:text-white">Total</dt>
                            <dd
                                class="mt-1 text-xl font-bold text-ocean-600 dark:text-ocean-400 sm:mt-0 sm:col-span-2 text-right">
                                {{ number_format($total, 2) }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="glass-card rounded-2xl shadow-lg border border-white/50 dark:border-white/5 overflow-hidden">
                <div class="px-6 py-8 sm:p-8">
                    <h3 class="text-xl leading-6 font-bold text-depth-900 dark:text-white mb-6">Delivery Details</h3>
                    <form action="{{ route('user.orders.store') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <label for="phone_number"
                                    class="block text-sm font-semibold text-depth-700 dark:text-depth-300 mb-1">Phone
                                    Number</label>
                                <input type="text" name="phone_number" id="phone_number" required
                                    class="py-3 px-4 block w-full shadow-sm focus:ring-ocean-500 focus:border-ocean-500 border-white/20 bg-white/50 dark:bg-black/20 dark:border-white/10 dark:text-white rounded-xl backdrop-blur-sm transition-all focus:bg-white dark:focus:bg-black/40">
                            </div>

                            <div>
                                <label for="location"
                                    class="block text-sm font-semibold text-depth-700 dark:text-depth-300 mb-1">Delivery
                                    Location</label>
                                <input type="text" name="location" id="location" required
                                    class="py-3 px-4 block w-full shadow-sm focus:ring-ocean-500 focus:border-ocean-500 border-white/20 bg-white/50 dark:bg-black/20 dark:border-white/10 dark:text-white rounded-xl backdrop-blur-sm transition-all focus:bg-white dark:focus:bg-black/40">
                            </div>

                            <div>
                                <label for="note"
                                    class="block text-sm font-semibold text-depth-700 dark:text-depth-300 mb-1">Note
                                    (Optional)</label>
                                <textarea name="note" id="note" rows="3"
                                    class="py-3 px-4 block w-full shadow-sm focus:ring-ocean-500 focus:border-ocean-500 border-white/20 bg-white/50 dark:bg-black/20 dark:border-white/10 dark:text-white rounded-xl backdrop-blur-sm transition-all focus:bg-white dark:focus:bg-black/40"></textarea>
                            </div>
                        </div>

                        <div class="mt-8">
                            <button type="submit"
                                class="w-full inline-flex justify-center py-3 px-4 border border-transparent shadow-lg shadow-ocean-500/30 text-base font-bold rounded-xl text-white bg-gradient-to-r from-ocean-600 to-indigo-600 hover:from-ocean-500 hover:to-indigo-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-ocean-500 transform transition-all hover:scale-[1.02]">
                                Place Order
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection