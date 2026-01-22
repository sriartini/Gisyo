@extends('layout-travels.layout')

@section('content')
<!-- Hero / Page Heading -->
<section class="relative pt-30 pb-12 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto w-full">
    <div class="max-w-4xl">
        <h1 class="text-5xl md:text-7xl font-black tracking-tight text-text-main dark:text-white leading-[0.95] mb-6">
            Curated Expeditions for the <span
                class="relative inline-block z-10 before:absolute before:inset-x-0 before:bottom-2 before:h-10 before:bg-primary before:-z-10 before:skew-y-1">Modern
                Nomad</span>
        </h1>
        <p class="text-xl md:text-2xl text-text-sub dark:text-gray-400 font-medium max-w-2xl leading-relaxed">
            Explore our hand-picked selection of global adventures designed for the bold traveler. Immerse yourself in
            the unknown.
        </p>
    </div>
</section>

<!-- Sticky Filter Bar -->
<div
    class="sticky top-20 z-40 bg-white/95 backdrop-blur border-y border-gray-100 dark:bg-background-dark/95 dark:border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between py-4 gap-4">
            <!-- Category Chips -->
            <div class="flex overflow-x-auto pb-2 md:pb-0 gap-3 no-scrollbar items-center">
                <button
                    class="whitespace-nowrap px-5 py-2 rounded-full bg-black text-white text-sm font-bold hover:bg-gray-800 transition-colors dark:bg-white dark:text-black">
                    All Tours
                </button>
                <button
                    class="whitespace-nowrap px-5 py-2 rounded-full bg-gray-100 text-text-main text-sm font-bold hover:bg-primary hover:text-black transition-colors dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-primary dark:hover:text-black">
                    Adventure
                </button>
                <button
                    class="whitespace-nowrap px-5 py-2 rounded-full bg-gray-100 text-text-main text-sm font-bold hover:bg-primary hover:text-black transition-colors dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-primary dark:hover:text-black">
                    Cultural
                </button>
                <button
                    class="whitespace-nowrap px-5 py-2 rounded-full bg-gray-100 text-text-main text-sm font-bold hover:bg-primary hover:text-black transition-colors dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-primary dark:hover:text-black">
                    Relaxation
                </button>
                <button
                    class="whitespace-nowrap px-5 py-2 rounded-full bg-gray-100 text-text-main text-sm font-bold hover:bg-primary hover:text-black transition-colors dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-primary dark:hover:text-black">
                    Wildlife
                </button>
            </div>
            <!-- Filters -->
            <div
                class="flex items-center gap-3 border-l pl-0 md:pl-6 border-gray-200 dark:border-gray-700 ml-0 md:ml-auto">
                <button
                    class="flex items-center gap-2 px-4 py-2 rounded-lg border border-gray-200 hover:border-black transition-colors text-sm font-semibold dark:border-gray-700 dark:text-gray-300 dark:hover:border-white">
                    <span class="material-symbols-outlined text-[20px]">tune</span>
                    <span>Filters</span>
                </button>
                <button
                    class="flex items-center gap-2 px-4 py-2 rounded-lg border border-gray-200 hover:border-black transition-colors text-sm font-semibold dark:border-gray-700 dark:text-gray-300 dark:hover:border-white">
                    <span class="material-symbols-outlined text-[20px]">sort</span>
                    <span>Sort</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Grid -->
<main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 w-full">
    <!-- Section: Featured / Adventure -->
    <div class="mb-20">
        <div class="flex items-end justify-between mb-8 border-b border-gray-200 pb-4 dark:border-gray-800">
            <h2 class="text-4xl font-bold tracking-tight text-text-main dark:text-white">Adventure Tours</h2>
            <a class="hidden sm:flex items-center gap-1 text-sm font-bold uppercase tracking-wider hover:text-primary hover:underline underline-offset-4 decoration-2 dark:text-gray-300"
                href="#">
                See all <span class="material-symbols-outlined text-sm">arrow_forward</span>
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($packages as $package)
            <article class="group flex flex-col h-full bg-white dark:bg-surface-dark border border-gray-100 dark:border-gray-800 rounded-xl overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="relative aspect-[4/3] overflow-hidden">
                    <div class="absolute top-4 left-4 z-10 flex gap-2">
                        <span class="px-3 py-1 bg-white/90 backdrop-blur text-xs font-bold uppercase tracking-wider rounded-md text-black">
                            {{ $package->duration }}
                        </span>
                        @if($package->promotional_label)
                        <span class="px-3 py-1 bg-primary text-xs font-bold uppercase tracking-wider rounded-md text-black">
                            {{ $package->promotional_label }}
                        </span>
                        @endif
                    </div>
                    @if($package->cover_image)
                    <img alt="{{ $package->name }}"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                        src="{{ Storage::url($package->cover_image) }}" />
                    @else
                    <div class="w-full h-full bg-gray-200 dark:bg-gray-800 flex items-center justify-center">
                        <span class="material-symbols-outlined text-4xl text-gray-400">image</span>
                    </div>
                    @endif
                    <button
                        class="absolute bottom-4 right-4 p-3 bg-white rounded-full shadow-lg opacity-0 group-hover:opacity-100 translate-y-4 group-hover:translate-y-0 transition-all duration-300 hover:bg-primary text-black">
                        <span class="material-symbols-outlined">favorite</span>
                    </button>
                </div>
                <div class="flex flex-col flex-1 p-6">
                    <div class="flex items-center gap-2 mb-3 text-text-sub dark:text-gray-400 text-xs font-bold uppercase tracking-wider">
                        <span class="material-symbols-outlined text-sm">location_on</span>
                        {{ $package->location }}
                    </div>
                    <h3 class="text-2xl font-bold mb-2 text-text-main dark:text-white group-hover:text-gray-700 dark:group-hover:text-primary transition-colors">
                        {{ $package->name }}
                    </h3>
                    <p class="text-text-sub dark:text-gray-400 text-sm mb-6 line-clamp-2">
                        {{ Str::limit($package->description, 100) }}
                    </p>
                    <div class="mt-auto flex items-center justify-between pt-4 border-t border-gray-100 dark:border-gray-800">
                        <div>
                            <span class="text-xs text-text-sub dark:text-gray-500 font-medium block">Starting from</span>
                            <span class="text-lg font-bold text-text-main dark:text-white">{{ $package->formatted_price }}</span>
                        </div>
                        <a class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-black text-white text-sm font-bold group-hover:bg-primary group-hover:text-black transition-colors"
                            href="{{ route('travels.itinerary', $package->slug) }}">
                            View Details
                        </a>
                    </div>
                </div>
            </article>
            @empty
            <div class="col-span-full text-center py-12">
                <span class="material-symbols-outlined text-6xl text-gray-300 mb-4">travel_explore</span>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white">No tours found</h3>
                <p class="text-gray-500 dark:text-gray-400">We are currently curating new adventures. Check back soon!</p>
            </div>
            @endforelse
        </div>

        <!-- Pagination Links -->
        @if($packages->hasPages())
        <div class="mt-12">
            {{ $packages->links() }}
        </div>
        @endif
    </div>
    <!-- Load More Pagination -->
    <div class="flex justify-center mt-12">
        <button
            class="px-8 py-4 border-2 border-black dark:border-white text-black dark:text-white font-bold uppercase tracking-wider rounded-lg hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black transition-all">
            Load More Expeditions
        </button>
    </div>
</main>

<!-- Newsletter Section -->
<section class="bg-primary py-24 px-4 sm:px-6 lg:px-8 mt-12 w-full">
    <div class="max-w-4xl mx-auto text-center">
        <span class="material-symbols-outlined text-4xl mb-4 font-bold">mail</span>
        <h2 class="text-4xl md:text-5xl font-black mb-6 text-black tracking-tight">Stay Wild. Stay Informed.</h2>
        <p class="text-lg font-medium text-black/80 mb-8 max-w-lg mx-auto">Join the GISYO TRAVEL community for exclusive
            offers, travel guides, and inspiration delivered to your inbox.</p>
        <form class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto">
            <input
                class="flex-grow px-6 py-4 rounded-lg border-0 focus:ring-2 focus:ring-black font-medium text-black placeholder:text-gray-500 bg-white"
                placeholder="Your email address" required="" type="email" />
            <button
                class="px-8 py-4 bg-black text-white font-bold rounded-lg hover:bg-gray-900 transition-colors uppercase tracking-wider"
                type="submit">
                Subscribe
            </button>
        </form>
    </div>
</section>
@endsection