@extends('layout-admins.layout')

@section('content')
<!-- ApexCharts -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Booking -->
    <div
        class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm flex flex-col justify-between group hover:border-primary/50 transition-colors relative overflow-hidden">
        <div class="flex justify-between items-start mb-2 relative z-10">
            <div>
                <p class="text-sm font-medium text-gray-500">Total Booking</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($totalBookings) }}</h3>
            </div>
            <div class="p-2 bg-green-50 rounded-lg text-green-600">
                <span class="material-symbols-outlined">trending_up</span>
            </div>
        </div>

        <!-- Chart Container -->
        <div id="bookingChart" class="-ml-4 -mb-6" style="min-height: 100px;"></div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var options = {
                    series: [{
                        name: 'Bookings',
                        data: @json($chartData)
                    }],
                    chart: {
                        type: 'area',
                        height: 100,
                        sparkline: {
                            enabled: true
                        }
                    },
                    stroke: {
                        curve: 'smooth',
                        width: 2,
                        colors: ['#22c55e'] // green-500
                    },
                    fill: {
                        type: 'gradient',
                        gradient: {
                            shadeIntensity: 1,
                            opacityFrom: 0.4,
                            opacityTo: 0.05,
                            stops: [0, 100],
                            colorStops: [{
                                    offset: 0,
                                    color: '#22c55e',
                                    opacity: 0.4
                                },
                                {
                                    offset: 100,
                                    color: '#22c55e',
                                    opacity: 0.05
                                }
                            ]
                        }
                    },
                    tooltip: {
                        fixed: {
                            enabled: false
                        },
                        x: {
                            show: false
                        },
                        y: {
                            title: {
                                formatter: function(seriesName) {
                                    return ''
                                }
                            }
                        },
                        marker: {
                            show: false
                        }
                    }
                };

                var chart = new ApexCharts(document.querySelector("#bookingChart"), options);
                chart.render();
            });
        </script>
    </div>

    <!-- Total Revenue -->
    <div
        class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm flex flex-col justify-between group hover:border-primary/50 transition-colors">
        <div class="flex justify-between items-start mb-4">
            <div>
                <p class="text-sm font-medium text-gray-500">Total Revenue</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-1">IDR {{ number_format($totalRevenue) }}</h3>
            </div>
            <div class="p-2 bg-gray-50 rounded-lg text-gray-600">
                <span class="material-symbols-outlined">payments</span>
            </div>
        </div>
        <p class="text-sm text-green-600 font-medium flex items-center">
            <span class="material-symbols-outlined text-base mr-1">arrow_upward</span>
            5.4% <span class="text-gray-400 font-normal ml-1">vs last month</span>
        </p>
    </div>

    <!-- Most Popular Package -->
    <div
        class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex items-center gap-4 group hover:border-primary/50 transition-colors">
        @if ($popularPackage)
        <div class="h-20 w-20 rounded-lg bg-cover bg-center shrink-0" data-alt="{{ $popularPackage->name }}"
            style="background-image: url('{{ Storage::url($popularPackage->cover_image) }}');">
        </div>
        <div class="flex flex-col">
            <p class="text-xs font-semibold text-primary uppercase tracking-wider mb-1">Most Popular</p>
            <h3 class="text-lg font-bold text-gray-900 leading-tight line-clamp-2">{{ $popularPackage->name }}</h3>
            <p class="text-sm text-gray-500 mt-1">{{ $popularPackage->bookings_count }} Bookings</p>
        </div>
        @else
        <div class="h-20 w-20 rounded-lg bg-gray-200 shrink-0 flex items-center justify-center">
            <span class="material-symbols-outlined text-gray-400">landscape</span>
        </div>
        <div class="flex flex-col">
            <p class="text-xs font-semibold text-primary uppercase tracking-wider mb-1">Most Popular</p>
            <h3 class="text-lg font-bold text-gray-900 leading-tight">No Data Yet</h3>
            <p class="text-sm text-gray-500 mt-1">0 Bookings</p>
        </div>
        @endif
    </div>

    <!-- Pending Payments -->
    <div
        class="bg-white p-6 rounded-xl border border-l-4 border-l-primary border-y-gray-100 border-r-gray-100 shadow-sm flex flex-col justify-between relative overflow-hidden">
        <div class="absolute -right-4 -top-4 opacity-10">
            <span class="material-symbols-outlined text-9xl text-primary">warning</span>
        </div>
        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="h-2 w-2 rounded-full bg-primary animate-pulse"></span>
                <p class="text-sm font-medium text-gray-500">Pending Payments</p>
            </div>
            <h3 class="text-3xl font-bold text-gray-900">{{ number_format($pendingPayments) }}</h3>
        </div>
        <button
            class="mt-4 text-sm font-medium text-gray-900 hover:text-primary transition-colors flex items-center gap-1 w-fit">
            Review Orders <span class="material-symbols-outlined text-sm">arrow_forward</span>
        </button>
    </div>
</div>
<div class="flex flex-col items-center gap-8 w-full">
    <div class="w-[90%] bg-white rounded-xl border border-gray-200 shadow-sm flex flex-col overflow-hidden h-fit">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <h2 class="text-lg font-bold text-gray-900">Live Booking Feed</h2>
                <span class="flex h-3 w-3 relative">
                    <span
                        class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-primary"></span>
                </span>
            </div>
            <button class="text-sm text-gray-500 hover:text-gray-900 font-medium">View All</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100">
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Customer</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Package</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">
                            Payment</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($bookings as $booking)
                    <tr class="group hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <div
                                    class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center text-xs font-bold text-gray-600">
                                    {{ $booking->user ? $booking->user->initials() : '?' }}
                                </div>
                                <div class="flex flex-col">
                                    <span
                                        class="text-sm font-medium text-gray-900">{{ $booking->user->name ?? 'Unknown User' }}</span>
                                    <span class="text-xs text-gray-500">ID: #{{ $booking->id }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex flex-col">
                                <span
                                    class="text-sm text-gray-900 font-medium">{{ $booking->tourPackage->name ?? 'Unknown Tour' }}</span>
                                <span class="text-xs text-gray-500">{{ $booking->tourPackage ? ($booking->tourPackage->duration . ' • ' . $booking->tourPackage->location) : 'N/A' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $booking->booking_date->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if ($booking->status == 'confirmed')
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                Confirmed
                            </span>
                            @elseif($booking->status == 'pending')
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                Pending
                            </span>
                            @else
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                {{ ucfirst($booking->status) }}
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            <span class="text-sm font-bold text-gray-900">{{ $booking->formatted_price }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="w-[90%] bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-gray-900">Review Approval</h3>
            <div class="bg-primary/20 text-black text-xs px-2 py-1 rounded font-bold">{{ $testimonials->count() }} New
            </div>
        </div>
        <div class="space-y-4">
            @foreach ($testimonials as $testimonial)
            <div class="flex gap-3 items-start p-3 bg-gray-50 rounded-lg border border-gray-100">
                <div class="h-8 w-8 rounded-full bg-gray-300 bg-cover shrink-0" data-alt="{{ $testimonial->name }}"
                    style="background-image: url('{{ Storage::url($testimonial->photo) }}')">
                </div>
                <div class="flex-1">
                    <div class="flex justify-between items-start mb-1">
                        <span class="text-sm font-semibold text-gray-900">{{ $testimonial->name }}</span>
                        <div class="flex text-yellow-400">
                            @for ($i = 0; $i < 5; $i++)
                                @if ($i < $testimonial->rating)
                                <span class="material-symbols-outlined text-[14px]"
                                    style="font-variation-settings: 'FILL' 1">star</span>
                                @else
                                <span class="material-symbols-outlined text-[14px]"
                                    style="font-variation-settings: 'FILL' 0">star</span>
                                @endif
                                @endfor
                        </div>
                    </div>
                    <p class="text-xs text-gray-600 mb-2 line-clamp-2">"{{ $testimonial->review }}"</p>
                    <div class="flex items-center justify-between">
                        <span
                            class="text-[10px] text-gray-400">{{ $testimonial->created_at->diffForHumans() }}</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input {{ $testimonial->is_featured ? 'checked' : '' }} class="sr-only peer"
                                type="checkbox" value="" disabled />
                            <div
                                class="relative w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary">
                            </div>
                            <span class="ms-2 text-xs font-medium text-gray-900">Show</span>
                        </label>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
<div class="mt-8">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-lg font-bold text-gray-900">Management Overview: Destinations</h2>
        <a href="{{ route('admin.destinations.create') }}"
            class="bg-black hover:bg-gray-800 text-white text-sm font-medium py-2 px-4 rounded-lg transition-colors flex items-center gap-2">
            <span class="material-symbols-outlined text-sm">add</span> Add New Destination
        </a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($destinations as $destination)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden group">
            <div class="relative h-48 bg-cover bg-center" data-alt="{{ $destination->name }}"
                style="background-image: url('{{ Storage::url($destination->cover_image) }}');">
                <div
                    class="absolute top-3 left-3 bg-black/70 backdrop-blur-sm text-white text-xs font-bold px-3 py-1 rounded-full">
                    {{ $destination->duration_days }} Days
                </div>
                <div
                    class="absolute top-3 right-3 bg-white p-1.5 rounded-full shadow-md opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer hover:text-primary">
                    <a href="{{ route('admin.destinations.edit', $destination->id) }}"
                        class="material-symbols-outlined text-sm block">edit</a>
                </div>
            </div>
            <div class="p-4">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="font-bold text-gray-900 text-lg">{{ $destination->name }}</h3>
                    <span
                        class="text-primary font-bold bg-black px-2 py-0.5 rounded text-sm">{{ $destination->country }}</span>
                </div>
                <div class="flex gap-2 mb-4 flex-wrap">
                    @if ($destination->facilities)
                    @foreach (array_slice($destination->facilities, 0, 3) as $facility)
                    <span
                        class="bg-gray-100 text-gray-600 text-[10px] px-2 py-1 rounded font-medium flex items-center gap-1">
                        <span class="material-symbols-outlined text-[10px]">check_circle</span>
                        {{ $facility }}
                    </span>
                    @endforeach
                    @endif
                </div>
                <div class="flex justify-between items-center text-xs text-gray-500 border-t border-gray-100 pt-3">
                    <span>{{ $destination->region }}</span>
                    <span class="flex items-center gap-1">
                        <div class="w-2 h-2 rounded-full bg-green-500"></div> Active
                    </span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<div class="mt-8">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-lg font-bold text-gray-900">Management Overview: Tour Packages</h2>
        <a href="{{ route('admin.packages.create') }}"
            class="bg-black hover:bg-gray-800 text-white text-sm font-medium py-2 px-4 rounded-lg transition-colors flex items-center gap-2">
            <span class="material-symbols-outlined text-sm">add</span> Add New Package
        </a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($packages as $package)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden group">
            <div class="relative h-48 bg-cover bg-center" data-alt="{{ $package->name }}"
                style="background-image: url('{{ Storage::url($package->cover_image) }}');">
                <div
                    class="absolute top-3 left-3 bg-black/70 backdrop-blur-sm text-white text-xs font-bold px-3 py-1 rounded-full">
                    {{ $package->duration }}
                </div>
                <div
                    class="absolute top-3 right-3 bg-white p-1.5 rounded-full shadow-md opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer hover:text-primary">
                    <a href="{{ route('admin.packages.edit', $package->id) }}"
                        class="material-symbols-outlined text-sm block">edit</a>
                </div>
            </div>
            <div class="p-4">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="font-bold text-gray-900 text-lg">{{ $package->name }}</h3>
                    <span class=" font-bold  px-2 py-0.5 rounded text-sm">{{ $package->formatted_price }}</span>
                </div>
                <div class="flex gap-2 mb-4 flex-wrap">
                    @if ($package->facilities)
                    @foreach (array_slice($package->facilities, 0, 3) as $facility)
                    <span
                        class="bg-gray-100 text-gray-600 text-[10px] px-2 py-1 rounded font-medium flex items-center gap-1">
                        <span class="material-symbols-outlined text-[10px]">check_circle</span>
                        {{ $facility }}
                    </span>
                    @endforeach
                    @endif
                </div>
                <div class="flex justify-between items-center text-xs text-gray-500 border-t border-gray-100 pt-3">
                    <span>{{ $package->max_group_size }} Spots</span>
                    <span class="flex items-center gap-1">
                        <div
                            class="w-2 h-2 rounded-full {{ $package->status === 'active' ? 'bg-green-500' : 'bg-red-500' }}">
                        </div> {{ ucfirst($package->status) }}
                    </span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection