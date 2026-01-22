<div class="flex flex-col gap-4">
    @forelse($testimonials as $testimonial)
        <div
            class="flex flex-col p-5 rounded-xl bg-white dark:bg-[#1a190b] border border-black/10 dark:border-white/10 shadow-sm transition-all hover:shadow-md {{ $testimonial->status === 'pending' ? 'border-l-4 border-l-yellow-400' : '' }}">
            <div class="flex justify-between items-start mb-3">
                <div class="flex items-center gap-3">
                    <div class="size-10 rounded-full bg-cover bg-center bg-gray-200"
                        style="background-image: url('{{ $testimonial->photo ? asset('storage/' . $testimonial->photo) : 'https://placehold.co/100x100?text=' . urlencode(substr($testimonial->name, 0, 1)) }}');">
                    </div>
                    <div>
                        <p class="text-sm font-bold text-black-accent dark:text-white">{{ $testimonial->name }}</p>
                        <p class="text-xs text-gray-500">{{ $testimonial->destination }} •
                            {{ $testimonial->created_at->format('M d') }}</p>
                    </div>
                </div>
                <div class="flex text-primary">
                    @for ($i = 1; $i <= 5; $i++)
                        <span
                            class="material-symbols-outlined text-[18px] {{ $i <= $testimonial->rating ? 'fill-1' : '' }}">star</span>
                    @endfor
                </div>
            </div>
            <p class="text-sm text-gray-700 dark:text-gray-300 leading-relaxed mb-4">
                "{{ $testimonial->review }}"
            </p>

            @if ($testimonial->status === 'pending')
                <div class="flex items-center gap-2 mb-4">
                    <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-2 py-0.5 rounded">Pending
                        Approval</span>
                </div>
            @endif

            <div class="flex items-center justify-between pt-4 border-t border-black/5 dark:border-white/5 gap-4">

                <div class="flex items-center gap-4">
                    <!-- Toggle Status -->
                    <button wire:click="toggleStatus({{ $testimonial->id }})"
                        class="text-xs font-bold uppercase tracking-wide px-3 py-1.5 rounded transition-colors {{ $testimonial->status === 'approved' ? 'bg-red-100 text-red-600 hover:bg-red-200' : 'bg-green-100 text-green-600 hover:bg-green-200' }}">
                        {{ $testimonial->status === 'approved' ? 'Reject / Hide' : 'Approve' }}
                    </button>

                    <!-- Delete -->
                    <button wire:click="delete({{ $testimonial->id }})"
                        wire:confirm="Are you sure you want to delete this review?"
                        class="text-xs font-bold uppercase tracking-wide text-gray-400 hover:text-red-500 transition-colors flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px]">delete</span>
                    </button>
                </div>

                <!-- Featured Toggle -->
                <div class="flex items-center gap-2" title="Show on Home Page">
                    <span
                        class="text-xs font-bold uppercase tracking-wide {{ $testimonial->is_featured ? 'text-green-600 dark:text-green-400' : 'text-gray-400' }} flex items-center gap-1">
                        <span
                            class="w-1.5 h-1.5 rounded-full {{ $testimonial->is_featured ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                        {{ $testimonial->is_featured ? 'Featured' : 'Hidden' }}
                    </span>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" wire:click="toggleFeatured({{ $testimonial->id }})" class="sr-only peer"
                            {{ $testimonial->is_featured ? 'checked' : '' }}
                            {{ $testimonial->status !== 'approved' ? 'disabled' : '' }}>
                        <div
                            class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary">
                        </div>
                    </label>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-8 text-gray-500">
            No reviews found.
        </div>
    @endforelse

    <div class="mt-4">
        {{ $testimonials->links() }}
    </div>
</div>
