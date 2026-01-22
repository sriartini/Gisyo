<div class="max-w-4xl mx-auto pt-32 pb-12 px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-black text-gray-900 tracking-tight mb-2">Security Settings</h1>
        <p class="text-gray-500">Update your password to keep your account secure.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Sidebar Navigation -->
        <div class="lg:col-span-1">
            <nav class="space-y-1">
                <a href="{{ route('user.profile.edit') }}" class="group flex items-center px-3 py-2 text-sm font-bold rounded-xl text-gray-600 hover:bg-gray-50">
                    <span class="material-symbols-outlined mr-3 text-[20px] text-gray-400 group-hover:text-gray-500">person</span>
                    Profile
                </a>
                <a href="{{ route('user.password.edit') }}" class="group flex items-center px-3 py-2 text-sm font-bold rounded-xl bg-black text-white">
                    <span class="material-symbols-outlined mr-3 text-[20px] text-white">lock</span>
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
                <form wire:submit="updatePassword" class="p-6 sm:p-8 space-y-6">
                    <!-- Current Password -->
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Current Password</label>
                        <input wire:model="current_password" type="password" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:ring-2 focus:ring-[--color-primary] focus:border-[--color-primary] outline-none transition-all font-medium">
                        @error('current_password') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <!-- New Password -->
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">New Password</label>
                            <input wire:model="password" type="password" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:ring-2 focus:ring-[--color-primary] focus:border-[--color-primary] outline-none transition-all font-medium">
                            @error('password') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Confirm New Password</label>
                            <input wire:model="password_confirmation" type="password" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:ring-2 focus:ring-[--color-primary] focus:border-[--color-primary] outline-none transition-all font-medium">
                            @error('password_confirmation') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="pt-6 flex justify-end">
                        <button type="submit" class="bg-black text-white font-bold py-3.5 px-8 rounded-xl hover:bg-gray-800 transition-all flex items-center gap-2 shadow-lg shadow-black/10 active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed" wire:loading.attr="disabled">
                            <span wire:loading.remove>Update Password</span>
                            <span wire:loading class="flex items-center gap-2">
                                <span class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
                                Updating...
                            </span>
                        </button>
                    </div>
                    
                    <div class="pt-4 border-t border-gray-100 flex justify-center">
                         <a href="{{ route('password.request') }}" class="text-sm font-bold text-gray-500 hover:text-black transition-colors">
                            Forgot your password?
                         </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
