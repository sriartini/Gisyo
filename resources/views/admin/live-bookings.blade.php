@extends('layout-admins.layout')

@section('title', 'Live Booking Feed')

@section('content')
<style>
    @keyframes pulse-ring {
        0% {
            transform: scale(0.33);
        }

        80%,
        100% {
            opacity: 0;
        }
    }

    .ring-container {
        position: relative;
    }

    .circle {
        width: 10px;
        height: 10px;
        background-color: #f9f506;
        border-radius: 50%;
        position: absolute;
        top: 5px;
        left: 5px;
        border: 1px solid rgba(0, 0, 0, 0.1);
    }

    .ringring {
        border: 3px solid #f9f506;
        -webkit-border-radius: 30px;
        height: 20px;
        width: 20px;
        position: absolute;
        left: 0;
        top: 0;
        -webkit-animation: pulse-ring 2s ease-out;
        animation: pulse-ring 2s ease-out;
        animation-iteration-count: infinite;
        opacity: 0.8;
        border-radius: 50%;
    }
</style>

<div class="flex flex-col -m-8" x-data="{ showVerification: false, showBookingDetail: false, selectedBooking: null, verifyingBooking: null }">
    <div class="flex-1 px-8 py-8">
        <div class="flex flex-col gap-8 max-w-[1400px] mx-auto w-full">
            <header class="flex flex-wrap justify-between items-end gap-4 pb-6 border-b border-gray-200">
                <div class="flex flex-col gap-1">
                    <div class="flex items-center gap-3">
                        <div class="ring-container size-5">
                            <div class="ringring border-primary-dark"></div>
                            <div class="circle bg-primary-dark"></div>
                        </div>
                        <h2 class="text-black text-3xl font-black tracking-tighter uppercase">Live Booking Feed</h2>
                    </div>
                    <p class="text-gray-500 text-sm font-normal pl-8">Real-time transaction monitoring & verification
                        stream
                    </p>
                </div>
                <div class="flex gap-3">
                    <button
                        class="flex items-center gap-2 h-10 px-4 rounded-lg border border-gray-300 bg-white text-black text-sm font-medium hover:bg-gray-50 transition-colors shadow-sm">
                        <span class="material-symbols-outlined" style="font-size: 18px;">tune</span>
                        <span>Customize View</span>
                    </button>
                    <button
                        class="flex items-center gap-2 h-10 px-4 rounded-lg bg-black text-white border border-black hover:bg-gray-800 text-sm font-bold tracking-wide transition-all shadow-md">
                        <span class="material-symbols-outlined text-primary" style="font-size: 18px;">download</span>
                        <span>Export Report</span>
                    </button>
                </div>
            </header>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div
                    class="group relative overflow-hidden rounded-xl p-6 bg-white border border-gray-200 hover:border-gray-400 transition-colors shadow-sm">
                    <div class="flex justify-between items-start mb-4">
                        <p class="text-gray-500 text-xs font-bold uppercase tracking-widest">Total Bookings (24h)</p>
                        <span
                            class="material-symbols-outlined text-gray-400 group-hover:text-black transition-colors">flight_takeoff</span>
                    </div>
                    <div class="flex items-end gap-3">
                        <p class="text-black text-4xl font-black tracking-tight">{{ number_format($total24h) }}</p>
                        <div
                            class="flex items-center text-green-600 text-sm font-bold mb-1 bg-green-50 px-2 py-0.5 rounded border border-green-100">
                            <span class="material-symbols-outlined" style="font-size: 16px;">trending_up</span>
                            <span class="ml-1">+12%</span>
                        </div>
                    </div>
                </div>
                <div
                    class="group relative overflow-hidden rounded-xl p-6 bg-white border border-yellow-400 hover:border-yellow-500 transition-colors shadow-[0_4px_20px_rgba(249,245,6,0.15)] ring-1 ring-yellow-400/20">
                    <div class="flex justify-between items-start mb-4">
                        <p class="text-yellow-600 text-xs font-bold uppercase tracking-widest">Pending Verification</p>
                        <span class="material-symbols-outlined text-yellow-500 animate-pulse">pending_actions</span>
                    </div>
                    <div class="flex items-end gap-3">
                        <p class="text-black text-4xl font-black tracking-tight">{{ number_format($pendingCount) }}</p>
                        <div
                            class="flex items-center text-yellow-700 text-sm font-bold mb-1 bg-yellow-100 px-2 py-0.5 rounded border border-yellow-200">
                            <span>Action Required</span>
                        </div>
                    </div>
                </div>
                <div
                    class="group relative overflow-hidden rounded-xl p-6 bg-white border border-gray-200 hover:border-gray-400 transition-colors shadow-sm">
                    <div class="flex justify-between items-start mb-4">
                        <p class="text-gray-500 text-xs font-bold uppercase tracking-widest">Real-time Revenue</p>
                        <span
                            class="material-symbols-outlined text-gray-400 group-hover:text-black transition-colors">payments</span>
                    </div>
                    <div class="flex items-end gap-3">
                        <p class="text-black text-4xl font-black tracking-tight">IDR {{ number_format($revenue24h) }}
                        </p>
                        <div
                            class="flex items-center text-green-600 text-sm font-bold mb-1 bg-green-50 px-2 py-0.5 rounded border border-green-100">
                            <span class="material-symbols-outlined" style="font-size: 16px;">trending_up</span>
                            <span class="ml-1">+8%</span>
                        </div>
                    </div>
                </div>
            </div>

            <div
                class="flex flex-col sm:flex-row gap-4 items-end bg-white p-4 rounded-xl border border-gray-200 shadow-sm">
                <label class="flex flex-col flex-1 w-full gap-2">
                    <span class="text-gray-500 text-xs font-bold uppercase tracking-wide">Search Transactions</span>
                    <div class="relative group">
                        <span
                            class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-black transition-colors">search</span>
                        <input
                            class="w-full bg-gray-50 border border-gray-200 text-black text-sm rounded-lg h-12 pl-12 pr-4 focus:ring-1 focus:ring-black focus:border-black placeholder:text-gray-400 transition-all outline-none"
                            placeholder="Search by ID, Name or Destination..." type="text" />
                    </div>
                </label>
                <label class="flex flex-col w-full sm:w-64 gap-2">
                    <div class="relative">
                        <select
                            class="w-full appearance-none bg-gray-50 border border-gray-200 text-black text-sm rounded-lg h-12 px-4 focus:ring-1 focus:ring-black focus:border-black outline-none cursor-pointer">
                            <option>All Statuses</option>
                            <option>Confirmed</option>
                            <option>Pending</option>
                            <option>Cancelled</option>
                        </select>

                    </div>
                </label>
                <button
                    class="h-12 w-12 flex items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-500 hover:text-black hover:border-black transition-colors flex-shrink-0 shadow-sm">
                    <span class="material-symbols-outlined">filter_list</span>
                </button>
            </div>

            <div class="border border-gray-200 rounded-xl overflow-hidden bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1000px] text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200">
                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest w-32">
                                    Booking ID</th>
                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest">Customer
                                </th>
                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest">
                                    Tour Package</th>
                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest">Time
                                </th>
                                <th
                                    class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest text-right">
                                    Amount</th>
                                <th
                                    class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest text-center">
                                    Status</th>
                                <th
                                    class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest text-right">
                                    Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($bookings as $booking)
                            <tr
                                class="group hover:bg-{{ $booking->status === 'pending' ? 'yellow' : 'gray' }}-50 transition-colors {{ $booking->status === 'cancelled' ? 'opacity-75 hover:opacity-100' : '' }}">
                                <td class="px-6 py-5">
                                    <span
                                        class="text-black font-mono text-sm {{ $booking->status === 'pending' ? 'font-bold' : '' }} group-hover:text-black transition-colors">#{{ $booking->id }}</span>
                                </td>
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="size-8 rounded-full bg-primary flex items-center justify-center border border-gray-300 font-bold text-xs text-black">
                                            {{ $booking->user ? $booking->user->initials() : '?' }}
                                        </div>
                                        <div class="flex flex-col">
                                            <span
                                                class="text-black text-sm font-medium">{{ $booking->user->name ?? 'Unknown User' }}</span>
                                            <span class="text-gray-500 text-xs">{{ $booking->user->email ?? 'N/A' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-medium text-black">{{ $booking->tourPackage->name ?? 'Unknown Tour' }}</span>
                                        <div class="flex items-center gap-1 text-gray-500 mt-0.5">
                                            <span class="material-symbols-outlined text-[14px]">location_on</span>
                                            <span class="text-xs">{{ $booking->tourPackage->location ?? 'N/A' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5">
                                    <span
                                        class="text-{{ $booking->created_at->diffInMinutes() < 5 ? 'yellow-600 animate-pulse' : 'gray-500' }} text-sm {{ $booking->created_at->diffInMinutes() < 5 ? 'font-medium' : '' }}">
                                        {{ $booking->created_at->diffForHumans() }}
                                    </span>
                                </td>
                                <td class="px-6 py-5 text-right">
                                    <span
                                        class="text-{{ $booking->status === 'cancelled' ? 'gray-400 line-through decoration-red-500' : 'black' }} text-sm font-bold tracking-tight">
                                        {{ $booking->formatted_price }}
                                    </span>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    @if ($booking->status === 'confirmed')
                                    <span
                                        class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-green-100 text-green-800 text-xs font-bold uppercase tracking-wide border border-green-200">
                                        Confirmed
                                    </span>
                                    @elseif($booking->status === 'pending')
                                    <span
                                        class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-yellow-100 text-yellow-800 text-xs font-bold uppercase tracking-wide border border-yellow-200">
                                        Pending
                                    </span>
                                    @else
                                    <span
                                        class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-red-100 text-red-800 text-xs font-bold uppercase tracking-wide border border-red-200">
                                        Cancelled
                                    </span>
                                    @endif
                                </td>
                                <td class="px-6 py-5 text-right">
                                    @if ($booking->status === 'pending')
                                    <button @click="verifyingBooking = {{ $booking->toJson() }}; showVerification = true"
                                        class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-md bg-white border border-gray-300 hover:border-yellow-500 text-gray-600 hover:text-black hover:bg-yellow-50 transition-all text-xs font-bold uppercase tracking-wide shadow-sm">
                                        <span class="material-symbols-outlined text-[16px]">verified_user</span>
                                        Verify Payment
                                    </button>
                                    @elseif($booking->status === 'confirmed')
                                    <button
                                        @click="selectedBooking = {{ $booking->toJson() }}; showBookingDetail = true"
                                        class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-md text-gray-400 hover:text-black hover:bg-gray-100 transition-all text-xs font-bold uppercase tracking-wide">
                                        <span class="material-symbols-outlined text-[16px]">receipt_long</span>
                                        View Receipt
                                    </button>
                                    @else
                                    <button
                                        class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-md text-gray-400 hover:text-red-600 hover:bg-red-50 transition-all text-xs font-bold uppercase tracking-wide">
                                        <span class="material-symbols-outlined text-[16px]">info</span>
                                        View Reason
                                    </button>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center gap-3">
                                        <span
                                            class="material-symbols-outlined text-6xl text-gray-300">receipt_long</span>
                                        <p class="text-gray-500 text-sm font-medium">No bookings found</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="flex items-center justify-between px-6 py-4 bg-gray-50 border-t border-gray-200">
                    <span class="text-gray-500 text-xs">Showing {{ $bookings->firstItem() ?? 0 }} to
                        {{ $bookings->lastItem() ?? 0 }} of {{ $bookings->total() }} transactions</span>
                    <div class="flex gap-2">
                        {{ $bookings->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Verification Panel (Optional/Adapted) -->
    <div x-show="showVerification" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-4"
        class="lg:flex fixed bottom-8 right-8 w-96 bg-white border border-gray-200 shadow-2xl rounded-xl overflow-hidden flex-col z-50 ring-1 ring-black/5"
        style="display: none;">
        <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-yellow-600">gpp_maybe</span>
                <span class="text-sm font-bold text-black uppercase tracking-wider">Verification Needed</span>
            </div>
            <button @click="showVerification = false" class="text-gray-400 hover:text-black">
                <span class="material-symbols-outlined" style="font-size: 20px;">close</span>
            </button>
        </div>
        <div class="p-5 flex flex-col gap-4">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Booking ID</p>
                    <p class="text-lg font-mono text-black font-bold" x-text="'#' + (verifyingBooking?.id || '...')"></p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Amount</p>
                    <p class="text-lg font-bold text-green-600" x-text="'IDR ' + (verifyingBooking?.total_price ? Number(verifyingBooking.total_price).toLocaleString() : '0')"></p>
                </div>
            </div>
            <div class="bg-gray-50 p-3 rounded-lg border border-dashed border-gray-300">
                <div class="flex items-center gap-3">
                    <div
                        class="size-10 bg-white border border-gray-200 rounded flex items-center justify-center text-gray-600 shadow-sm">
                        <span class="material-symbols-outlined">description</span>
                    </div>
                    <div class="flex flex-col overflow-hidden">
                        <p class="text-sm font-medium text-black truncate">Payment Receipt</p>
                        <p class="text-xs text-gray-500">Manual Verification Required</p>
                    </div>
                </div>
            </div>
            <div class="flex gap-2 mt-2">
                <button @click="showVerification = false"
                    class="flex-1 h-9 rounded bg-white border border-gray-300 text-black text-xs font-bold hover:bg-gray-50 transition-colors uppercase tracking-wide">Later</button>

                <form class="flex-1" method="POST" :action="'/admin/bookings/' + verifyingBooking?.id + '/verify'">
                    @csrf
                    <button type="submit"
                        class="w-full h-9 rounded bg-black text-white text-xs font-bold hover:bg-gray-800 transition-colors uppercase tracking-wide shadow-lg">Approve</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Booking Detail Modal -->
    <div x-show="showBookingDetail" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="showBookingDetail = false"></div>

        <!-- Modal Content -->
        <div class="flex items-center justify-center min-h-screen p-4">
            <div x-show="showBookingDetail" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="transform opacity-0 scale-95"
                x-transition:enter-end="transform opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="transform opacity-100 scale-100"
                x-transition:leave-end="transform opacity-0 scale-95"
                class="relative bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-auto ring-1 ring-black/5">

                <!-- Header -->
                <div
                    class="flex items-center justify-between p-6 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white">
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-primary rounded-lg">
                            <span class="material-symbols-outlined text-black text-2xl">receipt_long</span>
                        </div>
                        <div>
                            <h2 class="text-xl font-black text-black uppercase tracking-tight">Booking Details</h2>
                            <p class="text-xs text-gray-500 uppercase tracking-wider mt-0.5"
                                x-text="'#' + (selectedBooking?.id || '')"></p>
                        </div>
                    </div>
                    <button @click="showBookingDetail = false"
                        class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                        <span class="material-symbols-outlined text-gray-400 hover:text-black">close</span>
                    </button>
                </div>

                <!-- Content -->
                <div class="p-6 space-y-6 max-h-[70vh] overflow-y-auto">

                    <!-- Customer Info -->
                    <div class="bg-gray-50 rounded-xl p-5 border border-gray-200">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-4">Customer Information
                        </h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Name</p>
                                <p class="font-bold text-black" x-text="selectedBooking?.user?.name || 'N/A'"></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Email</p>
                                <p class="font-medium text-black text-sm"
                                    x-text="selectedBooking?.user?.email || 'N/A'"></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Phone</p>
                                <p class="font-medium text-black"
                                    x-text="selectedBooking?.user?.phone_number || 'N/A'"></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Country</p>
                                <p class="font-medium text-black" x-text="selectedBooking?.user?.country || 'N/A'">
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Tour Package Info -->
                    <div class="bg-gray-50 rounded-xl p-5 border border-gray-200">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-4">Tour Package</h3>
                        <div class="flex items-start gap-4">
                            <div class="w-24 h-24 rounded-lg bg-gray-300 shrink-0 overflow-hidden"
                                x-show="selectedBooking?.tour_package?.cover_image">
                                <img :src="selectedBooking?.tour_package?.cover_image ? '/storage/' + selectedBooking
                                        .tour_package.cover_image : ''"
                                    class="w-full h-full object-cover" alt="Tour Image">
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-black text-lg mb-2"
                                    x-text="selectedBooking?.tour_package?.name || 'N/A'"></h4>
                                <div class="flex items-center gap-2 text-gray-600 mb-2">
                                    <span class="material-symbols-outlined text-[18px]">location_on</span>
                                    <span class="text-sm"
                                        x-text="selectedBooking?.tour_package?.location || 'N/A'"></span>
                                </div>
                                <div class="flex items-center gap-2 text-gray-600">
                                    <span class="material-symbols-outlined text-[18px]">schedule</span>
                                    <span class="text-sm"
                                        x-text="(selectedBooking?.tour_package?.duration || 'N/A') + ' Days'"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Booking Details -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                            <p class="text-xs text-gray-500 mb-2 uppercase tracking-wider">Booking Date</p>
                            <p class="font-bold text-black"
                                x-text="selectedBooking?.booking_date ? new Date(selectedBooking.booking_date).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' }) : 'N/A'">
                            </p>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                            <p class="text-xs text-gray-500 mb-2 uppercase tracking-wider">Status</p>
                            <span x-show="selectedBooking?.status === 'confirmed'"
                                class="inline-flex items-center px-3 py-1 rounded-full bg-green-100 text-green-800 text-xs font-bold uppercase">
                                Confirmed
                            </span>
                            <span x-show="selectedBooking?.status === 'pending'"
                                class="inline-flex items-center px-3 py-1 rounded-full bg-yellow-100 text-yellow-800 text-xs font-bold uppercase">
                                Pending
                            </span>
                            <span x-show="selectedBooking?.status === 'cancelled'"
                                class="inline-flex items-center px-3 py-1 rounded-full bg-red-100 text-red-800 text-xs font-bold uppercase">
                                Cancelled
                            </span>
                        </div>
                    </div>

                    <!-- Payment Info -->
                    <div class="bg-gradient-to-br from-black to-gray-800 rounded-xl p-6 text-white">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-xs uppercase tracking-widest text-gray-400">Total Amount</span>
                            <span class="material-symbols-outlined text-primary">payments</span>
                        </div>
                        <p class="text-4xl font-black tracking-tight">
                            IDR <span
                                x-text="selectedBooking?.total_price ? Number(selectedBooking.total_price).toLocaleString() : '0'"></span>
                        </p>
                    </div>
                </div>

                <!-- Footer -->
                <div class="flex gap-3 p-6 border-t border-gray-200 bg-gray-50">
                    <button @click="showBookingDetail = false"
                        class="flex-1 px-4 py-3 rounded-lg border border-gray-300 bg-white text-black font-bold text-sm hover:bg-gray-100 transition-colors uppercase tracking-wide">
                        Close
                    </button>
                    <button
                        class="flex-1 px-4 py-3 rounded-lg bg-black text-white font-bold text-sm hover:bg-gray-800 transition-colors uppercase tracking-wide shadow-lg">
                        Print Receipt
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection