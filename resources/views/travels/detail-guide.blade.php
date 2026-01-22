@extends('layout-travels.layout')

@section('content')
<main class="flex flex-col flex-1">
    <section class="relative mt-10 w-full border-b border-dark/10 dark:border-white/10 pt-10 pb-20">
        <div class="px-6 lg:px-40 flex justify-center">
            <div class="max-w-[1280px] w-full grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                <div class="lg:col-span-5 relative">
                    <div class="aspect-[3/4] w-full relative z-10 group">
                        <div
                            class="absolute inset-0 bg-dark translate-x-4 translate-y-4 rounded-sm transition-transform duration-300 group-hover:translate-x-2 group-hover:translate-y-2">
                        </div>
                        <div class="absolute inset-0 bg-cover bg-center grayscale hover:grayscale-0 transition-all duration-700 border-2 border-dark dark:border-white rounded-sm"
                            style="background-image: url('{{ $guide->photo ? asset('storage/' . $guide->photo) : 'https://placehold.co/600x800?text=' . urlencode($guide->name) }}');">
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-7 flex flex-col gap-8 pt-4 lg:pl-12">
                    <div class="flex flex-col items-start">
                        <a class="inline-flex items-center gap-1 text-xs font-bold uppercase tracking-widest text-gray-500 hover:text-primary mb-6 transition-colors"
                            href="{{ route('travels.about') }}">
                            <span class="material-symbols-outlined text-[16px]">arrow_back</span> Back to Guides
                        </a>
                        <span
                            class="inline-block py-1 px-3 bg-primary/20 text-dark dark:text-primary border border-primary/20 rounded-full text-xs font-bold uppercase tracking-widest mb-4">
                            {{ $guide->status === 'active' ? 'Active' : 'Inactive' }} Guide
                        </span>
                        <h1
                            class="text-6xl lg:text-8xl font-black uppercase tracking-tighter leading-[0.85] mb-4 dark:text-white text-dark">
                            @php
                            $nameParts = explode(' ', $guide->name ?? '');
                            $firstName = $nameParts[0] ?? '';
                            $lastName = implode(' ', array_slice($nameParts, 1)) ?: '';
                            @endphp
                            {{ $firstName }}<br /><span
                                class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-primary/60">{{ $lastName }}</span>
                        </h1>
                        <p class="text-xl font-bold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                            {{ $guide->specialization ?? 'Tour Guide' }}
                        </p>
                    </div>
                    <div class="h-px w-full bg-dark/10 dark:bg-white/10"></div>
                    <div class="grid grid-cols-2 gap-y-6 gap-x-4">
                        <div>
                            <h3 class="text-xs font-bold uppercase text-gray-400 mb-1 tracking-wider">Experience</h3>
                            <p class="text-xl font-bold dark:text-white">{{ $guide->experience_years }} Years</p>
                        </div>
                        <div>
                            <h3 class="text-xs font-bold uppercase text-gray-400 mb-1 tracking-wider">Rating</h3>
                            <p class="text-xl font-bold dark:text-white">⭐ {{ number_format($guide->rating, 1) }}/5.0
                            </p>
                        </div>
                        <div>
                            <h3 class="text-xs font-bold uppercase text-gray-400 mb-1 tracking-wider">Contact</h3>
                            <p class="text-xl font-bold dark:text-white">{{ $guide->email }}</p>
                        </div>
                        <div>
                            <h3 class="text-xs font-bold uppercase text-gray-400 mb-1 tracking-wider">Languages</h3>
                            <p class="text-xl font-bold dark:text-white">
                                @if ($guide->languages && count($guide->languages) > 0)
                                {{ implode(', ', $guide->languages) }}
                                @else
                                English
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="flex gap-4 pt-6">

                        <div class="flex items-center gap-2 px-4">
                            <a class="p-2 hover:text-primary transition-colors dark:text-white" href="#"><i
                                    class="fa-brands fa-instagram"></i> Instagram</a>
                            <span class="text-gray-300">|</span>
                            <a class="p-2 hover:text-primary transition-colors dark:text-white"
                                href="#">Portfolio</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="w-full bg-background-light dark:bg-background-dark py-24">
        <div class="px-6 lg:px-40 flex justify-center">
            <div class="max-w-[1280px] w-full flex flex-col gap-8">
                <div class="border-t-4 border-dark dark:border-white pt-6">
                    <h2 class="text-3xl font-black uppercase tracking-tight dark:text-white text-dark mb-8">The
                        Story</h2>
                    @if ($guide->bio)
                    <div
                        class="font-medium font-display text-lg lg:text-xl border-l-4 border-primary pl-8 text-dark dark:text-white leading-relaxed whitespace-pre-wrap">
                        {{ $guide->bio }}
                    </div>
                    @else
                    <p class="text-gray-500 dark:text-gray-400">
                        No bio available for this guide yet.
                    </p>
                    @endif
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mt-8">
                    <div class="bg-white dark:bg-white/5 p-6 rounded-lg border border-dark/5 dark:border-white/10">
                        <h4 class="font-display font-bold uppercase text-primary mb-2">Expertise</h4>
                        <ul class="list-disc list-inside space-y-1 text-sm">
                            <li>High-Altitude Trekking</li>
                            <li>Cultural Immersion</li>
                            <li>Documentary Photography</li>
                            <li>Sustainable Tourism</li>
                        </ul>
                    </div>
                    <div class="bg-white dark:bg-white/5 p-6 rounded-lg border border-dark/5 dark:border-white/10">
                        <h4 class="font-display font-bold uppercase text-primary mb-2">Favorite Regions</h4>
                        <ul class="list-disc list-inside space-y-1 text-sm">
                            <li>Northern Japan Alps</li>
                            <li>Yunnan Province, China</li>
                            <li>Annapurna Circuit, Nepal</li>
                            <li>Luang Prabang, Laos</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>

    <section class="w-full bg-dark text-white py-32 relative overflow-hidden">
        <div
            class="absolute top-0 right-0 w-64 h-64 bg-primary/5 rounded-full blur-3xl transform translate-x-1/2 -translate-y-1/2">
        </div>
        <div class="px-6 lg:px-40 flex justify-center relative z-10">
            <div class="max-w-[1000px] w-full flex flex-col items-center text-center gap-10">
                <span class="material-symbols-outlined text-primary text-6xl">format_quote</span>
                <h3 class="text-3xl lg:text-5xl font-black uppercase tracking-tight leading-[1.1] font-display">
                    "{{ explode(' ', $guide->name ?? '')[0] }} didn't just guide us; {{ explode(' ', $guide->name ?? '')[0] }}
                    curated an experience that felt deeply personal. Her knowledge of local history and hidden spots
                    transformed
                    our trip into a once-in-a-lifetime adventure."
                </h3>
                <div class="flex flex-col items-center gap-1 border-t border-white/20 pt-8 w-full max-w-md">
                    <div class="font-bold text-lg uppercase tracking-wide text-primary">Happy Traveler</div>
                    <div class="text-xs text-gray-400 uppercase tracking-widest font-bold">Verified Review</div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection