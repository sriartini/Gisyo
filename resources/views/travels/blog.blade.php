@extends('layout-travels.layout')

@section('content')
<main class="flex-grow flex flex-col">
    <section class="w-full px-6 lg:px-20 py-12 lg:py-20 border-b border-dark/5 dark:border-white/5">
        <div class="max-w-[1400px] mx-auto">
            @if ($featured)
            <div class="flex flex-col lg:flex-row gap-10 items-start">
                <a href="{{ route('travels.blog-detail', $featured->slug) }}"
                    class="w-full lg:w-2/3 group relative overflow-hidden rounded-lg cursor-pointer">
                    <div class="aspect-[16/9] w-full bg-gray-200 bg-cover bg-center transition-transform duration-700 group-hover:scale-105"
                        data-alt="{{ $featured->title }}"
                        style="background-image: url('{{ $featured->cover_image ? asset('storage/' . $featured->cover_image) : 'https://placehold.co/800x450' }}');">
                    </div>
                    <div
                        class="absolute top-6 left-6 bg-primary text-dark text-xs font-bold uppercase px-3 py-1 rounded-sm tracking-widest shadow-lg">
                        Featured Story
                    </div>
                </a>
                <div class="w-full lg:w-1/3 flex flex-col justify-center h-full pt-4 lg:pt-0">
                    <div
                        class="flex items-center gap-2 mb-4 text-xs font-bold uppercase tracking-widest text-gray-500">
                        <span>{{ $featured->created_at->format('M d, Y') }}</span>
                        <span class="size-1 bg-primary rounded-full"></span>
                        <span>{{ $featured->reading_time }}</span>
                    </div>
                    <h1
                        class="text-4xl lg:text-6xl font-black leading-[0.95] tracking-tighter mb-6 group cursor-pointer hover:underline decoration-primary decoration-4 underline-offset-4 dark:text-white text-dark">
                        {{ $featured->title }}
                    </h1>
                    <p class="text-lg text-gray-600 dark:text-gray-300 font-medium leading-relaxed mb-8">
                        {{ Str::limit($featured->excerpt, 150) }}
                    </p>
                    <a href="{{ route('travels.blog-detail', $featured->slug) }}"
                        class="w-fit flex items-center gap-2 border-b-2 border-dark dark:border-white pb-1 text-sm font-bold uppercase tracking-widest hover:text-primary hover:border-primary transition-all dark:text-white text-dark">
                        Read Full Story
                        <span class="material-symbols-outlined text-base">arrow_forward</span>
                    </a>
                </div>
            </div>
            @else
            <div class="text-center py-20">
                <h2 class="text-2xl font-bold">No stories yet. Stay tuned!</h2>
            </div>
            @endif
        </div>
    </section>

    <section class="w-full px-6 lg:px-20 py-10 bg-surface/50 dark:bg-white/5">
        <div class="max-w-[1400px] mx-auto flex flex-col md:flex-row md:items-center justify-between gap-6">
            <h2 class="text-xl font-bold tracking-tight uppercase dark:text-white text-dark">Explore by Topic</h2>
            <div class="flex flex-wrap gap-3">
                <button
                    class="px-5 py-2 bg-dark text-white rounded-full text-xs font-bold uppercase tracking-wide hover:bg-primary hover:text-dark transition-colors shadow-sm">
                    All Stories
                </button>
                <button
                    class="px-5 py-2 bg-white dark:bg-white/10 border border-gray-200 dark:border-white/10 rounded-full text-xs font-bold uppercase tracking-wide hover:border-primary hover:text-primary transition-colors dark:text-white text-dark">
                    Destinations
                </button>
                <button
                    class="px-5 py-2 bg-white dark:bg-white/10 border border-gray-200 dark:border-white/10 rounded-full text-xs font-bold uppercase tracking-wide hover:border-primary hover:text-primary transition-colors dark:text-white text-dark">
                    Tips
                </button>
            </div>
        </div>
    </section>

    <section class="w-full px-6 lg:px-20 py-16">
        <div class="max-w-[1400px] mx-auto">
            <div
                class="flex items-end justify-between mb-12 border-b border-dark border-dashed pb-4 dark:border-white/20">
                <h2 class="text-4xl font-black tracking-tighter dark:text-white text-dark">Latest Stories</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-16">
                @forelse($blogs as $blog)
                <a href="{{ route('travels.blog-detail', $blog->slug) }}"
                    class="flex flex-col group cursor-pointer">
                    <div class="overflow-hidden rounded-lg mb-6 relative">
                        <div class="aspect-[4/3] bg-gray-200 bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                            data-alt="{{ $blog->title }}"
                            style='background-image: url("{{ $blog->cover_image ? asset('storage/' . $blog->cover_image) : 'https://placehold.co/600x400' }}");'>
                        </div>
                        <div
                            class="absolute inset-0 bg-dark/0 group-hover:bg-primary/20 transition-colors duration-300">
                        </div>
                    </div>
                    <div class="flex flex-col gap-3">
                        <div
                            class="flex justify-between items-center text-xs font-bold uppercase tracking-widest text-gray-500">
                            <span>{{ $blog->category }}</span>
                            <span>{{ $blog->created_at->format('M d') }}</span>
                        </div>
                        <h3
                            class="text-2xl font-bold leading-tight group-hover:text-gray-600 transition-colors dark:text-white text-dark">
                            {{ $blog->title }}
                        </h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-2">
                            {{ $blog->excerpt }}
                        </p>
                    </div>
                </a>
                @empty
                <div class="col-span-3 text-center py-10">
                    <p>No more stories available.</p>
                </div>
                @endforelse
            </div>

            <div class="mt-20">
                {{ $blogs->links() }}
            </div>
        </div>
    </section>

    <section class="bg-primary text-dark py-20 px-6 lg:px-20 border-t-2 border-dark">
        <div class="max-w-[800px] mx-auto text-center flex flex-col gap-8">
            <span class="material-symbols-outlined text-5xl mx-auto">mail</span>
            <h2 class="text-4xl lg:text-5xl font-black tracking-tighter leading-tight">
                Join the GISYO TRAVEL Tribe.
            </h2>
            <p class="text-lg font-medium max-w-lg mx-auto">
                Get our weekly travel guides, gear reviews, and exclusive flight deals sent straight to your inbox. No
                spam, ever.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 mt-4">
                <input
                    class="flex-1 bg-white border-2 border-dark text-dark px-6 py-4 font-bold placeholder-gray-400 focus:outline-none focus:ring-4 focus:ring-dark/20 rounded-md uppercase tracking-wider"
                    placeholder="YOUR EMAIL ADDRESS" type="email" />
                <button
                    class="bg-dark text-white px-8 py-4 font-bold uppercase tracking-widest hover:bg-white hover:text-dark hover:border-dark border-2 border-transparent hover:border-dark transition-all rounded-md">
                    Subscribe
                </button>
            </div>
        </div>
    </section>
</main>
@endsection