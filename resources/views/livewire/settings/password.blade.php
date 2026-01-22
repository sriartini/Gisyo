<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Volt\Component;
use function Livewire\Volt\layout;

new class extends Component {
    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Update the password for the currently authenticated user.
     */
    public function updatePassword(): void
    {
        \Log::info('=== PASSWORD UPDATE STARTED ===');

        try {
            $validated = $this->validate([
                'current_password' => ['required', 'string', 'current_password'],
                'password' => ['required', 'string', Password::defaults(), 'confirmed'],
            ]);
            \Log::info('Validation passed');
        } catch (ValidationException $e) {
            \Log::error('Validation failed: ' . $e->getMessage());
            // Don't reset fields on validation error so user can correct their input
            throw $e;
        }

        // Get the authenticated user
        $user = Auth::user();
        \Log::info('User retrieved: ' . $user->email);
        \Log::info('Old password hash: ' . substr($user->password, 0, 20) . '...');

        // Explicitly hash the new password
        $newPasswordHash = Hash::make($validated['password']);
        \Log::info('New password hash generated: ' . substr($newPasswordHash, 0, 20) . '...');

        $user->update([
            'password' => $newPasswordHash,
        ]);
        \Log::info('Update called');

        // Force reload from database to verify
        $user->refresh();
        \Log::info('After refresh, password hash: ' . substr($user->password, 0, 20) . '...');

        // Refresh the authentication session to prevent logout
        Auth::login($user);
        \Log::info('Auth session refreshed');

        $this->reset('current_password', 'password', 'password_confirmation');

        $this->dispatch('password-updated');
        \Log::info('=== PASSWORD UPDATE COMPLETED ===');
    }

    public function rendering($view, $data)
    {
        return $view->layout('layout-admins.layout');
    }
}; ?>

<div class="max-w-4xl mx-auto py-4">
    <!-- Page Header -->
    <div class="mb-8">
        <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Account Settings</h2>
        <p class="text-gray-500 mt-1">Manage your administrator profile and security preferences.</p>
    </div>

    <!-- Navigation Tabs -->
    <div class="flex items-center gap-1 mb-8 p-1 bg-gray-100/50 rounded-2xl w-fit border border-gray-100">
        <a href="{{ route('profile.edit') }}" wire:navigate
            class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all flex items-center gap-2 {{ request()->routeIs('profile.edit') ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-400 hover:text-gray-600' }}">
            <span class="material-symbols-outlined text-[20px]">person</span>
            Profile
        </a>
        <a href="{{ route('user-password.edit') }}" wire:navigate
            class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all flex items-center gap-2 {{ request()->routeIs('user-password.edit') ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-400 hover:text-gray-600' }}">
            <span class="material-symbols-outlined text-[20px]">lock</span>
            Password
        </a>
        @if (Laravel\Fortify\Features::canManageTwoFactorAuthentication())
        <a href="{{ route('two-factor.show') }}" wire:navigate
            class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all flex items-center gap-2 {{ request()->routeIs('two-factor.show') ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-400 hover:text-gray-600' }}">
            <span class="material-symbols-outlined text-[20px]">security</span>
            2FA
        </a>
        @endif
        <a href="{{ route('appearance.edit') }}" wire:navigate
            class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all flex items-center gap-2 {{ request()->routeIs('appearance.edit') ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-400 hover:text-gray-600' }}">
            <span class="material-symbols-outlined text-[20px]">palette</span>
            Appearance
        </a>
    </div>

    <!-- Status Messages -->
    <div x-data="{ show: false }" x-on:password-updated.window="show = true; setTimeout(() => show = false, 3000)"
        x-show="show" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 transform -translate-y-2"
        x-transition:enter-end="opacity-100 transform translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 transform translate-y-0"
        x-transition:leave-end="opacity-0 transform -translate-y-2"
        class="mb-6 p-4 bg-primary/10 text-gray-900 rounded-xl border border-primary/20 flex items-center gap-3 shadow-sm"
        style="display: none;">
        <span class="material-symbols-outlined text-primary text-[20px] font-bold">verified</span>
        <span class="text-sm font-bold">{{ __('Password updated successfully.') }}</span>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-8">
        <div class="p-8 border-b border-gray-50 flex items-center justify-between bg-gray-50/30">
            <h3 class="text-lg font-bold text-gray-900 flex items-center gap-3">
                <div class="h-8 w-8 rounded-lg bg-primary/10 flex items-center justify-center">
                    <span class="material-symbols-outlined text-primary text-[20px]">lock_reset</span>
                </div>
                Change Password
            </h3>
        </div>

        <form wire:submit="updatePassword" class="p-8 space-y-8">
            <div class="grid grid-cols-1 gap-8">
                <!-- Current Password -->
                <div class="flex flex-col gap-2">
                    <label class="text-xs font-bold text-gray-400 uppercase tracking-widest pl-1">Current
                        Password</label>
                    <div class="relative group" x-data="{ show: false }">
                        <input wire:model="current_password"
                            :type="show ? 'text' : 'password'"
                            class="w-full bg-gray-50/50 text-gray-900 border border-gray-200 rounded-xl h-14 px-4 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all font-medium pl-12 pr-12"
                            placeholder="••••••••" required autocomplete="current-password" />
                        <span
                            class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-primary transition-colors">key</span>
                        <button type="button" @click="show = !show"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-primary transition-colors focus:outline-none">
                            <span class="material-symbols-outlined text-[20px]"
                                x-text="show ? 'visibility' : 'visibility_off'">visibility_off</span>
                        </button>
                    </div>
                    @error('current_password') <p class="text-xs text-red-500 mt-1 font-medium pl-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- New Password -->
                    <div class="flex flex-col gap-2">
                        <label class="text-xs font-bold text-gray-400 uppercase tracking-widest pl-1">New
                            Password</label>
                        <div class="relative group" x-data="{ show: false }">
                            <input wire:model="password"
                                :type="show ? 'text' : 'password'"
                                class="w-full bg-gray-50/50 text-gray-900 border border-gray-200 rounded-xl h-14 px-4 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all font-medium pl-12 pr-12"
                                placeholder="••••••••" required autocomplete="new-password" />
                            <span
                                class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-primary transition-colors">lock</span>
                            <button type="button" @click="show = !show"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-primary transition-colors focus:outline-none">
                                <span class="material-symbols-outlined text-[20px]"
                                    x-text="show ? 'visibility' : 'visibility_off'">visibility_off</span>
                            </button>
                        </div>
                        @error('password') <p class="text-xs text-red-500 mt-1 font-medium pl-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div class="flex flex-col gap-2">
                        <label class="text-xs font-bold text-gray-400 uppercase tracking-widest pl-1">Confirm New
                            Password</label>
                        <div class="relative group" x-data="{ show: false }">
                            <input wire:model="password_confirmation"
                                :type="show ? 'text' : 'password'"
                                class="w-full bg-gray-50/50 text-gray-900 border border-gray-200 rounded-xl h-14 px-4 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all font-medium pl-12 pr-12"
                                placeholder="••••••••" required autocomplete="new-password" />
                            <span
                                class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-primary transition-colors">lock_clock</span>
                            <button type="button" @click="show = !show"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-primary transition-colors focus:outline-none">
                                <span class="material-symbols-outlined text-[20px]"
                                    x-text="show ? 'visibility' : 'visibility_off'">visibility_off</span>
                            </button>
                        </div>
                        @error('password_confirmation') <p class="text-xs text-red-500 mt-1 font-medium pl-1">
                            {{ $message }}
                        </p> @enderror
                    </div>
                </div>
            </div>

            <!-- Submit Button Section -->
            <div class="pt-6 border-t border-gray-50 flex flex-col md:flex-row items-center justify-between gap-4">
                <p class="text-xs text-gray-400 font-medium italic">Make sure your new password is at least 8 characters
                    long.</p>

                <div class="flex items-center gap-4 w-full md:w-auto">
                    <button type="submit"
                        class="w-full md:w-auto bg-black hover:bg-gray-800 text-white font-bold h-14 px-10 rounded-xl transition-all flex items-center justify-center gap-3 group shadow-lg shadow-black/10 active:scale-95">
                        <span>Update Password</span>
                        <span
                            class="material-symbols-outlined text-[20px] group-hover:rotate-12 transition-transform">security</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>