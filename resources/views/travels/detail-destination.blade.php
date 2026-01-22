@extends('layout-travels.layout')

@section('content')
    <main class="flex-grow flex flex-col" x-data="{ videoOpen: false, videoSrc: 'https://www.youtube.com/embed/_1_UuzM7TDI?autoplay=1' }">
        <section class="relative w-full px-6 py-12 lg:px-20 lg:py-20 border-b border-black/5">
            <div class="max-w-7xl mx-auto w-full">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div class="flex flex-col gap-6 z-10">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-black/10 w-fit">
                            <span class="material-symbols-outlined text-contrast text-sm">public</span>
                            <span
                                class="text-xs font-bold uppercase tracking-widest text-gray-500">{{ $destination->country }}</span>
                        </div>
                        <h1 class="text-6xl md:text-8xl font-black leading-[0.9] tracking-tighter text-contrast uppercase">
                            {{ $destination->name }}<span class="text-primary">.</span>
                        </h1>
                        <p
                            class="text-lg md:text-xl text-gray-600 max-w-md font-body leading-relaxed border-l-2 border-primary pl-6">
                            {{ $destination->tagline ?? $destination->description }}
                        </p>
                        <div class="flex flex-wrap gap-4 pt-4">
                            <a href="#tours"
                                class="h-12 px-8 bg-primary hover:bg-contrast hover:text-white text-contrast font-bold rounded-lg transition-colors flex items-center gap-2">
                                Explore Tours
                                <span class="material-symbols-outlined text-sm">arrow_downward</span>
                            </a>

                        </div>
                    </div>
                    <div class="relative h-[400px] lg:h-[600px] w-full rounded-lg overflow-hidden group">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-white via-transparent to-transparent z-10 opacity-30">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent z-10">
                        </div>
                        <div class="w-full h-full bg-cover bg-center transition-transform duration-700 group-hover:scale-105"
                            style="background-image: url('{{ $destination->cover_image ? Storage::url($destination->cover_image) : asset('img/asset-foto/banner-dashboard.png') }}');">
                        </div>
                        <div class="absolute bottom-6 left-6 z-20">
                            <p class="text-white font-bold text-sm tracking-widest uppercase">{{ $destination->region }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="w-full px-6 py-16 lg:px-20 bg-white" id="tours">
            <div class="max-w-7xl mx-auto w-full">
                <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
                    <div>
                        <h2 class="text-4xl md:text-5xl font-black text-contrast uppercase tracking-tight mb-2">Curated
                            Tours
                        </h2>
                        <p class="text-gray-600">Handpicked experiences guided by locals.</p>
                    </div>
                    <a href="{{ route('travels.tours') }}"
                        class="text-contrast font-bold hover:text-gray-600 transition-colors flex items-center gap-1 border-b-2 border-primary pb-1">
                        View All Tours <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
                <div class="flex flex-col gap-6">
                    @forelse($tours as $tour)
                        <div
                            class="group relative flex flex-col md:flex-row bg-white rounded-xl overflow-hidden border border-black/10 hover:border-contrast transition-all shadow-sm hover:shadow-md">
                            <div class="w-full md:w-2/5 h-64 md:h-auto bg-cover bg-center"
                                style="background-image: url('{{ $tour->cover_image ? Storage::url($tour->cover_image) : asset('img/asset-foto/banner-dashboard.png') }}');">
                                @if ($tour->promotional_label)
                                    <div
                                        class="absolute top-4 left-4 bg-primary text-contrast text-xs font-bold px-3 py-1 rounded uppercase tracking-wider">
                                        {{ $tour->promotional_label }}</div>
                                @endif
                            </div>
                            <div class="flex-1 p-6 md:p-8 flex flex-col justify-between gap-6">
                                <div>
                                    <div class="flex justify-between items-start mb-2">
                                        <h3
                                            class="text-2xl font-bold text-contrast group-hover:text-gray-600 transition-colors">
                                            {{ $tour->name }}</h3>
                                        <p class="text-xl font-bold text-contrast">IDR {{ number_format($tour->price, 0) }}
                                        </p>
                                    </div>
                                    <p class="text-gray-600 text-sm leading-relaxed mb-4">
                                        {{ Str::limit($tour->description, 150) }}</p>
                                    <div class="flex gap-4 text-xs font-medium text-gray-500 uppercase tracking-wide">
                                        <span class="flex items-center gap-1"><span
                                                class="material-symbols-outlined text-sm">schedule</span>
                                            {{ $tour->duration }}</span>
                                        <span class="flex items-center gap-1"><span
                                                class="material-symbols-outlined text-sm">group</span> Max
                                            {{ $tour->max_group_size }}</span>
                                        <span class="flex items-center gap-1"><span
                                                class="material-symbols-outlined text-sm">category</span>
                                            {{ $tour->type }}</span>
                                    </div>
                                </div>
                                <div class="flex items-end justify-between border-t border-black/10 pt-6">
                                    <div class="flex -space-x-2">
                                        <!-- Placeholder for guide avatars or review stars if available in future -->
                                        <div class="flex items-center gap-2">
                                            <span class="material-symbols-outlined text-yellow-500 text-sm">star</span>
                                            <span class="text-contrast text-sm font-bold">5.0</span>
                                        </div>
                                    </div>
                                    <a href="{{ route('travels.itinerary', $tour->slug) }}"
                                        class="bg-contrast hover:bg-primary hover:text-contrast text-white px-5 py-2 rounded-lg font-bold text-sm transition-all text-center flex items-center justify-center">View
                                        Itinerary</a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                            <span class="material-symbols-outlined text-4xl text-gray-300 mb-2">tour</span>
                            <h3 class="text-lg font-bold text-gray-900">No Tours Available Yet</h3>
                            <p class="text-gray-500 text-sm">We are currently curating experiences for
                                {{ $destination->name }}.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
        @if ($testimonials->count() > 0)
            <section class="w-full px-6 py-16 lg:px-20 bg-white">
                <div class="max-w-7xl mx-auto w-full">
                    <div class="mb-10 text-center">
                        <span
                            class="text-contrast font-bold uppercase tracking-widest text-xs mb-2 block border-b-2 border-primary inline-block pb-1">Through
                            the Lens</span>
                        <h2 class="text-4xl font-black text-contrast uppercase tracking-tight">Captured Moments</h2>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 auto-rows-[200px]">
                        @foreach ($testimonials as $testimonial)
                            @php
                                $gridClass = match ($loop->index) {
                                    0 => 'col-span-2 row-span-2',
                                    1 => 'col-span-1 row-span-1',
                                    2 => 'col-span-1 row-span-2',
                                    3 => 'col-span-1 row-span-1',
                                    default => 'hidden',
                                };
                                $imageUrl = Str::startsWith($testimonial->photo, 'http')
                                    ? $testimonial->photo
                                    : Storage::url($testimonial->photo);
                            @endphp
                            <div class="{{ $gridClass }} relative group overflow-hidden rounded-lg">
                                <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                                    data-alt="{{ $testimonial->name }}'s photo"
                                    style="background-image: url('{{ $imageUrl }}');">
                                </div>
                                <div class="absolute inset-0 bg-black/20 group-hover:bg-black/0 transition-colors"></div>
                                <div
                                    class="absolute bottom-0 left-0 right-0 p-4 bg-linear-to-t from-black/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end justify-between">
                                    <p class="text-white text-xs font-bold truncate">{{ $testimonial->name }}</p>
                                    <div class="flex text-[10px] text-primary gap-0.5">
                                        @for ($i = 0; $i < $testimonial->rating; $i++)
                                            <span class="material-symbols-outlined text-[10px] filled">star</span>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    </main>
@endsection
