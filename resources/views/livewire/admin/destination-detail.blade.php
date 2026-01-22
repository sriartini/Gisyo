<div
    class="flex-1 bg-white rounded-none lg:rounded-2xl border-t lg:border border-gray-200 p-6 lg:p-8 flex flex-col gap-8 shadow-xl">
    @if ($destination)
        <!-- Detail Header -->
        <div class="flex items-center justify-between border-b border-gray-100 pb-6 shrink-0">
            <div class="flex flex-col gap-1">
                <div class="flex items-center gap-3">
                    <h2 class="text-2xl font-black text-gray-900 uppercase tracking-tight">{{ $destination->name }},
                        {{ $destination->country }}</h2>
                    @if ($destination->is_featured)
                        <span class="material-symbols-outlined text-yellow-500 text-xl"
                            title="Featured Destination">star</span>
                    @endif
                </div>
                <p class="text-gray-500 text-sm">Last updated {{ $destination->updated_at->diffForHumans() }}</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.destinations.edit', $destination->id) }}"
                    class="flex items-center justify-center gap-2 h-10 px-6 rounded-lg bg-primary hover:bg-[#e6e205] text-gray-900 text-sm font-bold shadow-md transition-transform hover:scale-105">
                    <span class="material-symbols-outlined text-lg">edit</span>
                    Edit
                </a>
            </div>
        </div>

        <!-- Media Gallery -->
        <div class="flex flex-col gap-4 shrink-0">
            <div class="flex items-center justify-between">
                <h3 class="text-gray-900 font-bold text-sm uppercase tracking-wider">Media Gallery</h3>
            </div>
            <div class="grid grid-cols-4 gap-4 h-48">
                @if ($destination->cover_image)
                    <div class="col-span-2 row-span-2 relative group rounded-xl overflow-hidden cursor-pointer">
                        <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                            style="background-image: url('{{ asset('storage/' . $destination->cover_image) }}');">
                        </div>
                        <div
                            class="absolute top-2 left-2 bg-black/60 backdrop-blur-sm px-2 py-1 rounded text-[10px] font-bold text-white uppercase">
                            Main Cover
                        </div>
                    </div>
                @endif

                @if ($destination->gallery_images)
                    @foreach (array_slice($destination->gallery_images, 0, 3) as $image)
                        <div class="relative group rounded-xl overflow-hidden cursor-pointer">
                            <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                                style="background-image: url('{{ asset('storage/' . $image) }}');">
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

        <!-- Basic Info Form -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 shrink-0">
            <div class="col-span-2 flex flex-col gap-1 border-b border-gray-100 pb-2 mb-2">
                <h3 class="text-gray-900 font-bold text-sm uppercase tracking-wider">Basic Information</h3>
            </div>


            <div class="flex flex-col gap-2">
                <span class="text-gray-500 text-xs font-bold uppercase pl-1">Status</span>
                <div>
                    <span class="text-xs font-bold px-2 py-1 rounded uppercase bg-gray-100 text-gray-700">
                        {{ $destination->category->name ?? 'Draft' }}
                    </span>
                </div>
            </div>

            <div class="col-span-2 flex flex-col gap-2">
                <span class="text-gray-500 text-xs font-bold uppercase px-1">Description</span>
                <div class="bg-gray-50 rounded-2xl p-4 text-sm text-gray-700 leading-relaxed">
                    {{ $destination->description }}
                </div>
            </div>
        </div>

        <!-- Footer Meta -->
        <div
            class="mt-auto pt-6 flex justify-between items-center text-[10px] font-bold text-gray-400 uppercase tracking-widest border-t border-gray-50 shrink-0">
            <p>ID: <span class="font-mono text-gray-900 ml-1">#{{ $destination->id }}</span></p>
            <button wire:click="deleteDestination" wire:confirm="Are you sure you want to delete this destination?"
                class="text-red-500 hover:text-red-700 transition-colors flex items-center gap-1.5 active:scale-95">
                <span class="material-symbols-outlined text-[18px]">delete</span>
                Delete Destination
            </button>
        </div>
    @else
        <div class="flex flex-col items-center justify-center h-full text-center text-gray-400 gap-4">
            <div class="p-6 bg-gray-50 rounded-full">
                <span class="material-symbols-outlined text-4xl">travel_explore</span>
            </div>
            <div>
                <h3 class="text-gray-900 font-bold text-lg">Select a Destination</h3>
                <p class="text-sm">Choose a destination from the list to view details</p>
            </div>
        </div>
    @endif
</div>
