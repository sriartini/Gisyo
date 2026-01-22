@extends('layout-travels.layout')

@section('content')
<main class="flex flex-col flex-1">
    <section class="relative w-full border-b border-dark/10 dark:border-white/10">
        <div class="px-6 lg:px-40 py-20 lg:py-32 flex justify-center">
            <div class="max-w-[1280px] w-full grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="flex flex-col gap-8 z-10">
                    <h1
                        class="text-6xl lg:text-[8rem] font-black leading-[0.85] tracking-tighter uppercase text-dark dark:text-white">
                        We<br /><span
                            class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-primary/60">Roam.</span>
                    </h1>
                    <p
                        class="text-lg lg:text-xl font-medium leading-relaxed max-w-md border-l-4 border-primary pl-6 dark:text-gray-300">
                        Not just travel. Exploration. Experience the world through a new lens with high-contrast
                        adventures designed for the modern nomad.
                    </p>
                    <div class="flex gap-4 pt-4">
                        <button
                            class="h-14 px-8 bg-dark text-white dark:bg-white dark:text-dark rounded-lg text-base font-bold uppercase tracking-wide hover:opacity-90 transition-opacity">
                            Start Your Journey
                        </button>
                    </div>
                </div>
                <div class="relative w-full aspect-[4/5] lg:aspect-square">
                    <div class="absolute inset-0 bg-dark rounded-lg transform translate-x-4 translate-y-4">
                    </div>
                    <div class="absolute inset-0 bg-cover bg-center grayscale hover:grayscale-0 transition-all duration-700 rounded-lg border-2 border-dark dark:border-white"
                        data-alt="Hiker looking at mountain landscape"
                        style="background-image: url('{{ asset('img/asset-foto/banner-dashboard.png') }}');">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="w-full bg-white dark:bg-background-dark border-b border-dark/10 dark:border-white/10">
        <div class="px-6 lg:px-40 py-24 flex justify-center">
            <div class="max-w-[1280px] w-full flex flex-col gap-16">
                <div class="flex flex-col lg:flex-row justify-between items-start lg:items-end gap-6">
                    <h2 class="text-4xl lg:text-6xl font-black uppercase tracking-tighter max-w-2xl dark:text-white">
                        The GISYO TRAVEL Way
                    </h2>
                    <p class="max-w-md text-base lg:text-lg font-medium dark:text-gray-300">
                        Our philosophy is simple: Go slow, go deep, and leave a positive impact. We curate experiences,
                        not itineraries.
                    </p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 dark:border-white/20">
                    <div
                        class="group relative p-10 rounded-2xl hover:bg-dark hover:text-white transition-colors duration-300">
                        <div
                            class="mb-6 size-12 bg-primary rounded-full flex items-center justify-center text-dark group-hover:bg-white transition-colors">
                            <span class="material-symbols-outlined">eco</span>
                        </div>
                        <h3 class="text-2xl font-bold uppercase mb-3">Sustainable</h3>
                        <p class="text-sm font-medium opacity-80 leading-relaxed group-hover:text-zinc-300">
                            We leave no trace and offset 100% of carbon. Every trip contributes to local conservation
                            efforts.
                        </p>
                    </div>
                    <div
                        class="group relative p-10 rounded-2xl hover:bg-dark hover:text-white transition-colors duration-300">
                        <div
                            class="mb-6 size-12 bg-primary rounded-full flex items-center justify-center text-dark group-hover:bg-white transition-colors">
                            <span class="material-symbols-outlined">groups</span>
                        </div>
                        <h3 class="text-2xl font-bold uppercase mb-3">Local</h3>
                        <p class="text-sm font-medium opacity-80 leading-relaxed group-hover:text-zinc-300">
                            Immersive experiences with local communities. We stay in locally owned lodges and eat where
                            locals eat.
                        </p>
                    </div>
                    <div
                        class="group relative p-10 rounded-2xl hover:bg-dark hover:text-white transition-colors duration-300">
                        <div
                            class="mb-6 size-12 bg-primary rounded-full flex items-center justify-center text-dark group-hover:bg-white transition-colors">
                            <span class="material-symbols-outlined">stars</span>
                        </div>
                        <h3 class="text-2xl font-bold uppercase mb-3">Curated</h3>
                        <p class="text-sm font-medium opacity-80 leading-relaxed group-hover:text-zinc-300">
                            Hand-picked spots, never the tourist traps. Our guides are experts who know the secrets of
                            the land.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="w-full py-24 bg-background-light dark:bg-background-dark">
        <div class="px-6 lg:px-40 flex justify-center">
            <div class="max-w-[1280px] w-full flex flex-col gap-12">
                <div class="flex justify-between items-end border-b border-dark dark:border-white pb-6">
                    <h2 class="text-4xl lg:text-5xl font-black uppercase tracking-tighter dark:text-white">
                        Explore Our Worlds
                    </h2>
                    <a class="hidden md:flex items-center gap-2 font-bold hover:text-primary transition-colors dark:text-white"
                        href="{{ route('travels.tours') }}">
                        View All Tours <span class="material-symbols-outlined">arrow_forward</span>
                    </a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($blogs as $blog)
                    <a class="group relative aspect-[3/4] overflow-hidden rounded-lg block"
                        href="{{ route('travels.blog-detail', $blog->slug) }}">
                        <div class="absolute inset-0 bg-cover bg-center transition-transform duration-700 group-hover:scale-110"
                            data-alt="{{ $blog->title }}"
                            style='background-image: url("{{ $blog->cover_image ? asset('storage/' . $blog->cover_image) : 'https://placehold.co/600x800' }}");'>
                        </div>
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent opacity-80">
                        </div>
                        <div class="absolute bottom-0 left-0 p-8 w-full">
                            <div
                                class="w-12 h-1 bg-primary mb-4 transform scale-x-0 group-hover:scale-x-100 transition-transform origin-left duration-300">
                            </div>
                            <h3
                                class="text-3xl font-black text-white uppercase tracking-tight mb-2 leading-none break-words line-clamp-2">
                                {{ $blog->title }}
                            </h3>
                            <p
                                class="text-gray-300 text-sm opacity-0 transform translate-y-4 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300 delay-100 line-clamp-3">
                                {{ $blog->excerpt ?? Str::limit(strip_tags($blog->content), 100) }}
                            </p>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="w-full py-24 bg-white dark:bg-background-dark border-t border-dark/10 dark:border-white/10">
        <div class="px-6 lg:px-40 flex justify-center">
            <div class="max-w-[1280px] w-full flex flex-col gap-16">
                <div class="text-center max-w-3xl mx-auto">
                    <h2 class="text-4xl font-black uppercase tracking-tighter mb-4 dark:text-white">Meet The Guides</h2>
                    <p class="text-lg text-gray-600 dark:text-gray-400">Expert nomads who have turned the world into
                        their home.</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @forelse($guides as $guide)
                    <a href="{{ route('travels.guide', $guide->id) }}" class="flex flex-col gap-4 group">
                        <div class="aspect-square overflow-hidden rounded-lg bg-gray-200 relative">
                            <div class="absolute inset-0 bg-cover bg-center grayscale group-hover:grayscale-0 transition-all duration-500"
                                style='background-image: url("{{ $guide->photo ? asset('storage/' . $guide->photo) : 'https://placehold.co/400x400?text=' . urlencode(substr($guide->name, 0, 1)) }}");'>
                            </div>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold uppercase dark:text-white text-dark">{{ $guide->name }}
                            </h4>
                            <p class="text-primary font-bold text-sm tracking-wide">
                                {{ $guide->specialization ?? 'Tour Guide' }}
                            </p>
                        </div>
                    </a>
                    @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-gray-500 dark:text-gray-400">No guides available at the moment.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <section class="w-full bg-dark text-white py-24">
        <div class="px-6 lg:px-40 flex justify-center">
            <div class="max-w-[960px] w-full flex flex-col items-center text-center gap-8">
                <h2 class="text-5xl lg:text-7xl font-black uppercase tracking-tighter leading-none">
                    Ready to get <span class="text-primary">lost?</span>
                </h2>
                <p class="text-lg text-gray-400 max-w-lg">
                    Join our newsletter for exclusive tour drops, travel guides, and inspiration for your next escape.
                </p>
                <div class="flex flex-col sm:flex-row w-full max-w-md gap-4">
                    <input
                        class="flex-1 bg-white/10 border border-white/20 rounded-lg px-6 py-4 text-white placeholder:text-white/40 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all"
                        placeholder="Enter your email" type="email" />
                    <button
                        class="bg-primary text-dark font-bold uppercase px-8 py-4 rounded-lg hover:bg-white transition-colors">
                        Subscribe
                    </button>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection