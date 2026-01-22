<div class="p-8">
    <form wire:submit="save" class="max-w-4xl mx-auto flex flex-col gap-8">
        <!-- Main Info -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Title -->
            <div class="col-span-2 flex flex-col gap-2">
                <label class="text-sm font-bold text-gray-900 uppercase tracking-wide">Article Title</label>
                <input wire:model.live="title" type="text"
                    class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/50 text-gray-900 placeholder-gray-400 @error('title') border-red-500 @enderror"
                    placeholder="e.g. 10 Hidden Gems in Bali">
                @error('title')
                    <span class="text-red-500 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <!-- Slug -->
            <div class="col-span-2 md:col-span-1 flex flex-col gap-2">
                <label class="text-sm font-bold text-gray-900 uppercase tracking-wide">Slug</label>
                <div class="flex items-center px-4 py-3 rounded-lg border border-gray-200 bg-gray-50 text-gray-500">
                    <span class="text-xs mr-1">/blog/</span>
                    <input wire:model="slug" type="text"
                        class="w-full bg-transparent border-none p-0 focus:ring-0 text-gray-900 placeholder-gray-400 text-sm"
                        placeholder="10-hidden-gems-in-bali">
                </div>
                @error('slug')
                    <span class="text-red-500 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <!-- Category -->
            <div class="col-span-2 md:col-span-1 flex flex-col gap-2">
                <label class="text-sm font-bold text-gray-900 uppercase tracking-wide">Category</label>
                <select wire:model="category"
                    class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/50 text-gray-900 bg-white">
                    <option value="Stories">Stories & Experience</option>
                    <option value="Tips">Travel Tips</option>
                    <option value="News">News & Updates</option>
                    <option value="Destinations">Destination Reviews</option>
                </select>
            </div>

            <!-- Excerpt -->
            <div class="col-span-2 flex flex-col gap-2">
                <label class="text-sm font-bold text-gray-900 uppercase tracking-wide">Short Description
                    (Excerpt)</label>
                <textarea wire:model="excerpt" rows="3"
                    class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/50 text-gray-900 placeholder-gray-400 resize-none"
                    placeholder="Brief summary to show in listing..."></textarea>
            </div>

            <!-- Content -->
            <div class="col-span-2 flex flex-col gap-2">
                <label class="text-sm font-bold text-gray-900 uppercase tracking-wide">Content</label>
                <textarea wire:model="content" rows="15"
                    class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/50 text-gray-900 placeholder-gray-400 font-mono text-sm leading-relaxed"
                    placeholder="Write your amazing story here... (Markdown supported)"></textarea>
                @error('content')
                    <span class="text-red-500 text-xs">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Sidebar / Media -->
        <div class="flex flex-col gap-6 pt-6 border-t border-gray-100">
            <!-- Cover Image -->
            <div>
                <p class="text-sm font-bold text-gray-900 uppercase tracking-wide mb-3">Cover Image</p>
                <div class="relative group">
                    @if ($new_cover_image)
                        <img src="{{ $new_cover_image->temporaryUrl() }}"
                            class="w-full h-64 object-cover rounded-2xl shadow-sm border border-gray-100" />
                    @elseif ($cover_image)
                        <img src="{{ asset('storage/' . $cover_image) }}"
                            class="w-full h-64 object-cover rounded-2xl shadow-sm border border-gray-100" />
                    @else
                        <div
                            class="w-full h-64 bg-gray-50 border-2 border-dashed border-gray-200 rounded-2xl flex flex-col gap-2 items-center justify-center text-gray-400">
                            <span class="material-symbols-outlined text-4xl">image</span>
                            <span class="text-xs font-bold uppercase tracking-widest">No Cover Selected</span>
                        </div>
                    @endif

                    <label
                        class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-all flex flex-col gap-2 items-center justify-center cursor-pointer rounded-2xl backdrop-blur-[2px]">
                        <span class="material-symbols-outlined text-white text-4xl drop-shadow-lg">cloud_upload</span>
                        <span class="text-white text-xs font-bold uppercase tracking-widest drop-shadow-md">Change Cover
                            Image</span>
                        <input type="file" wire:model="new_cover_image" class="hidden" accept="image/*">
                    </label>
                </div>
                <div class="flex justify-between items-start mt-3 px-1">
                    <p class="text-xs text-gray-400 font-medium">Recommended: 1200x630px (Max 2MB)</p>
                    @error('new_cover_image')
                        <span class="text-red-500 text-xs font-bold">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Published Status -->
            <div class="flex items-center gap-4 pt-4">
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" wire:model="is_published" class="sr-only peer">
                    <div
                        class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary">
                    </div>
                    <span class="ml-3 text-sm font-bold text-gray-900 uppercase tracking-wide">Publish Article</span>
                </label>
                <div x-show="$wire.is_published" class="text-xs text-green-600 font-bold bg-green-50 px-2 py-1 rounded">
                    Will be visible live
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100">
            <a href="{{ route('admin.blogs') }}"
                class="px-6 py-2.5 rounded-lg border border-gray-200 text-gray-600 font-bold text-sm hover:bg-gray-50 transition-colors">
                Cancel
            </a>
            <button type="submit"
                class="px-8 py-2.5 rounded-lg bg-black text-white font-bold text-sm hover:bg-gray-800 shadow-lg hover:shadow-xl transition-all flex items-center gap-2">
                <span wire:loading.remove>Save Article</span>
                <span wire:loading class="material-symbols-outlined animate-spin text-sm">progress_activity</span>
            </button>
        </div>
    </form>
</div>
