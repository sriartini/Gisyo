<div
    class="flex-1 bg-white rounded-none lg:rounded-2xl border-t lg:border border-gray-200 p-6 lg:p-8 flex flex-col gap-8 shadow-xl">
    @if ($guide)
        <!-- Detail Header -->
        <div class="flex items-center justify-between border-b border-gray-100 pb-6 shrink-0">
            <div class="flex flex-col gap-1">
                <div class="flex items-center gap-3">
                    <h2 class="text-2xl font-black text-gray-900 uppercase tracking-tight">{{ $guide->name }}</h2>
                    <div class="flex items-center gap-1">
                        <span class="text-yellow-500">★</span>
                        <span class="text-lg font-bold">{{ number_format($guide->rating, 1) }}</span>
                    </div>
                </div>
                <p class="text-gray-500 text-sm">Last updated {{ $guide->updated_at->diffForHumans() }}</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.guides.edit', $guide->id) }}"
                    class="flex items-center justify-center gap-2 h-10 px-6 rounded-lg bg-primary hover:bg-[#e6e205] text-gray-900 text-sm font-bold shadow-md transition-transform hover:scale-105">
                    <span class="material-symbols-outlined text-lg">edit</span>
                    Edit
                </a>
            </div>
        </div>

        <!-- Profile Photo -->
        <div class="flex flex-col gap-4 shrink-0">
            <div class="flex items-center justify-between">
                <h3 class="text-gray-900 font-bold text-sm uppercase tracking-wider">Profile Photo</h3>
            </div>
            <div class="w-48 h-48 rounded-2xl overflow-hidden shadow-lg">
                <img src="{{ $guide->photo ? asset('storage/' . $guide->photo) : 'https://placehold.co/400x400?text=' . urlencode($guide->name) }}"
                    alt="{{ $guide->name }}" class="w-full h-full object-cover">
            </div>
        </div>

        <!-- Basic Info -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 shrink-0">
            <div class="col-span-2 flex flex-col gap-1 border-b border-gray-100 pb-2 mb-2">
                <h3 class="text-gray-900 font-bold text-sm uppercase tracking-wider">Contact Information</h3>
            </div>

            <div class="flex flex-col gap-2">
                <span class="text-gray-500 text-xs font-bold uppercase pl-1">Email</span>
                <p class="text-base font-medium text-gray-900">{{ $guide->email }}</p>
            </div>

            <div class="flex flex-col gap-2">
                <span class="text-gray-500 text-xs font-bold uppercase pl-1">Phone</span>
                <p class="text-base font-medium text-gray-900">{{ $guide->phone ?? 'N/A' }}</p>
            </div>

            <div class="flex flex-col gap-2">
                <span class="text-gray-500 text-xs font-bold uppercase pl-1">Specialization</span>
                <p class="text-base font-medium text-gray-900">{{ $guide->specialization ?? 'General Tour Guide' }}</p>
            </div>

            <div class="flex flex-col gap-2">
                <span class="text-gray-500 text-xs font-bold uppercase pl-1">Experience</span>
                <p class="text-base font-medium text-gray-900">{{ $guide->experience_years }} years</p>
            </div>

            <div class="flex flex-col gap-2">
                <span class="text-gray-500 text-xs font-bold uppercase pl-1">Status</span>
                <div>
                    <span
                        class="text-xs font-bold px-2 py-1 rounded uppercase {{ $guide->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                        {{ $guide->status }}
                    </span>
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <span class="text-gray-500 text-xs font-bold uppercase pl-1">Languages</span>
                <div class="flex flex-wrap gap-2">
                    @if ($guide->languages && count($guide->languages) > 0)
                        @foreach ($guide->languages as $language)
                            <span
                                class="text-xs font-medium px-2 py-1 rounded bg-blue-50 text-blue-700">{{ $language }}</span>
                        @endforeach
                    @else
                        <span class="text-sm text-gray-500">No languages specified</span>
                    @endif
                </div>
            </div>

            <div class="col-span-2 flex flex-col gap-2">
                <span class="text-gray-500 text-xs font-bold uppercase px-1">Bio</span>
                <div
                    class="bg-gray-50 rounded-2xl p-4 text-sm text-gray-700 leading-relaxed break-words whitespace-pre-wrap overflow-hidden">
                    {{ $guide->bio ?? 'No bio available' }}
                </div>
            </div>
        </div>

        <!-- Footer Meta -->
        <div
            class="mt-auto pt-6 flex justify-between items-center text-[10px] font-bold text-gray-400 uppercase tracking-widest border-t border-gray-50 shrink-0">
            <p>ID: <span class="font-mono text-gray-900 ml-1">#{{ $guide->id }}</span></p>
            <button wire:click="deleteGuide" wire:confirm="Are you sure you want to delete this guide?"
                class="text-red-500 hover:text-red-700 transition-colors flex items-center gap-1.5 active:scale-95">
                <span class="material-symbols-outlined text-[18px]">delete</span>
                Delete Guide
            </button>
        </div>
    @else
        <div class="flex flex-col items-center justify-center h-full text-center text-gray-400 gap-4">
            <div class="p-6 bg-gray-50 rounded-full">
                <span class="material-symbols-outlined text-4xl">person</span>
            </div>
            <div>
                <h3 class="text-gray-900 font-bold text-lg">Select a Guide</h3>
                <p class="text-sm">Choose a guide from the list to view details</p>
            </div>
        </div>
    @endif
</div>
