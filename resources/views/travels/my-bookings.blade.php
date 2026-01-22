@extends('layout-travels.layout')

@section('content')
<main class="pt-24 pb-20 min-h-screen bg-white dark:bg-[#121212]">
    <div class="max-w-7xl mx-auto px-6">
        <div class="mb-12 border-b border-gray-200 dark:border-gray-800 pb-8 flex justify-between items-end">
            <div>
                <h1 class="text-4xl md:text-5xl font-black tracking-tight text-black dark:text-white uppercase mb-4">My Bookings</h1>
                <p class="text-gray-600 dark:text-gray-400 text-lg max-w-2xl">Track your upcoming adventures and past journeys.</p>
            </div>
            <a href="{{ route('travels.tours') }}" class="hidden md:flex items-center gap-2 text-sm font-bold uppercase tracking-wider hover:text-primary transition-colors dark:text-white">
                Explore More Tours <span class="material-symbols-outlined">arrow_forward</span>
            </a>
        </div>

        <div class="grid grid-cols-1 gap-6">
            @forelse($bookings as $booking)
            <div class="group relative bg-white dark:bg-[#1a1a1a] rounded-xl border border-gray-200 dark:border-gray-800 p-6 shadow-sm hover:shadow-lg transition-all overflow-hidden">
                <div class="flex flex-col md:flex-row gap-6 items-start">
                    <!-- Image -->
                    <div class="w-full md:w-48 h-32 rounded-lg overflow-hidden shrink-0 bg-gray-100 relative">
                        <img src="{{ $booking->tourPackage->cover_image ? Storage::url($booking->tourPackage->cover_image) : asset('img/asset-foto/banner-dashboard.png') }}"
                            alt="{{ $booking->tourPackage->name }}"
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    </div>

                    <!-- Details -->
                    <div class="flex-1 min-w-0 w-full">
                        <div class="flex flex-wrap justify-between items-start gap-4 mb-2">
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-widest text-primary mb-1 block">
                                    {{ $booking->tourPackage->type ?? 'Adventure' }}
                                </span>
                                <h3 class="text-xl font-bold text-black dark:text-white mb-1 truncate">
                                    {{ $booking->tourPackage->name }}
                                </h3>
                                <div class="flex items-center gap-4 text-sm text-gray-500 dark:text-gray-400">
                                    <span class="flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[16px]">location_on</span>
                                        {{ $booking->tourPackage->location }}
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[16px]">calendar_month</span>
                                        {{ \Carbon\Carbon::parse($booking->booking_date)->format('M d, Y') }}
                                    </span>
                                </div>
                            </div>
                            <div class="flex flex-col items-end">
                                <span class="text-2xl font-black text-black dark:text-white tracking-tight">
                                    IDR {{ number_format($booking->total_price, 0) }}
                                </span>
                                <span class="text-xs text-gray-400">Total Price</span>
                            </div>
                        </div>

                        <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-800 flex flex-wrap justify-between items-center gap-4">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Status:</span>
                                @if($booking->status === 'confirmed')
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-green-100 text-green-800 text-xs font-bold uppercase tracking-wide">
                                    <span class="material-symbols-outlined text-[14px]">check_circle</span> Confirmed
                                </span>
                                @elseif($booking->status === 'pending')
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-yellow-100 text-yellow-800 text-xs font-bold uppercase tracking-wide">
                                    <span class="material-symbols-outlined text-[14px]">hourglass_empty</span> Pending Verification
                                </span>
                                @else
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-red-100 text-red-800 text-xs font-bold uppercase tracking-wide">
                                    <span class="material-symbols-outlined text-[14px]">cancel</span> Cancelled
                                </span>
                                @endif
                            </div>

                            <a href="{{ route('travels.itinerary', $booking->tourPackage->slug) }}" class="text-sm font-bold hover:text-primary transition-colors dark:text-white flex items-center gap-1">
                                View Tour Details <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-20 bg-gray-50 dark:bg-[#1a1a1a] rounded-2xl border border-dashed border-gray-300 dark:border-gray-700">
                <span class="material-symbols-outlined text-6xl text-gray-300 dark:text-gray-600 mb-4">luggage</span>
                <h3 class="text-xl font-bold text-black dark:text-white mb-2">No bookings yet</h3>
                <p class="text-gray-500 dark:text-gray-400 max-w-md mx-auto mb-6">You haven't booked any trips yet. Start exploring our destinations to plan your next adventure.</p>
                <a href="{{ route('travels.tours') }}" class="inline-block bg-primary hover:bg-[#e6e205] text-black font-bold px-8 py-3 rounded-lg shadow-sm hover:shadow-md transition-all uppercase tracking-wide">
                    Start Exploring
                </a>
            </div>
            @endforelse

            <div class="mt-8">
                {{ $bookings->links() }}
            </div>
        </div>
    </div>
</main>
@endsection