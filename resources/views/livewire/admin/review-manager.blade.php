<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    <!-- Left Column: List -->
    <div class="lg:col-span-7 flex flex-col gap-4">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-black-accent dark:text-white flex items-center gap-2">
                <span class="material-symbols-outlined">group</span>
                Recent Reviews
            </h2>
            <span class="text-sm font-medium text-gray-500">Total: {{ $testimonials->total() }}</span>
        </div>
        <div
            class="overflow-hidden rounded-xl border border-black/10 dark:border-white/10 bg-white dark:bg-[#1a190b] shadow-sm">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 dark:bg-white/5 border-b border-black/5 dark:border-white/5">
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">User</th>
                        <th
                            class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider hidden sm:table-cell">
                            Destination</th>
                        <th
                            class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider hidden md:table-cell">
                            Date</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-right">Status
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/5 dark:divide-white/5">
                    @forelse($testimonials as $t)
                        <tr wire:click="selectReview({{ $t->id }})"
                            class="group hover:bg-gray-50 dark:hover:bg-white/5 transition-colors cursor-pointer {{ $selectedId == $t->id ? 'bg-primary/5 dark:bg-primary/10' : '' }}">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="size-10 rounded-full bg-gray-200 bg-cover bg-center"
                                        style="background-image: url('{{ $t->photo ? asset('storage/' . $t->photo) : 'https://placehold.co/100x100?text=' . urlencode(substr($t->name, 0, 1)) }}');">
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-black-accent dark:text-white">
                                            {{ $t->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $t->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 hidden sm:table-cell">
                                <span
                                    class="text-sm font-medium text-black-accent dark:text-gray-300">{{ $t->destination }}</span>
                            </td>
                            <td class="px-6 py-4 hidden md:table-cell">
                                <span class="text-sm text-gray-500">{{ $t->created_at->format('M d, Y') }}</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if ($t->status === 'pending')
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-yellow-100 text-yellow-800">
                                        Pending
                                    </span>
                                @elseif($t->status === 'approved')
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-800">
                                        Approved
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-800">
                                        Rejected
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-gray-500">No reviews found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-2">
            {{ $testimonials->links() }}
        </div>
    </div>

    <!-- Right Column: Detail -->
    <div class="lg:col-span-5 flex flex-col gap-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <h2 class="text-xl font-bold text-black-accent dark:text-white flex items-center gap-2">
                    <span class="material-symbols-outlined">verified</span>
                    Review Approval
                </h2>
                @if ($pendingCount > 0)
                    <span class="bg-primary text-black text-xs font-bold px-2 py-0.5 rounded-full">{{ $pendingCount }}
                        Pending</span>
                @endif
            </div>
            @if ($pendingCount > 0)
                <button wire:click="approveAll" wire:confirm="Approve all pending reviews?"
                    class="text-xs font-bold uppercase tracking-wide text-primary bg-black hover:bg-black/80 px-3 py-1.5 rounded transition-colors">Approve
                    All</button>
            @endif
        </div>

        @if ($selectedTestimonial)
            <div
                class="flex flex-col p-6 rounded-xl bg-white dark:bg-[#1a190b] border border-black/10 dark:border-white/10 shadow-lg sticky top-8">

                <div class="flex justify-between items-start mb-6">
                    <div class="flex items-center gap-4">
                        <div class="size-16 rounded-full bg-cover bg-center bg-gray-200 border-2 border-primary"
                            style="background-image: url('{{ $selectedTestimonial->photo ? asset('storage/' . $selectedTestimonial->photo) : 'https://placehold.co/100x100?text=' . urlencode(substr($selectedTestimonial->name, 0, 1)) }}');">
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-black-accent dark:text-white">
                                {{ $selectedTestimonial->name }}</h3>
                            <div class="flex items-center gap-2 text-sm text-gray-500">
                                <span class="material-symbols-outlined text-[16px]">location_on</span>
                                {{ $selectedTestimonial->destination }}
                            </div>
                            <div class="flex items-center gap-2 text-sm text-gray-500 mt-1">
                                <span class="material-symbols-outlined text-[16px]">calendar_today</span>
                                {{ $selectedTestimonial->created_at->diffForHumans() }}
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-col items-end gap-2">
                        <div class="flex text-primary">
                            @for ($i = 1; $i <= 5; $i++)
                                <span
                                    class="material-symbols-outlined text-[20px] {{ $i <= $selectedTestimonial->rating ? 'fill-1' : '' }}">star</span>
                            @endfor
                        </div>
                        <span
                            class="text-2xl font-black text-black-accent dark:text-white">{{ number_format($selectedTestimonial->rating, 1) }}</span>
                    </div>
                </div>

                <div class="mb-8">
                    <span class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-2 block">Review
                        Content</span>
                    <div class="p-4 bg-gray-50 dark:bg-white/5 rounded-lg border border-black/5 dark:border-white/5">
                        <p class="text-base text-gray-700 dark:text-gray-300 leading-relaxed italic">
                            "{{ $selectedTestimonial->review }}"
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 pt-6 border-t border-black/10 dark:border-white/10">
                    <button wire:click="toggleStatus"
                        class="flex items-center justify-center gap-2 py-3 rounded-lg font-bold transition-colors {{ $selectedTestimonial->status === 'approved' ? 'bg-red-100 text-red-600 hover:bg-red-200' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                        <span
                            class="material-symbols-outlined">{{ $selectedTestimonial->status === 'approved' ? 'close' : 'check' }}</span>
                        {{ $selectedTestimonial->status === 'approved' ? 'Reject' : 'Approve' }}
                    </button>

                    <button wire:click="delete" wire:confirm="Delete this review?"
                        class="flex items-center justify-center gap-2 py-3 rounded-lg font-bold bg-gray-100 text-gray-600 hover:bg-red-100 hover:text-red-600 transition-colors">
                        <span class="material-symbols-outlined">delete</span>
                        Delete
                    </button>
                </div>

                <div class="mt-4 pt-4 border-t border-black/10 dark:border-white/10 flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wide text-gray-500">Feature on Home</span>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" wire:click="toggleFeatured" class="sr-only peer"
                            {{ $selectedTestimonial->is_featured ? 'checked' : '' }}
                            {{ $selectedTestimonial->status !== 'approved' ? 'disabled' : '' }}>
                        <div
                            class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary">
                        </div>
                    </label>
                </div>

                @if ($selectedTestimonial->status !== 'approved')
                    <p class="text-xs text-center text-yellow-600 mt-2 font-medium">Must approve first to feature</p>
                @endif
            </div>
        @else
            <div
                class="flex flex-col items-center justify-center p-10 rounded-xl bg-white dark:bg-[#1a190b] border border-dashed border-black/20 dark:border-white/20 h-[400px] text-center">
                <span class="material-symbols-outlined text-6xl text-gray-300 mb-4">rate_review</span>
                <p class="text-gray-500 font-medium">Select a review from the list to manage it.</p>
            </div>
        @endif
    </div>
</div>
