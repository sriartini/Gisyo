<div class="flex flex-col gap-8">
    <!-- Filters & Search -->
    <div class="flex flex-col md:flex-row gap-4 justify-between items-center bg-white p-4 rounded-2xl border border-gray-100 shadow-sm">
        <div class="relative w-full md:w-96 group">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-primary transition-colors">search</span>
            <input wire:model.live.debounce.300ms="search"
                class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border-none focus:ring-2 focus:ring-primary/20 rounded-xl text-sm text-gray-900 placeholder-gray-400 transition-all outline-none"
                placeholder="Search destination, package name..." type="text" />
        </div>
        <div class="flex items-center gap-3 w-full md:w-auto overflow-x-auto pb-2 md:pb-0">
             <!-- Placeholder for future filters -->
            <select class="bg-gray-50 border-none text-sm font-bold text-gray-700 rounded-xl px-4 py-2 focus:ring-2 focus:ring-primary/20 cursor-pointer min-w-fit appearance-none">
                <option>Sort by: Newest</option>
                <option>Price: Low to High</option>
                <option>Price: High to Low</option>
            </select>
        </div>
    </div>

    <!-- Packages Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 pb-12">
        @forelse($packages as $package)
            <div class="group bg-white rounded-2xl border border-gray-100 overflow-hidden hover:shadow-2xl hover:border-primary/10 transition-all duration-500 flex flex-col">
                <div class="relative h-56 overflow-hidden">
                    @if($package->cover_image)
                        <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                            src="{{ Storage::url($package->cover_image) }}" alt="{{ $package->name }}" />
                    @else
                        <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-400">
                            <span class="material-symbols-outlined text-4xl">image</span>
                        </div>
                    @endif
                    
                    <div class="absolute top-4 left-4 {{ $package->status === 'active' ? 'bg-white/95 text-gray-900' : 'bg-gray-100 text-gray-500' }} backdrop-blur-sm px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-sm">
                        {{ $package->status }}
                    </div>
                    
                    <!-- Delete Button (using wire:click) -->
                     <button wire:click="delete({{ $package->id }})" wire:confirm="Are you sure you want to delete this package?"
                        class="absolute top-4 right-4 h-10 w-10 bg-white/95 backdrop-blur-sm rounded-full flex items-center justify-center text-red-500 hover:bg-red-50 transition-all shadow-sm opacity-0 group-hover:opacity-100 translate-y-2 group-hover:translate-y-0 duration-300 z-10">
                        <span class="material-symbols-outlined text-[20px]">delete</span>
                    </button>
                    
                    <!-- Edit Button Link Overlay -->
                    <a href="{{ route('admin.packages.edit', $package->id) }}" class="absolute inset-0 z-0"></a>
                </div>
                <div class="p-6 flex flex-col flex-1 gap-4">
                    <div class="flex justify-between items-start">
                        <div class="flex flex-col">
                            <h3 class="text-lg font-black text-gray-900 leading-tight group-hover:text-primary transition-colors uppercase tracking-tight">
                                {{ $package->name }}
                            </h3>
                            <p class="text-[10px] text-gray-400 font-black mt-1 uppercase tracking-[0.2em]">{{ $package->location }}</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-2.5 py-1 bg-gray-50 text-[10px] font-black text-gray-500 rounded-lg border border-gray-100 flex items-center gap-1.5 uppercase">
                            <span class="material-symbols-outlined text-[16px]">schedule</span> {{ $package->duration }}
                        </span>
                        <span class="px-2.5 py-1 bg-gray-50 text-[10px] font-black text-gray-500 rounded-lg border border-gray-100 flex items-center gap-1.5 uppercase">
                            <span class="material-symbols-outlined text-[16px]">group</span> Max {{ $package->max_group_size }}
                        </span>
                    </div>
                    <div class="h-px bg-gray-50 w-full"></div>
                    
                    <!-- Facilities Icons -->
                    <div class="flex items-center gap-4 text-gray-300">
                        @if($package->facilities)
                            @foreach(array_slice($package->facilities, 0, 4) as $facilityId)
                                @php
                                    $iconMap = [
                                        'wifi' => 'wifi', 'desk' => 'desk', 'meals' => 'restaurant', 
                                        'transport' => 'directions_bus', 'hiking' => 'hiking', 
                                        'guide' => 'face', 'hotel' => 'hotel', 'translation' => 'translate'
                                    ];
                                @endphp
                                @if(isset($iconMap[$facilityId]))
                                    <span class="material-symbols-outlined text-[20px] hover:text-primary transition-colors cursor-help"
                                        title="{{ ucfirst($facilityId) }}">{{ $iconMap[$facilityId] }}</span>
                                @endif
                            @endforeach
                        @endif
                    </div>

                    <div class="mt-auto flex items-center justify-between pt-4 border-t border-gray-50">
                        <div class="flex flex-col">
                            <span class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Starting from</span>
                            <span class="text-2xl font-black text-gray-900 tracking-tighter">{{ $package->formatted_price }}</span>
                        </div>
                        <a href="{{ route('admin.packages.edit', $package->id) }}"
                            class="h-10 px-6 rounded-xl border-2 border-gray-900 text-gray-900 text-[10px] font-black uppercase tracking-widest hover:bg-primary hover:border-primary transition-all active:scale-95 flex items-center">
                            Edit
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full flex flex-col items-center justify-center p-12 text-center text-gray-400">
                <span class="material-symbols-outlined text-6xl mb-4">search_off</span>
                <p class="text-lg font-bold">No packages found.</p>
                <p class="text-sm">Try adjusting your search terms.</p>
            </div>
        @endforelse

        <!-- Create New Card Placeholder -->
        <a href="{{ route('admin.packages.create') }}"
            class="group bg-gray-50 rounded-2xl border-2 border-dashed border-gray-100 flex flex-col items-center justify-center p-8 gap-6 hover:border-primary hover:bg-white hover:shadow-2xl transition-all duration-500 min-h-[460px] active:scale-[0.98]">
            <div class="h-20 w-20 rounded-3xl bg-white shadow-sm flex items-center justify-center group-hover:bg-primary transition-all group-hover:rotate-6 group-hover:scale-110">
                <span class="material-symbols-outlined text-gray-300 text-4xl group-hover:text-gray-900 transition-colors">add</span>
            </div>
            <div class="text-center">
                <h3 class="text-lg font-black text-gray-400 group-hover:text-gray-900 transition-colors uppercase tracking-tight">Create New Package</h3>
                <p class="text-[10px] text-gray-400 mt-2 max-w-[200px] font-bold uppercase tracking-widest">Add a new destination to your growing inventory</p>
            </div>
        </a>
    </div>

    <!-- Pagination -->
    <div class="pt-8 border-t border-gray-100 pb-12">
        {{ $packages->links() }}
    </div>
</div>
