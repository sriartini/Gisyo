@extends('layout-travels.layout')

@section('content')
<main class="pt-20 pb-20 flex-grow min-h-screen">
    <div class="max-w-3xl mx-auto px-6">
        <div class="text-center mb-12">
            <div
                class="inline-flex items-center justify-center size-16 bg-black text-primary rounded-full mb-6 shadow-lg">
                <span class="material-symbols-outlined text-3xl">check</span>
            </div>
            <h1 class="text-4xl md:text-6xl font-black text-black uppercase tracking-tight mb-4">You're Going to
                {{ $booking->tourPackage->location }}!
            </h1>
            <p class="text-lg text-text-muted max-w-xl mx-auto">
                Your booking has been successfully confirmed. We've sent a detailed receipt and itinerary to <span
                    class="text-black font-bold border-b border-primary/50">{{ $booking->user->email }}</span>.
            </p>
        </div>
        <div class="bg-white border border-border-light rounded-xl shadow-lg overflow-hidden mb-10 relative group">
            <div class="h-2 w-full bg-primary"></div>
            <div class="grid grid-cols-1 md:grid-cols-12">
                <div class="md:col-span-5 relative h-64 md:h-auto overflow-hidden">
                    <img class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700"
                        src="{{ Storage::url($booking->tourPackage->cover_image) }}" />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <div class="absolute bottom-4 left-4 text-white">
                        <span
                            class="text-[10px] uppercase font-bold tracking-widest bg-primary text-black px-2 py-1 rounded mb-2 inline-block">Tour</span>
                        <h3 class="font-bold text-lg leading-tight">{{ $booking->tourPackage->name }}</h3>
                    </div>
                </div>
                <div class="md:col-span-7 p-6 md:p-8 flex flex-col justify-between">
                    <div>
                        <div
                            class="flex items-start justify-between mb-6 pb-6 border-b border-border-light border-dashed">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-text-muted mb-1">Booking
                                    Reference</p>
                                <p class="text-2xl font-mono font-bold text-black tracking-widest">#{{ $booking->id }}
                                </p>
                            </div>
                            <div class="bg-surface-light p-2 rounded border border-border-light hidden sm:block">
                                <span class="material-symbols-outlined text-black text-2xl">qr_code_2</span>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-y-6 gap-x-4">
                            <div>
                                <div class="flex items-center gap-2 mb-1 text-text-muted">
                                    <span class="material-symbols-outlined text-[18px]">calendar_today</span>
                                    <span class="text-xs font-bold uppercase tracking-wider">Dates</span>
                                </div>
                                <p class="font-bold text-black text-sm">{{ $booking->booking_date->format('M d, Y') }}
                                </p>
                            </div>
                            <div>
                                <div class="flex items-center gap-2 mb-1 text-text-muted">
                                    <span class="material-symbols-outlined text-[18px]">groups</span>
                                    <span class="text-xs font-bold uppercase tracking-wider">Travelers</span>
                                </div>
                                <p class="font-bold text-black text-sm">1 User</p>
                            </div>
                            <div>
                                <div class="flex items-center gap-2 mb-1 text-text-muted">
                                    <span class="material-symbols-outlined text-[18px]">payments</span>
                                    <span class="text-xs font-bold uppercase tracking-wider">Total Paid</span>
                                </div>
                                <p class="font-bold text-black text-sm">{{ $booking->formatted_price }}</p>
                            </div>
                            <div>
                                <div class="flex items-center gap-2 mb-1 text-text-muted">
                                    <span class="material-symbols-outlined text-[18px]">verified</span>
                                    <span class="text-xs font-bold uppercase tracking-wider">Status</span>
                                </div>
                                <span
                                    class="inline-flex items-center gap-1 {{ $booking->status === 'confirmed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }} text-xs font-bold px-2 py-0.5 rounded-full">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-12">
            @if($booking->status === 'pending')
            <a href="https://wa.me/6285847929082?text={{ urlencode('Halo Admin GISYO Travel, saya mau konfirmasi pembayaran untuk Booking ID: #' . $booking->id . ' - ' . $booking->tourPackage->name . '. Mohon infonya.') }}"
                target="_blank"
                class="w-full sm:w-auto bg-[#25D366] hover:bg-[#128C7E] text-white font-bold text-base px-8 py-3.5 rounded-lg shadow-lg transition-all uppercase tracking-wide flex items-center justify-center gap-2 group">
                <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" class="w-5 h-5 filter brightness-0 invert" alt="WhatsApp">
                Confirm via WhatsApp
            </a>
            @else
            <a href="{{ route('travels.itinerary', $booking->tourPackage->slug) }}"
                class="w-full sm:w-auto bg-primary hover:bg-[#e6e205] text-black font-bold text-base px-8 py-3.5 rounded-lg shadow-[0_4px_0_#bdbc04] active:shadow-none active:translate-y-[4px] active:border-t-4 active:border-transparent transition-all uppercase tracking-wide flex items-center justify-center gap-2 group">
                <span class="material-symbols-outlined">map</span>
                View Full Itinerary
            </a>
            @endif

            <a href="{{ route('my-bookings') }}"
                class="w-full sm:w-auto bg-white border border-border-light hover:border-black text-black font-bold text-base px-8 py-3.5 rounded-lg transition-colors uppercase tracking-wide flex items-center justify-center gap-2">
                <span class="material-symbols-outlined">settings</span>
                Manage Booking
            </a>
        </div>
        <div class="text-center">
            <a class="inline-flex items-center gap-2 text-sm text-text-muted hover:text-black font-medium transition-colors group"
                href="{{ route('home') }}">
                <span
                    class="material-symbols-outlined text-[16px] group-hover:-translate-x-1 transition-transform">arrow_back</span>
                Return to Homepage
            </a>
        </div>
    </div>
</main>
@endsection