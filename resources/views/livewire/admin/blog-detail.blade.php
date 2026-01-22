<div
    class="flex-1 bg-white rounded-none lg:rounded-2xl border-t lg:border border-gray-200 p-6 lg:p-8 flex flex-col gap-8 shadow-xl">
    @if ($blog)
        <!-- Detail Header -->
        <!-- Detail Header -->
        <div
            class="flex flex-col md:flex-row md:items-start justify-between gap-4 border-b border-gray-100 pb-6 shrink-0">
            <div class="flex flex-col gap-1 min-w-0">
                <div class="flex flex-wrap items-center gap-x-3 gap-y-2">
                    <h2 class="text-2xl font-black text-gray-900 uppercase tracking-tight">{{ $blog->title }}</h2>
                    @if ($blog->trashed())
                        <span class="text-xs font-bold px-2 py-1 rounded uppercase shrink-0 bg-red-100 text-red-700">
                            Trashed
                        </span>
                    @else
                        <span
                            class="text-xs font-bold px-2 py-1 rounded uppercase shrink-0 {{ $blog->is_published ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                            {{ $blog->is_published ? 'Published' : 'Draft' }}
                        </span>
                    @endif
                </div>
                <p class="text-gray-500 text-sm">
                    By <span class="text-gray-900 font-bold">{{ $blog->author->name ?? 'Unknown' }}</span> •
                    {{ $blog->created_at->format('M d, Y') }} •
                    {{ $blog->reading_time }}
                </p>
            </div>
            <div class="flex gap-3 shrink-0">
                @if ($blog->trashed())
                    <button wire:click="restoreBlog"
                        class="flex items-center justify-center gap-2 h-10 px-6 rounded-lg bg-green-500 hover:bg-green-600 text-white text-sm font-bold shadow-md transition-transform hover:scale-105">
                        <span class="material-symbols-outlined text-lg">restore_from_trash</span>
                        Restore
                    </button>
                @else
                    <a href="{{ route('admin.blogs.edit', $blog->id) }}"
                        class="flex items-center justify-center gap-2 h-10 px-6 rounded-lg bg-primary hover:bg-[#e6e205] text-gray-900 text-sm font-bold shadow-md transition-transform hover:scale-105">
                        <span class="material-symbols-outlined text-lg">edit</span>
                        Edit
                    </a>
                @endif
            </div>
        </div>

        <!-- Cover Image -->
        @if ($blog->cover_image)
            <div class="w-full h-64 rounded-2xl overflow-hidden shadow-lg shrink-0">
                <img src="{{ asset('storage/' . $blog->cover_image) }}" alt="{{ $blog->title }}"
                    class="w-full h-full object-cover {{ $blog->trashed() ? 'grayscale opacity-50' : '' }}">
            </div>
        @endif

        <!-- Content -->
        <div class="prose prose-sm md:prose-base max-w-none text-gray-700">
            {!! nl2br(e($blog->content)) !!}
        </div>

        <!-- Footer Meta -->
        <div
            class="mt-auto pt-6 flex justify-between items-center text-[10px] font-bold text-gray-400 uppercase tracking-widest border-t border-gray-50 shrink-0">
            <p>ID: <span class="font-mono text-gray-900 ml-1">#{{ $blog->id }}</span></p>
            @if ($blog->trashed())
                <button wire:click="forceDeleteBlog"
                    wire:confirm="This action cannot be undone. Are you sure you want to PERMANENTLY delete this article?"
                    class="text-red-600 hover:text-red-800 transition-colors flex items-center gap-1.5 active:scale-95 bg-red-50 px-3 py-1.5 rounded-lg border border-red-100">
                    <span class="material-symbols-outlined text-[18px]">delete_forever</span>
                    Delete Permanently
                </button>
            @else
                <button wire:click="deleteBlog" wire:confirm="Are you sure you want to move this article to trash?"
                    class="text-red-500 hover:text-red-700 transition-colors flex items-center gap-1.5 active:scale-95">
                    <span class="material-symbols-outlined text-[18px]">delete</span>
                    Move to Trash
                </button>
            @endif
        </div>
    @else
        <div class="flex flex-col items-center justify-center h-full text-center text-gray-400 gap-4">
            <div class="p-6 bg-gray-50 rounded-full">
                <span class="material-symbols-outlined text-4xl">article</span>
            </div>
            <div>
                <h3 class="text-gray-900 font-bold text-lg">Select an Article</h3>
                <p class="text-sm">Choose an article from the list to view details</p>
            </div>
        </div>
    @endif
</div>
