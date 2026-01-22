@extends('layout-travels.layout')

@section('content')
<main class="flex-grow flex flex-col pt-10">
    <section class="w-full px-6 lg:px-20 pt-12 pb-8">
        <div class="max-w-[1000px] mx-auto flex flex-col items-center text-center">
            <div class="flex items-center gap-2 mb-6 text-xs font-bold uppercase tracking-widest text-gray-500">
                <a class="hover:text-dark dark:hover:text-white transition-colors"
                    href="{{ route('travels.blog') }}">Blog</a>
                <span class="text-primary">/</span>
                <a class="hover:text-dark dark:hover:text-white transition-colors"
                    href="#">{{ $blog->category ?? 'General' }}</a>
            </div>
            <h1
                class="text-4xl md:text-6xl lg:text-7xl font-black leading-[0.9] tracking-tighter mb-8 max-w-4xl dark:text-white text-dark">
                {{ $blog->title }}
            </h1>
            <div
                class="flex flex-col md:flex-row items-center gap-6 md:gap-10 border-y border-dark/10 dark:border-white/10 py-6 w-full justify-center">
                <div class="flex items-center gap-3">
                    <div class="size-10 bg-gray-200 rounded-full overflow-hidden">
                        <img alt="Author" class="w-full h-full object-cover"
                            src="{{ $blog->author?->profile_photo_url ?? 'https://placehold.co/100x100?text=' . urlencode($blog->author?->name ?? 'A') }}" />
                    </div>
                    <div class="flex flex-col items-start">
                        <span class="text-xs font-bold uppercase tracking-wider text-gray-500">Written by</span>
                        <span
                            class="text-sm font-bold dark:text-white text-dark">{{ $blog->author?->name ?? 'GISYO TRAVEL Team' }}</span>
                    </div>
                </div>
                <div class="w-px h-8 bg-dark/10 dark:bg-white/10 hidden md:block"></div>
                <div class="flex flex-col items-center md:items-start text-dark dark:text-white">
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-500">Published</span>
                    <span class="text-sm font-bold">{{ $blog->created_at->format('F d, Y') }}</span>
                </div>
                <div class="w-px h-8 bg-dark/10 dark:bg-white/10 hidden md:block"></div>
                <div class="flex flex-col items-center md:items-start text-dark dark:text-white">
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-500">Read Time</span>
                    <span class="text-sm font-bold">{{ $blog->reading_time }}</span>
                </div>
            </div>
        </div>
    </section>
    <section class="w-full px-4 lg:px-20 pb-12">
        <div class="max-w-[1400px] mx-auto rounded-xl overflow-hidden shadow-sm">
            @php
            $coverImage = $blog->cover_image ? asset('storage/' . $blog->cover_image) : 'https://placehold.co/1200x500';
            @endphp
            <div class="aspect-[21/9] w-full bg-gray-200 bg-cover bg-center" data-alt="{{ $blog->title }}"
                style="background-image: url('{{ $coverImage }}');">
            </div>
        </div>
    </section>
    <section class="w-full px-6 lg:px-20 pb-20">
        <div class="max-w-[1400px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-12">
            <div class="hidden lg:flex lg:col-span-2 flex-col gap-6 pt-4">
                <div class="sticky top-28 flex flex-col gap-4">
                    <span class="text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">Share</span>
                    <button
                        class="size-10 flex items-center justify-center rounded-full border border-gray-200 dark:border-white/20 hover:border-dark hover:bg-dark hover:text-white dark:hover:bg-primary dark:hover:text-dark transition-all group dark:text-white">
                        <span class="material-symbols-outlined text-lg">share</span>
                    </button>
                </div>
            </div>
            <div class="col-span-1 lg:col-span-8 lg:px-8">
                @if ($blog->excerpt)
                <p class="text-xl md:text-2xl font-medium leading-relaxed mb-10 text-gray-800 dark:text-gray-200">
                    {{ $blog->excerpt }}
                </p>
                @endif
                <div
                    class="prose prose-lg dark:prose-invert max-w-none prose-headings:font-bold prose-headings:tracking-tight prose-a:text-primary prose-a:no-underline hover:prose-a:underline">
                    {!! nl2br(e($blog->content)) !!}
                </div>
                <div class="mt-16 pt-8 border-t border-dark/10 dark:border-white/10 flex flex-wrap gap-3">
                    <a class="px-4 py-2 bg-surface text-xs font-bold uppercase tracking-wide hover:bg-dark hover:text-white dark:hover:bg-primary dark:hover:text-dark transition-colors rounded-full dark:text-white dark:bg-white/10"
                        href="#">
                        Trekking
                    </a>
                    <a class="px-4 py-2 bg-surface text-xs font-bold uppercase tracking-wide hover:bg-dark hover:text-white dark:hover:bg-primary dark:hover:text-dark transition-colors rounded-full dark:text-white dark:bg-white/10"
                        href="#">
                        South America
                    </a>
                    <a class="px-4 py-2 bg-surface text-xs font-bold uppercase tracking-wide hover:bg-dark hover:text-white dark:hover:bg-primary dark:hover:text-dark transition-colors rounded-full dark:text-white dark:bg-white/10"
                        href="#">
                        Photography
                    </a>
                    <a class="px-4 py-2 bg-surface text-xs font-bold uppercase tracking-wide hover:bg-dark hover:text-white dark:hover:bg-primary dark:hover:text-dark transition-colors rounded-full dark:text-white dark:bg-white/10"
                        href="#">
                        Nature
                    </a>
                </div>
                <div
                    class="mt-12 p-8 bg-surface dark:bg-white/5 rounded-xl flex flex-col sm:flex-row gap-6 items-center sm:items-start text-center sm:text-left">
                    <div class="size-20 bg-gray-300 rounded-full overflow-hidden shrink-0">
                        <img alt="Author" class="w-full h-full object-cover"
                            src="{{ $blog->author?->profile_photo_url ?? 'https://placehold.co/100x100?text=' . urlencode($blog->author?->name ?? 'A') }}" />
                    </div>
                    <div class="flex-1">
                        <h4 class="text-lg font-bold uppercase tracking-tight mb-2 dark:text-white text-dark">About
                            {{ $blog->author?->name ?? 'The Author' }}
                        </h4>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mb-4 leading-relaxed">
                            Writer at GISYO TRAVEL. Sharing experiences and guides to help you explore the world.
                        </p>
                        <a class="text-xs font-bold uppercase tracking-widest text-dark dark:text-white border-b border-primary hover:bg-primary transition-colors pb-0.5"
                            href="#">
                            View Profile
                        </a>
                    </div>
                </div>
            </div>
            <div class="hidden lg:block lg:col-span-2">
            </div>
        </div>
    </section>

    <!-- Comments Section (Static Placeholder) -->
    <section
        class="w-full px-6 lg:px-20 py-16 bg-surface/30 dark:bg-white/5 border-t border-dark/5 dark:border-white/5">
        <div class="max-w-[800px] mx-auto">
            <h3 class="text-2xl font-black uppercase tracking-tight mb-10 dark:text-white text-dark">Comments (0)</h3>
            <div class="flex flex-col gap-8 mb-12">

            </div>
            <div class="bg-white dark:bg-white/5 p-6 rounded-lg shadow-sm border border-gray-100 dark:border-white/10">
                <h4 class="text-lg font-bold mb-6 dark:text-white text-dark">Leave a Reply</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <input
                        class="w-full bg-surface-light dark:bg-black/20 border border-gray-200 dark:border-white/10 p-3 rounded text-sm font-medium focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary dark:text-white"
                        placeholder="Name" type="text" />
                    <input
                        class="w-full bg-surface-light dark:bg-black/20 border border-gray-200 dark:border-white/10 p-3 rounded text-sm font-medium focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary dark:text-white"
                        placeholder="Email" type="email" />
                </div>
                <textarea
                    class="w-full bg-surface-light dark:bg-black/20 border border-gray-200 dark:border-white/10 p-3 rounded text-sm font-medium focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary h-32 mb-4 dark:text-white"
                    placeholder="Write your comment here..."></textarea>
                <button
                    class="bg-dark text-white px-6 py-3 text-xs font-bold uppercase tracking-widest hover:bg-primary hover:text-dark transition-colors rounded-sm">
                    Post Comment
                </button>
            </div>
        </div>
    </section>

    <!-- Related Stories -->
    <section class="w-full px-6 lg:px-20 py-20 border-t border-dark/10 dark:border-white/10">
        <div class="max-w-[1400px] mx-auto">
            <div class="flex items-end justify-between mb-12">
                <h2 class="text-3xl font-black tracking-tighter uppercase dark:text-white text-dark">Related Stories
                </h2>
                <a class="text-sm font-bold uppercase tracking-widest hover:text-primary transition-colors dark:text-white text-dark"
                    href="{{ route('travels.blog') }}">View All</a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($related as $rel)
                @php
                $relCoverImage = $rel->cover_image ? asset('storage/' . $rel->cover_image) : 'https://placehold.co/400x300';
                @endphp
                <article class="flex flex-col group cursor-pointer"
                    onclick="window.location='{{ route('travels.blog-detail', $rel->slug) }}'">
                    <div class="overflow-hidden rounded-lg mb-5 relative">
                        <div class="aspect-[4/3] bg-gray-200 bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                            data-alt="{{ $rel->title }}"
                            style='background-image: url("{{ $relCoverImage }}");'>
                        </div>
                        <div
                            class="absolute inset-0 bg-dark/0 group-hover:bg-primary/20 transition-colors duration-300">
                        </div>
                    </div>
                    <div class="flex flex-col gap-2">
                        <div
                            class="flex justify-between items-center text-[10px] font-bold uppercase tracking-widest text-gray-500">
                            <span>{{ $rel->category }}</span>
                            <span>{{ $rel->created_at->format('M d') }}</span>
                        </div>
                        <h3
                            class="text-xl font-bold leading-tight group-hover:text-dark transition-colors dark:text-white text-dark">
                            {{ $rel->title }}
                        </h3>
                    </div>
                </article>
                @empty
                <div class="col-span-3 text-center text-gray-500">No related stories found.</div>
                @endforelse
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