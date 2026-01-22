@extends('layout-travels.layout')

@section('content')
<!-- Hero Section -->
<section class="relative flex min-h-screen w-full items-center justify-center bg-cover bg-center px-4 py-20 md:px-10"
    data-alt="Expansive mountain landscape with hikers looking out at a sunrise"
    style="background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('{{ asset('img/asset-foto/banner-dashboard.png') }}');">
    <div class="w-full max-w-7xl mx-auto">
        <div class="flex max-w-5xl flex-col items-center gap-8 text-center mx-auto">
            <h1 class=" w-4/5 text-2xl font-black leading-[1.1] tracking-tighter text-white sm:text-3xl md:text-7xl">
                Plan Your Perfect Getaway and Explore <span class="text-primary italic">Beautiful Destinations</span>
            </h1>
            <h2 class="text-lg font-medium text-white/90 md:text-2xl max-w-3xl leading-relaxed">
                Discover hand-picked travel experiences designed for comfort, safety, and unforgettable memories.
            </h2>

            <!-- Search Widget -->
            <div
                class="mt-8 w-full max-w-6xl rounded-4xl bg-white/15 backdrop-blur-2xl border border-white/20 p-4 shadow-[0_30px_100px_rgba(0,0,0,0.5)] mx-auto group transition-all hover:bg-white/20">
                <div
                    class="flex flex-col gap-4 md:flex-row md:items-center bg-white dark:bg-[#121212] rounded-3xl p-2 md:p-1 overflow-hidden">
                    <!-- Location Input -->
                    <div
                        class="flex flex-[1.5] items-center p-4 hover:bg-gray-50 dark:hover:bg-white/5 transition-colors group/input">
                        <div
                            class="flex items-center justify-center w-12 h-12 rounded-full bg-primary/10 text-primary mr-4 group-hover/input:scale-110 transition-transform">
                            <span class="material-symbols-outlined text-2xl">location_on</span>
                        </div>
                        <div class="flex flex-col text-left">
                            <span class="text-[10px] font-black uppercase tracking-widest text-gray-400">Location</span>
                            <select
                                class="w-full border-none bg-transparent p-0 text-base font-bold text-dark-text dark:text-white focus:ring-0 cursor-pointer appearance-none">
                                <option value="" disabled selected>Where are you going?</option>
                                <option value="Bali">Bali, Indonesia</option>
                                <option value="Paris">Paris, France</option>
                                <option value="Kyoto">Kyoto, Japan</option>
                                <option value="Swiss">Interlaken, Switzerland</option>
                                <option value="Dubai">Dubai, UAE</option>
                            </select>
                        </div>
                    </div>

                    <!-- Divider -->
                    <div class="hidden md:block w-px h-12 bg-gray-100 dark:bg-gray-800"></div>

                    <!-- Date Input -->
                    <div
                        class="flex flex-1 items-center p-4 hover:bg-gray-50 dark:hover:bg-white/5 transition-colors group/input">
                        <div
                            class="flex items-center justify-center w-12 h-12 rounded-full bg-primary/10 text-primary mr-4 group-hover/input:scale-110 transition-transform">
                            <span class="material-symbols-outlined text-2xl">calendar_month</span>
                        </div>
                        <div class="flex flex-col text-left">
                            <span class="text-[10px] font-black uppercase tracking-widest text-gray-400">Date</span>
                            <input
                                class="w-full border-none bg-transparent p-0 text-base font-bold text-dark-text dark:text-white focus:ring-0 cursor-pointer"
                                type="text" placeholder="Add dates" onfocus="(this.type='date')" />
                        </div>
                    </div>

                    <!-- Divider -->
                    <div class="hidden md:block w-px h-12 bg-gray-100 dark:bg-gray-800"></div>

                    <!-- Guests Input -->
                    <div
                        class="flex flex-1 items-center p-4 hover:bg-gray-50 dark:hover:bg-white/5 transition-colors group/input">
                        <div
                            class="flex items-center justify-center w-12 h-12 rounded-full bg-primary/10 text-primary mr-4 group-hover/input:scale-110 transition-transform">
                            <span class="material-symbols-outlined text-2xl">group</span>
                        </div>
                        <div class="flex flex-col text-left">
                            <span class="text-[10px] font-black uppercase tracking-widest text-gray-400">Guests</span>
                            <input
                                class="w-full border-none bg-transparent p-0 text-base font-bold text-dark-text dark:text-white focus:ring-0"
                                placeholder="Add guests" type="number" min="1" value="1" />
                        </div>
                    </div>

                    <!-- Search Button -->
                    <div class="md:ml-2">
                        <button
                            class="flex h-16 w-full items-center justify-center gap-3 rounded-[1.25rem] bg-primary px-10 text-base font-black text-black transition-all hover:bg-white hover:shadow-xl active:scale-95 group/btn">
                            <span
                                class="material-symbols-outlined text-2xl group-hover/btn:rotate-12 transition-transform">search</span>
                            <span class="uppercase tracking-wide">Explore Now</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Why Choose Us -->
<section class="bg-background-light px-4 py-20 dark:bg-background-dark md:px-10">
    <div class="mx-auto max-w-7xl">
        <div class="mb-12 flex flex-col items-start gap-4">
            <span class="bg-primary px-3 py-1 text-xs font-bold uppercase tracking-widest text-black">Why
                Us</span>
            <h2 class="text-4xl font-black tracking-tight text-dark-text dark:text-white md:text-5xl">Why Choose
                GISYO TRAVEL</h2>
        </div>
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <!-- Feature 1 -->
            <div
                class="group flex flex-col gap-4 rounded-lg border border-gray-200 bg-white p-6 transition-all hover:border-black hover:shadow-lg dark:border-gray-700 dark:bg-[#1a1a1a] dark:hover:border-primary">
                <div
                    class="flex size-12 items-center justify-center rounded-full bg-background-light text-dark-text group-hover:bg-primary group-hover:text-black dark:bg-gray-800 dark:text-white">
                    <span class="material-symbols-outlined">explore</span>
                </div>
                <div>
                    <h3 class="mb-2 text-lg font-bold text-dark-text dark:text-white">Expert Guides</h3>
                    <p class="text-sm leading-relaxed text-gray-600 dark:text-gray-400">Led by locals who know
                        every hidden corner and story of the land.</p>
                </div>
            </div>
            <!-- Feature 2 -->
            <div
                class="group flex flex-col gap-4 rounded-lg border border-gray-200 bg-white p-6 transition-all hover:border-black hover:shadow-lg dark:border-gray-700 dark:bg-[#1a1a1a] dark:hover:border-primary">
                <div
                    class="flex size-12 items-center justify-center rounded-full bg-background-light text-dark-text group-hover:bg-primary group-hover:text-black dark:bg-gray-800 dark:text-white">
                    <span class="material-symbols-outlined">diamond</span>
                </div>
                <div>
                    <h3 class="mb-2 text-lg font-bold text-dark-text dark:text-white">Hidden Gems</h3>
                    <p class="text-sm leading-relaxed text-gray-600 dark:text-gray-400">Access exclusive
                        locations that aren't on the typical tourist map.</p>
                </div>
            </div>
            <!-- Feature 3 -->
            <div
                class="group flex flex-col gap-4 rounded-lg border border-gray-200 bg-white p-6 transition-all hover:border-black hover:shadow-lg dark:border-gray-700 dark:bg-[#1a1a1a] dark:hover:border-primary">
                <div
                    class="flex size-12 items-center justify-center rounded-full bg-background-light text-dark-text group-hover:bg-primary group-hover:text-black dark:bg-gray-800 dark:text-white">
                    <span class="material-symbols-outlined">eco</span>
                </div>
                <div>
                    <h3 class="mb-2 text-lg font-bold text-dark-text dark:text-white">Sustainable Travel</h3>
                    <p class="text-sm leading-relaxed text-gray-600 dark:text-gray-400">100% carbon offset trips
                        with eco-friendly accommodation partners.</p>
                </div>
            </div>
            <!-- Feature 4 -->
            <div
                class="group flex flex-col gap-4 rounded-lg border border-gray-200 bg-white p-6 transition-all hover:border-black hover:shadow-lg dark:border-gray-700 dark:bg-[#1a1a1a] dark:hover:border-primary">
                <div
                    class="flex size-12 items-center justify-center rounded-full bg-background-light text-dark-text group-hover:bg-primary group-hover:text-black dark:bg-gray-800 dark:text-white">
                    <span class="material-symbols-outlined">support_agent</span>
                </div>
                <div>
                    <h3 class="mb-2 text-lg font-bold text-dark-text dark:text-white">24/7 Support</h3>
                    <p class="text-sm leading-relaxed text-gray-600 dark:text-gray-400">Peace of mind with
                        round-the-clock assistance wherever you are.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Popular Destinations Grid -->
<section class="px-4 py-20 md:px-10">
    <div class="mx-auto max-w-7xl">
        <div class="mb-12 flex flex-col items-start gap-4">
            <span class="bg-primary px-3 py-1 text-xs font-bold uppercase tracking-widest text-black">Explore</span>
            <h2 class="text-4xl font-black tracking-tight text-dark-text dark:text-white md:text-5xl">Popular
                Destinations</h2>
        </div>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3 md:grid-rows-2 h-auto md:h-[800px]">
            @foreach ($destinations as $destination)
            <div class="group relative {{ $loop->first ? 'md:row-span-2' : '' }} overflow-hidden rounded-lg">
                <img alt="{{ $destination->name }}"
                    class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                    src="{{ $destination->cover_image ? Storage::url($destination->cover_image) : 'https://placehold.co/800x600?text=' . urlencode($destination->name) }}" />
                <div
                    class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-90">
                </div>
                <div class="absolute bottom-0 left-0 p-6">
                    <span
                        class="mb-2 inline-block rounded-sm bg-primary px-2 py-1 text-xs font-bold text-black">{{ $destination->country ?? 'Global' }}</span>
                    <h3 class="{{ $loop->first ? 'text-3xl' : 'text-2xl' }} font-bold text-white">
                        {{ $destination->name }}
                    </h3>
                    @if ($loop->first && $destination->description)
                    <p
                        class="mt-2 text-sm text-gray-200 opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                        {{ Str::limit($destination->description, 60) }}
                    </p>
                    @endif
                    <a class="absolute inset-0 z-10"
                        href="{{ route('travels.detail-destination', $destination->id) }}"></a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
<!-- Special Offers Banner -->
<section class="bg-primary py-24 px-4 md:px-10">
    <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-8 md:flex-row">
        <div class="max-w-2xl">
            <span
                class="mb-4 inline-block border-2 border-black px-4 py-1 text-sm font-bold uppercase tracking-wider text-black">Limited
                Time</span>
            <h2 class="text-4xl font-black leading-none tracking-tight text-black md:text-6xl">
                SUMMER ESCAPE SALE
            </h2>
            <p class="mt-4 text-xl font-bold text-black/80 md:text-2xl">
                Get 20% OFF all Balinese tours when you book before July.
            </p>
        </div>
        <div class="flex-shrink-0">
            <button
                class="group relative inline-flex items-center justify-center overflow-hidden rounded-lg bg-black px-8 py-4 text-lg font-bold text-white transition-all hover:bg-white hover:text-black hover:shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                <span class="mr-2">View All Offers</span>
                <span
                    class="material-symbols-outlined transition-transform group-hover:translate-x-1">arrow_forward</span>
            </button>
        </div>
    </div>
</section>
<!-- Testimonials -->
<section class="bg-background-light px-4 py-20 dark:bg-background-dark md:px-10">
    <div class="mx-auto max-w-7xl">
        <div class="mb-12 flex items-center justify-between">
            <h2 class="text-3xl font-black tracking-tight text-dark-text dark:text-white md:text-4xl">What
                Travelers Say</h2>
            <div class="flex gap-2">
                <button
                    class="flex size-10 items-center justify-center rounded-full border border-gray-300 bg-white hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                    <span class="material-symbols-outlined">arrow_back</span>
                </button>
                <button
                    class="flex size-10 items-center justify-center rounded-full bg-black text-white hover:bg-gray-800 dark:bg-primary dark:text-black">
                    <span class="material-symbols-outlined">arrow_forward</span>
                </button>
            </div>
        </div>
        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
            @forelse($testimonials as $testimonial)
            <div class="flex flex-col justify-between rounded-xl bg-white p-8 shadow-sm dark:bg-[#1a1a1a]">
                <div>
                    <div class="mb-4 flex text-primary">
                        @for ($i = 1; $i <= 5; $i++)
                            <span
                            class="material-symbols-outlined text-sm {{ $i <= $testimonial->rating ? 'fill-current' : 'text-gray-300' }}">star</span>
                            @endfor
                    </div>
                    <p class="mb-6 text-lg font-medium leading-relaxed text-dark-text dark:text-gray-200">
                        "{{ Str::limit($testimonial->review, 150) }}"
                    </p>
                </div>
                <div class="flex items-center gap-4 border-t border-gray-100 pt-6 dark:border-gray-800">
                    <div class="size-12 overflow-hidden rounded-full bg-gray-200">
                        <img alt="User Avatar" class="h-full w-full object-cover"
                            src="{{ $testimonial->photo ? asset('storage/' . $testimonial->photo) : 'https://placehold.co/100x100?text=' . urlencode(substr($testimonial->name, 0, 1)) }}" />
                    </div>
                    <div>
                        <p class="text-sm font-bold text-dark-text dark:text-white">{{ $testimonial->name }}</p>
                        <p class="text-xs text-gray-500">{{ $testimonial->destination }}</p>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center text-gray-500 dark:text-gray-400 py-10">
                <p>No featured testimonials yet. Check back soon!</p>
            </div>
            @endforelse
        </div>
    </div>
</section>
<!-- Latest Stories Section -->
<section class="px-4 py-20 dark:bg-background-dark md:px-10">
    <div class="mx-auto max-w-7xl">
        <div class="mb-12 flex items-end justify-between">
            <div class="flex flex-col gap-4">
                <span
                    class="bg-primary px-3 py-1 text-xs font-bold uppercase tracking-widest text-black w-fit">Journal</span>
                <h2 class="text-3xl font-black tracking-tight text-dark-text dark:text-white md:text-5xl">Latest
                    Stories</h2>
            </div>
            <a href="{{ route('travels.blog') }}"
                class="hidden items-center gap-2 font-bold hover:text-primary transition-colors dark:text-white md:flex">
                Read Journal <span class="material-symbols-outlined">arrow_forward</span>
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach ($blogs as $blog)
            <a class="group flex flex-col gap-4" href="{{ route('travels.blog-detail', $blog->slug) }}">
                <div class="aspect-[4/3] w-full overflow-hidden rounded-xl">
                    <img alt="{{ $blog->title }}"
                        class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110"
                        src="{{ $blog->cover_image ? asset('storage/' . $blog->cover_image) : 'https://placehold.co/600x400' }}" />
                </div>
                <div class="flex flex-col gap-2">
                    <div class="flex items-center gap-3 text-xs font-bold uppercase tracking-wider text-gray-400">
                        <span class="text-primary">{{ $blog->category ?? 'Travel' }}</span>
                        <span>•</span>
                        <span>{{ $blog->created_at->format('M d, Y') }}</span>
                    </div>
                    <h3
                        class="text-xl font-bold text-dark-text dark:text-white leading-tight group-hover:text-primary transition-colors">
                        {{ $blog->title }}
                    </h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-2 leading-relaxed">
                        {{ $blog->excerpt ?? Str::limit(strip_tags($blog->content), 120) }}
                    </p>
                </div>
            </a>
            @endforeach
        </div>
        <div class="mt-8 flex justify-center md:hidden">
            <a href="{{ route('travels.blog') }}"
                class="flex items-center gap-2 font-bold hover:text-primary transition-colors dark:text-white">
                Read All Stories <span class="material-symbols-outlined">arrow_forward</span>
            </a>
        </div>
    </div>
</section>
<!-- Newsletter Section -->
<section class="border-y border-gray-200 bg-white py-20 dark:border-gray-800 dark:bg-[#151515]">
    <div class="mx-auto max-w-4xl px-4 text-center md:px-0">
        <span class="material-symbols-outlined mb-4 text-5xl text-primary">mail</span>
        <h2 class="mb-3 text-3xl font-black text-dark-text dark:text-white md:text-4xl">Join the Adventure</h2>
        <p class="mb-8 text-gray-600 dark:text-gray-400">Subscribe for exclusive travel tips, hidden gem
            reveals, and early access to sales.</p>
        <form class="mx-auto flex max-w-md flex-col gap-3 sm:flex-row">
            <input
                class="flex-1 rounded-lg border border-gray-300 bg-white px-4 py-3 text-dark-text placeholder-gray-500 focus:border-black focus:ring-0 dark:border-gray-700 dark:bg-[#2a2a2a] dark:text-white dark:focus:border-primary"
                placeholder="Enter your email address" type="email" />
            <button
                class="rounded-lg bg-black px-6 py-3 font-bold text-white transition-colors hover:bg-primary hover:text-black dark:bg-white dark:text-black dark:hover:bg-primary"
                type="button">
                Subscribe
            </button>
        </form>
        <p class="mt-4 text-xs text-gray-400">We respect your privacy. Unsubscribe at any time.</p>
    </div>
</section>
@endsection