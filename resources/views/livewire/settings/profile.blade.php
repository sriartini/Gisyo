<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;
use function Livewire\Volt\layout;

new class extends Component {
    public string $name = '';
    public string $email = '';

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($user->id)
            ],
        ]);

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $this->dispatch('profile-updated', name: $user->name);
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function resendVerificationNotification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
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
    <div x-data="{ show: false }" x-on:profile-updated.window="show = true; setTimeout(() => show = false, 3000)"
        x-show="show" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 transform -translate-y-2"
        x-transition:enter-end="opacity-100 transform translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 transform translate-y-0"
        x-transition:leave-end="opacity-0 transform -translate-y-2"
        class="mb-6 p-4 bg-green-50 text-green-700 rounded-xl border border-green-100 flex items-center gap-3 shadow-sm"
        style="display: none;">
        <span class="material-symbols-outlined text-green-500 text-[20px]">check_circle</span>
        <span class="text-sm font-bold">{{ __('Your profile has been updated successfully.') }}</span>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-8">
        <div class="p-8 border-b border-gray-50 flex items-center justify-between bg-gray-50/30">
            <h3 class="text-lg font-bold text-gray-900 flex items-center gap-3">
                <div class="h-8 w-8 rounded-lg bg-primary/10 flex items-center justify-center">
                    <span class="material-symbols-outlined text-primary text-[20px]">person_outline</span>
                </div>
                Personal Information
            </h3>
            <span
                class="text-[10px] font-black uppercase tracking-widest text-gray-400 bg-gray-100 px-2 py-1 rounded">Module
                v1.0</span>
        </div>

        <form wire:submit="updateProfileInformation" class="p-8 space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Name Field -->
                <div class="flex flex-col gap-2">
                    <label class="text-xs font-bold text-gray-400 uppercase tracking-widest pl-1">Full Name</label>
                    <div class="relative group">
                        <input wire:model="name"
                            class="w-full bg-gray-50/50 text-gray-900 border border-gray-200 rounded-xl h-14 px-4 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all font-medium pl-12"
                            placeholder="John Doe" required autofocus autocomplete="name" type="text" />
                        <span
                            class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-primary transition-colors">person</span>
                    </div>
                    @error('name') <p class="text-xs text-red-500 mt-1 font-medium pl-1">{{ $message }}</p> @enderror
                </div>

                <!-- Email Field -->
                <div class="flex flex-col gap-2">
                    <label class="text-xs font-bold text-gray-400 uppercase tracking-widest pl-1">Email Address</label>
                    <div class="relative group">
                        <input wire:model="email"
                            class="w-full bg-gray-50/50 text-gray-900 border border-gray-200 rounded-xl h-14 px-4 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all font-medium pl-12"
                            placeholder="admin@gisyotravel.com" required autocomplete="email" type="email" />
                        <span
                            class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-primary transition-colors">mail</span>
                    </div>
                    @error('email') <p class="text-xs text-red-500 mt-1 font-medium pl-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Verification Status -->
            @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !auth()->user()->hasVerifiedEmail())
            <div class="p-5 bg-yellow-50 rounded-2xl border border-yellow-100 flex flex-col gap-3">
                <div class="flex items-start gap-3 text-yellow-800">
                    <span class="material-symbols-outlined text-yellow-600">warning</span>
                    <div class="flex flex-col gap-1">
                        <p class="text-sm font-bold">{{ __('Your email address is unverified.') }}</p>
                        <button wire:click.prevent="resendVerificationNotification"
                            class="text-xs text-yellow-600 font-bold hover:text-yellow-700 underline text-left transition-colors">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </div>
                </div>

                @if (session('status') === 'verification-link-sent')
                <div class="flex items-center gap-2 px-3 py-2 bg-green-100/50 rounded-lg w-fit">
                    <span class="material-symbols-outlined text-green-600 text-[16px]">send</span>
                    <p class="text-[11px] font-bold text-green-700 uppercase tracking-wider">
                        {{ __('Link Sent to Email') }}
                    </p>
                </div>
                @endif
            </div>
            @endif

            <!-- Submit Button Section -->
            <div class="pt-6 border-t border-gray-50 flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-3 text-gray-400">
                    <div wire:loading wire:target="updateProfileInformation" class="flex items-center gap-2">
                        <div class="h-4 w-4 border-2 border-primary border-t-transparent rounded-full animate-spin">
                        </div>
                        <span class="text-xs font-bold uppercase tracking-widest italic">Syncing...</span>
                    </div>
                </div>

                <div class="flex items-center gap-4 w-full md:w-auto">
                    <button type="submit"
                        class="w-full md:w-auto bg-black hover:bg-gray-800 text-white font-bold h-14 px-10 rounded-xl transition-all flex items-center justify-center gap-3 group shadow-lg shadow-black/10 active:scale-95">
                        <span>Save Changes</span>
                        <span
                            class="material-symbols-outlined text-[20px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Danger Zone -->
    <div class="bg-white rounded-2xl border border-red-100 overflow-hidden shadow-sm">
        <div class="p-8 border-b border-red-50 bg-red-50/30">
            <h3 class="text-lg font-bold text-red-900 flex items-center gap-3">
                <div class="h-8 w-8 rounded-lg bg-red-100 flex items-center justify-center">
                    <span class="material-symbols-outlined text-red-600 text-[20px]">heart_broken</span>
                </div>
                Danger Zone
            </h3>
        </div>
        <div class="p-8 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex flex-col">
                <p class="text-gray-900 font-bold">Delete This Account</p>
                <p class="text-sm text-gray-500 mt-1">Once you delete your account, there is no going back. Please be
                    certain.</p>
            </div>

            <button
                class="bg-red-50 hover:bg-red-100 text-red-600 font-bold px-6 py-3 rounded-xl border border-red-100 transition-colors flex items-center gap-2"
                onclick="confirm('Are you absolutely sure you want to delete your account?') || event.stopImmediatePropagation()"
                wire:click="$dispatch('open-modal', 'confirm-user-deletion')">
                <span class="material-symbols-outlined text-[20px]">delete</span>
                {{ __('Terminate Account') }}
            </button>
        </div>
    </div>
</div>