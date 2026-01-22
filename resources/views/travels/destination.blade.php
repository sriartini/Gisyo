@extends('layout-travels.layout')

@section('content')
<main class="flex-grow flex flex-col">
    <section class="relative w-full px-6 py-20 lg:px-20 border-b border-black/5 bg-cover bg-center bg-no-repeat bg-fixed"
        style="background-image: url('{{ asset('img/asset-foto/banner-dashboard.png') }}');">
        <div class="absolute inset-0 bg-white/60 backdrop-blur-[2px]"></div>
        <div class="relative max-w-7xl mx-auto w-full z-10">
            <div class="flex flex-col gap-6">
                <div
                    class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-black/10 w-fit bg-white/80 backdrop-blur-md shadow-sm">
                    <span class="material-symbols-outlined text-black text-sm">public</span>
                    <span class="text-xs font-bold uppercase tracking-widest text-gray-600">Global Collection</span>
                </div>
                <h1
                    class="text-6xl md:text-8xl font-black leading-[0.9] tracking-tighter text-dark-black uppercase max-w-4xl">
                    Find Your <br />
                    <span class="relative inline-block mt-2">
                        <span class="absolute inset-0 bg-primary -skew-y-2 transform translate-y-2"></span>
                        <span class="relative text-dark-black px-2">Next Journey.</span>
                    </span>
                </h1>
                <p
                    class="text-lg md:text-xl text-gray-600 max-w-xl font-body leading-relaxed border-l-4 border-primary pl-6 mt-4">
                    Curated destinations for the modern explorer. From neon-lit metropolises to serene mountain ranges,
                    discover the world with GISYO TRAVEL.
                </p>
            </div>
        </div>
    </section>
    <section
        class="sticky top-[73px] z-40 w-full bg-white border-b border-black/5 px-6 py-4 lg:px-20 overflow-x-auto shadow-sm">
        <div class="max-w-7xl mx-auto w-full flex items-center gap-2 md:gap-4 min-w-max">
            <button
                class="px-6 py-2 bg-dark text-white rounded-full text-sm font-bold uppercase tracking-wide hover:bg-primary hover:text-dark-black transition-colors shadow-md">
                All
            </button>
            <button
                class="px-6 py-2 bg-transparent border border-black/10 text-gray-500 rounded-full text-sm font-bold uppercase tracking-wide hover:border-black hover:text-dark-black transition-colors hover:bg-gray-50">
                Bali
            </button>

            <div class="ml-auto hidden md:flex items-center gap-2 border-l border-black/10 pl-6">
                <span class="text-gray-400 text-xs uppercase tracking-widest">Sort By:</span>
                <button
                    class="flex items-center gap-1 text-dark-black text-sm font-bold hover:text-primary transition-colors">
                    Popularity <span class="material-symbols-outlined text-sm">expand_more</span>
                </button>
            </div>
        </div>
    </section>
    <section class="w-full px-6 py-16 lg:px-20 bg-white">
        <div class="max-w-7xl mx-auto w-full">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @foreach ($destinations as $destination)
                <article
                    class="group relative flex flex-col h-full bg-white rounded-xl overflow-hidden border border-black/5 hover:border-primary/50 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-black/5">
                    <a href="{{ route('travels.detail-destination', $destination->id) }}">
                        <div class="relative aspect-[4/3] overflow-hidden">
                            <div class="absolute inset-0 bg-cover bg-center transition-transform duration-700 group-hover:scale-110"
                                style="background-image: url('{{ $destination->cover_image ? Storage::url($destination->cover_image) : asset('img/asset-foto/banner-dashboard.png') }}');">
                            </div>
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            </div>
                            @if ($destination->is_featured)
                            <div
                                class="absolute top-4 left-4 bg-primary text-dark-black text-[10px] font-bold px-2 py-1 rounded uppercase tracking-wider shadow-sm">
                                Top Rated</div>
                            @endif
                        </div>
                        <div class="flex-1 p-6 flex flex-col">
                            <div class="flex justify-between items-start mb-2">
                                <span
                                    class="text-gray-400 text-xs font-bold uppercase tracking-widest">{{ $destination->country }}</span>
                                <div
                                    class="flex items-center gap-1 text-black text-xs font-bold bg-gray-100 px-2 py-0.5 rounded">
                                    <span class="material-symbols-outlined text-sm text-primary filled">star</span>
                                    5.0
                                </div>
                            </div>
                            <h3
                                class="text-2xl font-black text-dark-black uppercase tracking-tight mb-3 group-hover:text-primary transition-colors">
                                {{ $destination->name }}
                            </h3>
                            <p class="text-gray-500 text-sm leading-relaxed line-clamp-3 mb-6">
                                {{ Str::limit($destination->description, 100) }}
                            </p>
                            <div class="mt-auto border-t border-black/5 pt-4 flex items-center justify-between">
                                <span class="text-xs text-gray-400 font-mono"></span>
                                <span
                                    class="flex items-center gap-1 text-dark-black text-xs font-bold uppercase tracking-wider group-hover:gap-2 transition-all">
                                    Explore <span
                                        class="material-symbols-outlined text-sm text-primary">arrow_forward</span>
                                </span>
                            </div>
                        </div>
                    </a>
                </article>
                @endforeach

                <article
                    class="group relative flex flex-col h-full bg-gray-50 rounded-xl overflow-hidden border border-dashed border-black/20 hover:border-primary/50 transition-all duration-300">
                    <div class="relative aspect-[4/3] flex items-center justify-center bg-gray-100">
                        <span
                            class="material-symbols-outlined text-6xl text-gray-300 group-hover:text-primary transition-colors">public_off</span>
                    </div>
                    <div class="flex-1 p-6 flex flex-col justify-center items-center text-center">
                        <h3 class="text-xl font-black text-dark-black uppercase tracking-tight mb-2">More Coming Soon
                        </h3>
                        <p class="text-gray-500 text-sm leading-relaxed">
                            We are constantly scouting new locations. Stay tuned for our next expansion.
                        </p>
                    </div>
                </article>
            </div>
            <div class="w-full flex justify-center mt-16">
                <button
                    class="h-12 px-10 bg-transparent border border-black/20 hover:border-primary hover:bg-white text-dark-black hover:text-primary font-bold rounded-lg transition-colors flex items-center gap-2">
                    Load More Destinations
                    <span class="material-symbols-outlined text-sm">expand_more</span>
                </button>
            </div>
        </div>
    </section>
    <section class="w-full bg-primary py-20 px-6 lg:px-20 border-t border-black/10">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-4xl md:text-5xl font-black text-dark-black uppercase tracking-tight mb-6">Never Miss an
                Adventure</h2>
            <p class="text-dark-black/80 text-lg mb-8 max-w-2xl mx-auto font-medium">
                Join 50,000+ travelers getting our weekly dispatch of hidden gems, travel tips, and exclusive deals.
            </p>
            <form class="flex flex-col md:flex-row gap-4 max-w-lg mx-auto">
                <input
                    class="flex-1 bg-white border-none text-dark-black px-6 py-4 rounded-lg font-bold placeholder-gray-400 focus:ring-4 focus:ring-black/10"
                    placeholder="Enter your email address" type="email" />
                <button
                    class="bg-dark text-white px-8 py-4 rounded-lg font-bold uppercase tracking-wider hover:bg-white hover:text-dark transition-colors shadow-lg">Subscribe</button>
            </form>
        </div>
    </section>
</main>
@endsection