@extends('layout-travels.layout')

@section('content')
    <main class="pt-10">
        <div class="relative w-full h-[65vh] min-h-[500px] flex items-end">
            <div class="absolute inset-0 z-0">
                <div
                    class="absolute inset-0 bg-gradient-to-t from-background-main via-background-main/60 to-transparent z-10">
                </div>
                <div class="w-full h-full bg-cover bg-center" data-alt="{{ $tour->name }}"
                    style="background-image: url('{{ $tour->cover_image ? Storage::url($tour->cover_image) : asset('img/asset-foto/banner-dashboard.png') }}');">
                </div>
            </div>
            <div class="relative z-20 max-w-7xl mx-auto w-full px-6 pb-12">
                <div class="flex flex-col md:flex-row items-end justify-between gap-6">
                    <div class="max-w-3xl">
                        <div class="flex items-center gap-3 mb-4">
                            @if ($tour->promotional_label)
                                <span
                                    class="bg-primary text-black text-xs font-bold px-3 py-1 rounded uppercase tracking-wider">
                                    {{ $tour->promotional_label }}
                                </span>
                            @endif
                            <span class="text-text-muted text-sm font-medium flex items-center gap-1">
                                <span class="material-symbols-outlined text-[18px] text-black">location_on</span>
                                {{ $tour->location }}
                            </span>
                        </div>
                        <h1
                            class="text-5xl md:text-7xl font-black leading-[0.9] tracking-tight text-text-main mb-4 uppercase">
                            {{ $tour->name }}
                        </h1>
                        <p class="text-lg text-text-muted max-w-xl leading-relaxed">
                            {{ $tour->duration }} - {{ Str::limit($tour->description, 100) }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div class="sticky top-[73px] z-40 bg-white border-b border-border-light hidden md:block">
            <div class="max-w-7xl mx-auto px-6">
                <div class="flex items-center gap-8 h-14">
                    <a class="text-sm font-bold text-black border-b-2 border-primary h-full flex items-center"
                        href="#overview">Overview</a>
                    <a class="text-sm font-medium text-text-muted hover:text-black h-full flex items-center transition-colors"
                        href="#itinerary">Itinerary</a>
                    <a class="text-sm font-medium text-text-muted hover:text-black h-full flex items-center transition-colors"
                        href="#booking">Booking</a>
                </div>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-6 py-12 grid grid-cols-1 lg:grid-cols-[1fr_380px] gap-12">
            <div class="flex flex-col gap-16">
                <section class="space-y-8" id="overview">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div
                            class="bg-surface-light border border-border-light p-4 rounded-lg flex flex-col items-start gap-2">
                            <span class="material-symbols-outlined text-black text-[28px]">calendar_today</span>
                            <div>
                                <p class="text-xs text-text-muted uppercase tracking-wider">Duration</p>
                                <p class="font-bold text-lg text-black">{{ $tour->duration }}</p>
                            </div>
                        </div>
                        <div
                            class="bg-surface-light border border-border-light p-4 rounded-lg flex flex-col items-start gap-2">
                            <span class="material-symbols-outlined text-black text-[28px]">groups</span>
                            <div>
                                <p class="text-xs text-text-muted uppercase tracking-wider">Group Size</p>
                                <p class="font-bold text-lg text-black">Max {{ $tour->max_group_size }}</p>
                            </div>
                        </div>
                        <div
                            class="bg-surface-light border border-border-light p-4 rounded-lg flex flex-col items-start gap-2">
                            <span class="material-symbols-outlined text-black text-[28px]">category</span>
                            <div>
                                <p class="text-xs text-text-muted uppercase tracking-wider">Type</p>
                                <p class="font-bold text-lg text-black">{{ $tour->type }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="prose prose-lg max-w-none text-text-muted">
                        <h3 class="text-2xl font-bold text-black mb-4">About the Experience</h3>
                        <p class="text-text-muted">
                            {{ $tour->description }}
                        </p>
                    </div>
                </section>
                <section id="itinerary">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-2xl font-bold text-black">Daily Schedule</h3>
                    </div>
                    <div class="relative pl-4 border-l border-border-light space-y-12">
                        @if (is_array($tour->itinerary) && count($tour->itinerary) > 0)
                            @foreach ($tour->itinerary as $day)
                                <div class="relative pl-8">
                                    <div
                                        class="absolute -left-[21px] top-1 size-3 rounded-full bg-primary ring-4 ring-white">
                                    </div>
                                    <div class="flex flex-col gap-4">
                                        <div>
                                            <span
                                                class="text-black font-bold text-sm tracking-widest uppercase mb-1 block">Day
                                                {{ $day['day'] }}</span>
                                            <h4 class="text-xl font-bold text-black">{{ $day['title'] }}</h4>
                                        </div>
                                        <div class="bg-surface-light rounded-lg p-5 border border-border-light">
                                            <p class="text-text-muted">
                                                {{ $day['description'] }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p class="text-text-muted">Itinerary details coming soon.</p>
                        @endif
                    </div>
                </section>

                @if ($tour->facilities)
                    @php
                        $availableFacilities = [
                            ['id' => 'wifi', 'icon' => 'wifi', 'label' => 'WiFi'],
                            ['id' => 'desk', 'icon' => 'desk', 'label' => 'Workspace'],
                            ['id' => 'meals', 'icon' => 'restaurant', 'label' => 'Meals'],
                            ['id' => 'transport', 'icon' => 'directions_bus', 'label' => 'Transport'],
                            ['id' => 'hiking', 'icon' => 'hiking', 'label' => 'Hiking'],
                            ['id' => 'guide', 'icon' => 'face', 'label' => 'Guide'],
                            ['id' => 'hotel', 'icon' => 'hotel', 'label' => 'Hotel'],
                            ['id' => 'translation', 'icon' => 'translate', 'label' => 'Translation'],
                        ];

                        $included = $tour->facilities ?? [];
                        $excluded = array_filter($availableFacilities, function ($facility) use ($included) {
                            return !in_array($facility['id'], $included);
                        });
                        $includedDetails = array_filter($availableFacilities, function ($facility) use ($included) {
                            return in_array($facility['id'], $included);
                        });
                    @endphp

                    <section class="bg-surface-light rounded-xl border  overflow-hidden">
                        <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-border-light">
                            <!-- Included -->
                            <div class="p-8">
                                <h4 class="text-lg font-bold text-black mb-6 flex items-center gap-2">
                                    <span class="material-symbols-outlined text-green-600">check_circle</span>
                                    Included
                                </h4>
                                <div class="space-y-4">
                                    @foreach ($includedDetails as $facility)
                                        <div class="flex items-center gap-3">
                                            <span class="material-symbols-outlined text-green-600 text-[20px]">check</span>
                                            <span
                                                class="text-sm font-bold text-gray-700 capitalize group flex items-center gap-2">
                                                {{ $facility['label'] }}
                                                <span
                                                    class="material-symbols-outlined text-gray-300 text-[16px]">{{ $facility['icon'] }}</span>
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Excluded -->
                            <div class="p-8 bg-gray-50/50">
                                <h4 class="text-lg font-bold text-text-muted mb-6 flex items-center gap-2">
                                    <span class="material-symbols-outlined text-red-400">cancel</span>
                                    Excluded
                                </h4>
                                <div class="space-y-4">
                                    @foreach ($excluded as $facility)
                                        <div class="flex items-center gap-3 opacity-60">
                                            <span class="material-symbols-outlined text-red-400 text-[20px]">close</span>
                                            <span
                                                class="text-sm font-medium text-text-muted capitalize group flex items-center gap-2 decoration-slice">
                                                {{ $facility['label'] }}
                                                <span
                                                    class="material-symbols-outlined text-gray-300 text-[16px]">{{ $facility['icon'] }}</span>
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </section>
                @endif
            </div>

            <div class="relative" id="booking">
                <div class="sticky top-32 flex flex-col gap-6 w-full ">
                    <div class=" bg-white border border-border-light rounded-xl p-6 shadow-xl ">
                        <div class=" items-end justify-between mb-6 border-b border-border-light pb-6">
                            <div>
                                <div class="flex items-center gap-2 justify-between mb-1 w-full">
                                    <p class="text-text-muted text-sm mb-1">Starting from</p>
                                    <div
                                        class="flex items-center gap-1 bg-green-50 text-green-700 px-2 py-1 rounded text-xs font-bold border border-green-200">
                                        <span class="material-symbols-outlined text-[14px]">check</span>
                                        {{ ucfirst($tour->status) }}
                                    </div>
                                </div>
                                <div class="flex items-baseline gap-1">
                                    <span class="text-3xl font-bold text-black">IDR
                                        {{ number_format($tour->price, 0) }}</span>
                                    <span class="text-gray-500 text-sm">/ person</span>
                                </div>
                            </div>

                        </div>
                        <form class="flex flex-col gap-4">
                            <div class="flex justify-between items-center py-4 text-sm">
                                <span class="text-text-muted">Total (IDR)</span>
                                <span class="font-bold text-xl text-black">IDR {{ number_format($tour->price, 0) }}</span>
                            </div>
                            @auth
                                <a href="{{ route('travels.payment', $tour->slug) }}"
                                    class="w-full bg-primary hover:bg-[#e6e205] text-black font-bold text-lg py-4 rounded-lg shadow-[0_4px_0_#bdbc04] active:shadow-none active:translate-y-[4px] transition-all uppercase tracking-wide text-center block">
                                    Request Booking
                                </a>
                            @else
                                <div
                                    class="w-full bg-gray-300 text-gray-500 font-bold text-lg py-4 rounded-lg cursor-not-allowed uppercase tracking-wide text-center block">
                                    Login to Book
                                </div>
                                <p class="text-[10px] text-center mt-2 text-text-muted font-bold uppercase tracking-wider">
                                    Please <a href="{{ route('login') }}" class="text-black hover:underline">login</a> to
                                    continue your adventure</p>
                            @endauth
                            <p class="text-center text-xs text-text-muted mt-2">
                                No payment required today. You'll receive a confirmation email within 24 hours.
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
