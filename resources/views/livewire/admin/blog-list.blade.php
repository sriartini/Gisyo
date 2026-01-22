<div class="w-full lg:w-[400px] flex-none flex flex-col gap-3 pr-2 py-4 lg:py-0">
    <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2 px-2">
        All Articles ({{ $blogs->count() }})
    </div>

    @foreach ($blogs as $blog)
        <div wire:click="selectBlog({{ $blog->id }})" wire:key="blog-{{ $blog->id }}"
            class="group relative flex items-center gap-4 p-3 rounded-xl border cursor-pointer transition-all
             {{ $selectedBlogId === $blog->id ? 'bg-white border-primary shadow-lg z-10' : 'bg-gray-50 hover:bg-white border-transparent hover:border-gray-200 hover:shadow-md' }}">

            @if ($selectedBlogId === $blog->id)
                <div class="absolute right-0 top-0 bottom-0 w-1 bg-primary rounded-r-xl"></div>
            @endif

            <div class="bg-center bg-no-repeat bg-cover rounded-lg w-16 h-16 shrink-0 shadow-inner {{ $selectedBlogId !== $blog->id ? 'grayscale group-hover:grayscale-0' : '' }} transition-all"
                style="background-image: url('{{ $blog->cover_image ? asset('storage/' . $blog->cover_image) : 'https://placehold.co/100x100?text=No+Image' }}');">
            </div>

            <div class="flex flex-col flex-1 min-w-0">
                <div class="flex justify-between items-start">
                    <h3 class="text-gray-900 font-bold text-base truncate">{{ $blog->title }}</h3>

                    @if ($blog->trashed())
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded uppercase bg-red-100 text-red-800">
                            Trashed
                        </span>
                    @else
                        <span
                            class="text-[10px] font-bold px-2 py-0.5 rounded uppercase {{ $blog->is_published ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-500' }}">
                            {{ $blog->is_published ? 'Published' : 'Draft' }}
                        </span>
                    @endif
                </div>
                <p class="text-gray-500 text-sm truncate">{{ $blog->category ?? 'Uncategorized' }}</p>
                <p class="text-gray-900 font-medium text-xs mt-1">
                    {{ $blog->author->name ?? 'Unknown Author' }} • {{ $blog->created_at->format('M d, Y') }}
                </p>
            </div>
        </div>
    @endforeach

    @if ($blogs->isEmpty())
        <div class="text-center py-10 text-gray-400">
            <span class="material-symbols-outlined text-4xl mb-2">article</span>
            <p class="text-sm font-medium">No articles found</p>
        </div>
    @endif
</div>
