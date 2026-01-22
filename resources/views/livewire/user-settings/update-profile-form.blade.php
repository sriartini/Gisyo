<div class="max-w-4xl mx-auto pt-32 pb-12 px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-black text-gray-900 tracking-tight mb-2">My Profile</h1>
        <p class="text-gray-500">Manage your personal information and account settings.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Sidebar Navigation -->
        <div class="lg:col-span-1">
            <nav class="space-y-1">
                <a href="{{ route('user.profile.edit') }}" class="group flex items-center px-3 py-2 text-sm font-bold rounded-xl bg-black text-white">
                    <span class="material-symbols-outlined mr-3 text-[20px] text-white">person</span>
                    Profile
                </a>
                <a href="{{ route('user.password.edit') }}" class="group flex items-center px-3 py-2 text-sm font-bold rounded-xl text-gray-600 hover:bg-gray-50">
                    <span class="material-symbols-outlined mr-3 text-[20px] text-gray-400 group-hover:text-gray-500">lock</span>
                    Password
                </a>
            </nav>
        </div>

        <!-- Content -->
        <div class="lg:col-span-3">
             <!-- Success Message -->
            @if (session('status'))
                <div x-data="{ show: true }" 
                     x-show="show" 
                     x-init="setTimeout(() => show = false, 3000)"
                     class="mb-6 p-4 bg-green-50 text-green-700 rounded-xl border border-green-100 flex items-center gap-3 shadow-sm">
                    <span class="material-symbols-outlined text-green-500 text-[20px]">check_circle</span>
                    <span class="text-sm font-bold">{{ session('status') }}</span>
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <form wire:submit="updateProfileInformation" class="p-6 sm:p-8 space-y-6">
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <!-- Full Name -->
                        <div class="col-span-1 md:col-span-2">
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Full Name</label>
                            <input wire:model="name" type="text" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:ring-2 focus:ring-[--color-primary] focus:border-[--color-primary] outline-none transition-all font-medium" placeholder="Your full name">
                            @error('name') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Username -->
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Username</label>
                            <input wire:model="username" type="text" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:ring-2 focus:ring-[--color-primary] focus:border-[--color-primary] outline-none transition-all font-medium" placeholder="username">
                            @error('username') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Email Address</label>
                            <input wire:model="email" type="email" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:ring-2 focus:ring-[--color-primary] focus:border-[--color-primary] outline-none transition-all font-medium" placeholder="you@example.com">
                            @error('email') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Phone Number -->
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Phone Number</label>
                            <input wire:model="phone_number" type="tel" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:ring-2 focus:ring-[--color-primary] focus:border-[--color-primary] outline-none transition-all font-medium" placeholder="+1 234 567 890">
                             @error('phone_number') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Country -->
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Country</label>
                            <input wire:model="country" type="text" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:ring-2 focus:ring-[--color-primary] focus:border-[--color-primary] outline-none transition-all font-medium" placeholder="United States">
                             @error('country') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="pt-6 flex justify-end">
                        <button type="submit" class="bg-black text-white font-bold py-3.5 px-8 rounded-xl hover:bg-gray-800 transition-all flex items-center gap-2 shadow-lg shadow-black/10 active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed" wire:loading.attr="disabled">
                            <span wire:loading.remove>Save Changes</span>
                            <span wire:loading class="flex items-center gap-2">
                                <span class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
                                Saving...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
