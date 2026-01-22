<div class="w-full lg:w-[400px] flex-none flex flex-col gap-3 pr-2 py-4 lg:py-0">
    <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2 px-2">
        All Guides ({{ $totalCount ?? 0 }})
    </div>

    @foreach ($guides as $guide)
        <div wire:click="selectGuide({{ $guide->id }})" wire:key="guide-{{ $guide->id }}"
            class="group relative flex items-center gap-4 p-3 rounded-xl border cursor-pointer transition-all
             {{ $selectedGuideId === $guide->id ? 'bg-white border-primary shadow-lg z-10' : 'bg-gray-50 hover:bg-white border-transparent hover:border-gray-200 hover:shadow-md' }}">

            @if ($selectedGuideId === $guide->id)
                <div class="absolute right-0 top-0 bottom-0 w-1 bg-primary rounded-r-xl"></div>
            @endif

            <div class="bg-center bg-no-repeat bg-cover rounded-lg w-16 h-16 shrink-0 shadow-inner {{ $selectedGuideId !== $guide->id ? 'grayscale group-hover:grayscale-0' : '' }} transition-all"
                style="background-image: url('{{ $guide->photo ? asset('storage/' . $guide->photo) : 'https://placehold.co/100x100?text=' . urlencode(substr($guide->name, 0, 1)) }}');">
            </div>

            <div class="flex flex-col flex-1 min-w-0">
                <div class="flex justify-between items-start">
                    <h3 class="text-gray-900 font-bold text-base truncate">{{ $guide->name }}</h3>

                    @php
                        $statusColors = [
                            'active' => 'text-green-800 bg-green-100',
                            'inactive' => 'text-gray-500 bg-white border border-gray-200',
                        ];
                        $statusColor = $statusColors[$guide->status ?? 'inactive'] ?? $statusColors['inactive'];
                    @endphp

                    <span class="text-[10px] font-bold px-2 py-0.5 rounded uppercase {{ $statusColor }}">
                        {{ $guide->status }}
                    </span>
                </div>
                <p class="text-gray-500 text-sm truncate">{{ $guide->specialization ?? 'Tour Guide' }}</p>
                <div class="flex items-center gap-1 mt-1">
                    <span class="text-yellow-500 text-sm">★</span>
                    <span class="text-gray-900 font-medium text-sm">{{ number_format($guide->rating, 1) }}</span>
                    <span class="text-gray-500 text-xs">• {{ $guide->experience_years }}y exp.</span>
                </div>
            </div>
        </div>
    @endforeach

    @if ($guides->isEmpty())
        <div class="text-center py-10 text-gray-400">
            <span class="material-symbols-outlined text-4xl mb-2">person</span>
            <p class="text-sm font-medium">No guides found</p>
        </div>
    @endif
</div>
