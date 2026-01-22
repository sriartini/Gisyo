<div class="w-full lg:w-[400px] flex-none flex flex-col gap-3 pr-2 py-4 lg:py-0">
    <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2 px-2">
        All Destinations ({{ $totalCount ?? 0 }})
    </div>

    @foreach($destinations as $destination)
        <div wire:click="selectDestination({{ $destination->id }})"
             wire:key="destination-{{ $destination->id }}"
             class="group relative flex items-center gap-4 p-3 rounded-xl border cursor-pointer transition-all
             {{ $selectedDestinationId === $destination->id ? 'bg-white border-primary shadow-lg z-10' : 'bg-gray-50 hover:bg-white border-transparent hover:border-gray-200 hover:shadow-md' }}">
             
            @if($selectedDestinationId === $destination->id)
                <div class="absolute right-0 top-0 bottom-0 w-1 bg-primary rounded-r-xl"></div>
            @endif

            <div class="bg-center bg-no-repeat bg-cover rounded-lg w-16 h-16 shrink-0 shadow-inner {{ $selectedDestinationId !== $destination->id ? 'grayscale group-hover:grayscale-0' : '' }} transition-all"
                 style="background-image: url('{{ $destination->cover_image ? asset('storage/' . $destination->cover_image) : 'https://placehold.co/100x100?text=No+Image' }}');">
            </div>
            
            <div class="flex flex-col flex-1 min-w-0">
                <div class="flex justify-between items-start">
                    <h3 class="text-gray-900 font-bold text-base truncate">{{ $destination->name }}</h3>
                    
                    @php
                        $statusColors = [
                            'published' => 'text-yellow-800 bg-yellow-100',
                            'draft' => 'text-gray-500 bg-white border border-gray-200',
                            'hidden' => 'text-gray-400 bg-gray-100',
                            'archived' => 'text-red-800 bg-red-100'
                        ];
                        $statusColor = $statusColors[$destination->category->slug ?? 'draft'] ?? $statusColors['draft'];
                    @endphp
                    
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded uppercase {{ $statusColor }}">
                        {{ $destination->category->name ?? 'Draft' }}
                    </span>
                </div>
                <p class="text-gray-500 text-sm truncate">{{ $destination->country }}</p>
                <p class="text-gray-900 font-medium text-sm mt-1">
                    {{ $destination->formatted_price }} <span class="text-gray-500 font-normal text-xs">/ person</span>
                </p>
            </div>
        </div>
    @endforeach

    @if($destinations->isEmpty())
        <div class="text-center py-10 text-gray-400">
            <span class="material-symbols-outlined text-4xl mb-2">landscape</span>
            <p class="text-sm font-medium">No destinations found</p>
        </div>
    @endif
</div>
