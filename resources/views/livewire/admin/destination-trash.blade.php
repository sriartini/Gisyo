<div class="px-8 py-8 w-full mx-auto flex flex-col gap-6">
    <!-- Header -->
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="flex flex-col gap-2 max-w-2xl">
            <h1 class="text-4xl font-black text-gray-900 tracking-tight uppercase">Destination Trash</h1>
            <p class="text-gray-500 text-base">
                Recover deleted destinations or permanently remove them. ({{ $count }} items)
            </p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.destinations') }}"
                class="h-12 px-6 bg-white border border-gray-300 text-gray-900 font-bold text-sm uppercase tracking-wide rounded-lg hover:bg-gray-50 transition-all flex items-center gap-2">
                <span class="material-symbols-outlined">arrow_back</span>
                Back to Destinations
            </a>
            @if ($count > 0)
                <button wire:click="emptyTrash"
                    wire:confirm="Are you sure you want to permanently delete all items? This cannot be undone!"
                    class="h-12 px-6 bg-red-500 hover:bg-red-600 text-white font-bold text-sm uppercase tracking-wide rounded-lg transition-all flex items-center gap-2">
                    <span class="material-symbols-outlined">delete_forever</span>
                    Empty Trash
                </button>
            @endif
        </div>
    </div>

    <!-- Flash Message -->
    @if (session()->has('message'))
        <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-xl text-sm font-bold">
            {{ session('message') }}
        </div>
    @endif

    <!-- Trashed Items -->
    @if ($count > 0)
        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                            Destination</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Country
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Deleted
                            At</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">
                            Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($trashedDestinations as $destination)
                        <tr wire:key="destination-{{ $destination->id }}" class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-lg bg-cover bg-center"
                                        style="background-image: url('{{ $destination->cover_image ? asset('storage/' . $destination->cover_image) : 'https://placehold.co/100x100?text=No+Image' }}');">
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-900">{{ $destination->name }}</p>
                                        <p class="text-xs text-gray-500">ID: #{{ $destination->id }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $destination->country }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ $destination->deleted_at->diffForHumans() }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <button wire:click="restore({{ $destination->id }})"
                                        class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white text-xs font-bold rounded-lg transition-colors flex items-center gap-1">
                                        <span class="material-symbols-outlined text-sm">restore</span>
                                        Restore
                                    </button>
                                    <button wire:click="forceDelete({{ $destination->id }})"
                                        wire:confirm="Permanently delete this destination? This cannot be undone!"
                                        class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white text-xs font-bold rounded-lg transition-colors flex items-center gap-1">
                                        <span class="material-symbols-outlined text-sm">delete_forever</span>
                                        Delete Forever
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-12 text-center">
            <span class="material-symbols-outlined text-6xl text-gray-300 mb-4 block">delete_outline</span>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Trash is Empty</h3>
            <p class="text-gray-500">No deleted destinations found.</p>
        </div>
    @endif
</div>
