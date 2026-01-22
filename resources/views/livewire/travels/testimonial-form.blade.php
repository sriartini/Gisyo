<div
    class="lg:col-span-7 bg-white dark:bg-zinc-900 border-x border-b lg:border border-dark/10 lg:rounded-2xl p-6 md:p-10 lg:p-12 shadow-sm">
    @if ($success)
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
            <strong class="font-bold">Thank you!</strong>
            <span class="block sm:inline">Your review has been submitted successfully and is pending approval.</span>
            <span class="absolute top-0 bottom-0 right-0 px-4 py-3" wire:click="$set('success', false)">
                <svg class="fill-current h-6 w-6 text-green-500" role="button" xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 20 20">
                    <title>Close</title>
                    <path
                        d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z" />
                </svg>
            </span>
        </div>
    @endif

    <form wire:submit.prevent="save" class="flex flex-col gap-8">
        <!-- Rating Section -->
        <div class="flex flex-col gap-4 border-b border-dark/10 pb-8">
            <h3 class="text-2xl font-bold tracking-tight dark:text-white text-dark">Rate your experience</h3>
            <p class="text-gray-500 text-sm font-medium">How would you rate your overall trip experience?</p>
            <div class="flex items-center gap-2 group/rating">
                @for ($i = 1; $i <= 5; $i++)
                    <button class="transition-colors duration-200" type="button"
                        wire:click="setRating({{ $i }})" wire:mouseenter="setHover({{ $i }})"
                        wire:mouseleave="setHover(0)">
                        <span
                            class="material-symbols-outlined text-4xl fill-current {{ ($hover ?: $rating) >= $i ? 'text-primary' : 'text-gray-400' }}"
                            style="font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 48;">star</span>
                    </button>
                @endfor
                <span class="ml-4 text-sm font-bold text-dark bg-primary/20 px-2 py-1 rounded">
                    {{ number_format($rating, 1) }} / 5.0
                </span>
            </div>
            @error('rating')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>
        <!-- Text Fields -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <label class="flex flex-col w-full">
                <span class="text-xs font-bold uppercase tracking-widest text-dark dark:text-white mb-2">Full Name
                    <span class="text-red-500">*</span></span>
                <input wire:model="name"
                    class="form-input w-full rounded-lg bg-background-light dark:bg-zinc-800 border-dark/10 text-dark dark:text-white placeholder:text-gray-400 focus:border-dark dark:focus:border-primary focus:ring-0 focus:bg-white h-14 px-4 text-base font-medium transition-all duration-200"
                    placeholder="Enter your name" type="text" />
                @error('name')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </label>
            <label class="flex flex-col w-full">
                <span class="text-xs font-bold uppercase tracking-widest text-dark dark:text-white mb-2">Email
                    Address</span>
                <input wire:model="email"
                    class="form-input w-full rounded-lg bg-background-light dark:bg-zinc-800 border-dark/10 text-dark dark:text-white placeholder:text-gray-400 focus:border-dark dark:focus:border-primary focus:ring-0 focus:bg-white h-14 px-4 text-base font-medium transition-all duration-200"
                    placeholder="name@example.com" type="email" />
                @error('email')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </label>
            <label class="flex flex-col w-full md:col-span-2">
                <span class="text-xs font-bold uppercase tracking-widest text-dark dark:text-white mb-2">Destination
                    Visited
                    <span class="text-red-500">*</span></span>
                <div class="relative">
                    <span
                        class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">location_on</span>
                    <select wire:model="destination"
                        class="form-select w-full rounded-lg bg-background-light dark:bg-zinc-800 border-dark/10 text-dark dark:text-white focus:border-dark dark:focus:border-primary focus:ring-0 focus:bg-white h-14 pl-12 pr-4 text-base font-medium transition-all duration-200 cursor-pointer appearance-none">
                        <option value="" selected>Select Destination</option>
                        @foreach ($destinationsList as $dest)
                            <option value="{{ $dest->name }}">{{ $dest->name }}</option>
                        @endforeach
                    </select>
                </div>
                @error('destination')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </label>
        </div>
        <!-- Review Area -->
        <label class="flex flex-col w-full">
            <span class="text-xs font-bold uppercase tracking-widest text-dark dark:text-white mb-2">Your Review
                <span class="text-red-500">*</span></span>
            <textarea wire:model="review"
                class="form-textarea w-full rounded-lg bg-background-light dark:bg-zinc-800 border-dark/10 text-dark dark:text-white placeholder:text-gray-400 focus:border-dark dark:focus:border-primary focus:ring-0 focus:bg-white min-h-[180px] p-4 text-base font-medium resize-y transition-all duration-200 leading-relaxed"
                placeholder="What was the highlight of your trip? How was the accommodation? We'd love to hear the details."></textarea>
            @error('review')
                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
            @enderror
        </label>
        <!-- Photo Upload -->
        <div class="flex flex-col gap-2">
            <span class="text-xs font-bold uppercase tracking-widest text-dark dark:text-white">Travel Photo</span>

            @if ($photo)
                <div class="mb-4">
                    <img src="{{ $photo->temporaryUrl() }}" class="max-h-64 rounded-lg object-cover">
                </div>
            @endif

            <div
                class="border-2 border-dashed border-dark/10 rounded-xl bg-background-light dark:bg-zinc-800 hover:bg-white dark:hover:bg-zinc-700 hover:border-primary transition-all duration-300 p-8 flex flex-col items-center justify-center text-center cursor-pointer group relative">
                <input wire:model="photo" type="file" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                    accept="image/*">

                <div wire:loading wire:target="photo">
                    <span class="text-primary font-bold">Uploading...</span>
                </div>

                <div wire:loading.remove wire:target="photo">
                    <div
                        class="bg-white dark:bg-zinc-600 rounded-full p-4 mb-3 shadow-sm group-hover:scale-110 transition-transform duration-300 mx-auto w-max">
                        <span class="material-symbols-outlined text-3xl text-dark dark:text-white">add_a_photo</span>
                    </div>
                    <p class="text-dark dark:text-white font-bold text-sm">Click to upload or drag and drop</p>
                    <p class="text-gray-500 text-xs mt-1">SVG, PNG, JPG or GIF (max. 2MB)</p>
                </div>
            </div>
            @error('photo')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>
        <!-- Submit Action -->
        <div class="pt-4 flex items-center justify-between gap-6">
            <p class="text-xs text-gray-500 hidden sm:block">
                By submitting, you agree to our <a class="underline hover:text-dark dark:hover:text-white"
                    href="#">Terms of Service</a> and <a class="underline hover:text-dark dark:hover:text-white"
                    href="#">Privacy Policy</a>.
            </p>
            @auth
                <button wire:loading.attr="disabled"
                    class="flex-1 sm:flex-none min-w-[200px] flex items-center justify-center gap-2 rounded-lg h-14 px-8 bg-primary hover:bg-yellow-300 text-dark text-base font-black uppercase tracking-wider shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] dark:hover:shadow-[2px_2px_0px_0px_rgba(255,255,255,0.1)] hover:translate-x-[2px] hover:translate-y-[2px] transition-all active:shadow-none active:translate-x-[4px] active:translate-y-[4px] disabled:opacity-50 disabled:cursor-not-allowed"
                    type="submit">
                    <span wire:loading.remove>Submit Review</span>
                    <span wire:loading>Processing...</span>
                    <span wire:loading.remove class="material-symbols-outlined text-lg font-bold">arrow_forward</span>
                </button>
            @else
                <a href="{{ route('login') }}"
                    class="flex-1 sm:flex-none min-w-[200px] flex items-center justify-center gap-2 rounded-lg h-14 px-8 bg-gray-200 hover:bg-gray-300 text-gray-500 text-base font-black uppercase tracking-wider transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-lg font-bold">lock</span>
                    Login to Review
                </a>
            @endauth
        </div>
    </form>
</div>
