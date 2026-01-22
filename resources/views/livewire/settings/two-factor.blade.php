<?php

use Laravel\Fortify\Actions\ConfirmTwoFactorAuthentication;
use Laravel\Fortify\Actions\DisableTwoFactorAuthentication;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Features;
use Laravel\Fortify\Fortify;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;
use function Livewire\Volt\layout;
use Symfony\Component\HttpFoundation\Response;

new class extends Component {
    #[Locked]
    public bool $twoFactorEnabled;

    #[Locked]
    public bool $requiresConfirmation;

    #[Locked]
    public string $qrCodeSvg = '';

    #[Locked]
    public string $manualSetupKey = '';

    public bool $showModal = false;

    public bool $showVerificationStep = false;

    #[Validate('required|string|size:6', onUpdate: false)]
    public string $code = '';

    /**
     * Mount the component.
     */
    public function mount(DisableTwoFactorAuthentication $disableTwoFactorAuthentication): void
    {
        abort_unless(Features::enabled(Features::twoFactorAuthentication()), Response::HTTP_FORBIDDEN);

        /** @var \App\Models\User $user */
        $user = auth()->user();

        if (Fortify::confirmsTwoFactorAuthentication() && is_null($user->two_factor_confirmed_at)) {
            $disableTwoFactorAuthentication($user);
        }

        $this->twoFactorEnabled = $user->hasEnabledTwoFactorAuthentication();
        $this->requiresConfirmation = Features::optionEnabled(Features::twoFactorAuthentication(), 'confirm');
    }

    /**
     * Enable two-factor authentication for the user.
     */
    public function enable(EnableTwoFactorAuthentication $enableTwoFactorAuthentication): void
    {
        $enableTwoFactorAuthentication(auth()->user());

        if (!$this->requiresConfirmation) {
            $this->twoFactorEnabled = auth()->user()->hasEnabledTwoFactorAuthentication();
        }

        $this->loadSetupData();

        $this->showModal = true;
    }

    /**
     * Load the two-factor authentication setup data for the user.
     */
    private function loadSetupData(): void
    {
        $user = auth()->user();

        try {
            $this->qrCodeSvg = $user?->twoFactorQrCodeSvg();
            $this->manualSetupKey = decrypt($user->two_factor_secret);
        } catch (Exception) {
            $this->addError('setupData', 'Failed to fetch setup data.');

            $this->reset('qrCodeSvg', 'manualSetupKey');
        }
    }

    /**
     * Show the two-factor verification step if necessary.
     */
    public function showVerificationIfNecessary(): void
    {
        if ($this->requiresConfirmation) {
            $this->showVerificationStep = true;

            $this->resetErrorBag();

            return;
        }

        $this->closeModal();
    }

    /**
     * Confirm two-factor authentication for the user.
     */
    public function confirmTwoFactor(ConfirmTwoFactorAuthentication $confirmTwoFactorAuthentication): void
    {
        $this->validate();

        $confirmTwoFactorAuthentication(auth()->user(), $this->code);

        $this->closeModal();

        $this->twoFactorEnabled = true;
    }

    /**
     * Reset two-factor verification state.
     */
    public function resetVerification(): void
    {
        $this->reset('code', 'showVerificationStep');

        $this->resetErrorBag();
    }

    /**
     * Disable two-factor authentication for the user.
     */
    public function disable(DisableTwoFactorAuthentication $disableTwoFactorAuthentication): void
    {
        $disableTwoFactorAuthentication(auth()->user());

        $this->twoFactorEnabled = false;
    }

    /**
     * Close the two-factor authentication modal.
     */
    public function closeModal(): void
    {
        $this->reset(
            'code',
            'manualSetupKey',
            'qrCodeSvg',
            'showModal',
            'showVerificationStep',
        );

        $this->resetErrorBag();

        if (!$this->requiresConfirmation) {
            $this->twoFactorEnabled = auth()->user()->hasEnabledTwoFactorAuthentication();
        }
    }

    /**
     * Get the current modal configuration state.
     */
    public function getModalConfigProperty(): array
    {
        if ($this->twoFactorEnabled) {
            return [
                'title' => __('Two-Factor Authentication Enabled'),
                'description' => __('Two-factor authentication is now enabled. Scan the QR code or enter the setup key in your authenticator app.'),
                'buttonText' => __('Close'),
            ];
        }

        if ($this->showVerificationStep) {
            return [
                'title' => __('Verify Authentication Code'),
                'description' => __('Enter the 6-digit code from your authenticator app.'),
                'buttonText' => __('Continue'),
            ];
        }

        return [
            'title' => __('Enable Two-Factor Authentication'),
            'description' => __('To finish enabling two-factor authentication, scan the QR code or enter the setup key in your authenticator app.'),
            'buttonText' => __('Continue'),
        ];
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

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-8" wire:cloak>
        <div class="p-8 border-b border-gray-50 flex items-center justify-between bg-gray-50/30">
            <h3 class="text-lg font-bold text-gray-900 flex items-center gap-3">
                <div class="h-8 w-8 rounded-lg bg-primary/10 flex items-center justify-center">
                    <span class="material-symbols-outlined text-primary text-[20px]">verified_user</span>
                </div>
                Two-Factor Authentication
            </h3>
            @if ($twoFactorEnabled)
            <span
                class="text-[10px] font-black uppercase tracking-widest text-green-600 bg-green-50 px-3 py-1.5 rounded-full border border-green-100 flex items-center gap-1.5">
                <span class="h-1.5 w-1.5 rounded-full bg-green-500 animate-pulse"></span>
                Active
            </span>
            @else
            <span
                class="text-[10px] font-black uppercase tracking-widest text-red-500 bg-red-50 px-3 py-1.5 rounded-full border border-red-100 flex items-center gap-1.5">
                <span class="h-1.5 w-1.5 rounded-full bg-red-400"></span>
                Inactive
            </span>
            @endif
        </div>

        <div class="p-8 space-y-8">
            <p class="text-sm font-medium text-gray-500 leading-relaxed max-w-2xl">
                Add an extra layer of security to your account by enabling two-factor authentication.
                When enabled, you'll need to provide a secure pin from your authenticator app (like Google Authenticator
                or Authy) to access your account.
            </p>

            @if ($twoFactorEnabled)
            <div class="space-y-8">
                <livewire:settings.two-factor.recovery-codes :$requiresConfirmation />

                <div class="pt-6 border-t border-gray-50 flex justify-end">
                    <button wire:click="disable"
                        class="bg-red-50 hover:bg-red-100 text-red-600 font-bold px-8 py-3.5 rounded-xl border border-red-100 transition-all flex items-center gap-2 active:scale-95 group">
                        <span
                            class="material-symbols-outlined text-[20px] group-hover:rotate-12 transition-transform">shield_moon</span>
                        Disable Authentication
                    </button>
                </div>
            </div>
            @else
            <div class="flex items-center gap-4">
                <button wire:click="enable"
                    class="bg-black hover:bg-gray-800 text-white font-bold h-14 px-10 rounded-xl transition-all flex items-center justify-center gap-3 group shadow-lg shadow-black/10 active:scale-95">
                    <span>Enable Secure 2FA</span>
                    <span
                        class="material-symbols-outlined text-[20px] group-hover:translate-x-1 transition-transform">verified_user</span>
                </button>
            </div>
            @endif
        </div>
    </div>

    <!-- Activation Modal (Alpine.js) -->
    <div x-data="{ open: @entangle('showModal') }" x-show="open"
        class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[100] flex items-center justify-center p-4 transition-all"
        style="display: none;">

        <div class="bg-white rounded-[32px] w-full max-w-lg overflow-hidden shadow-2xl transform transition-all border border-gray-100"
            @click.away="open = false; $wire.closeModal()">

            <div class="p-10">
                <div class="flex flex-col items-center text-center mb-10">
                    <div
                        class="h-20 w-20 rounded-[28px] bg-primary/10 flex items-center justify-center mb-6 shadow-sm shadow-primary/10">
                        <span class="material-symbols-outlined text-primary text-4xl font-bold">qr_code_2</span>
                    </div>
                    <h4 class="text-2xl font-black text-gray-900 leading-tight">{{ $this->modalConfig['title'] }}</h4>
                    <p class="text-sm font-medium text-gray-500 mt-3 leading-relaxed">
                        {{ $this->modalConfig['description'] }}
                    </p>
                </div>

                @if ($showVerificationStep)
                <div class="space-y-8">
                    <div class="flex flex-col gap-2">
                        <label
                            class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] pl-1">Authentication
                            Code</label>
                        <div class="relative group">
                            <input wire:model="code" maxlength="6"
                                class="w-full bg-gray-50 text-gray-900 border border-gray-100 rounded-2xl h-16 px-4 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all font-black text-center text-2xl tracking-[0.5em] pl-6"
                                placeholder="000000" required type="text" />
                        </div>
                        @error('code') <p class="text-xs text-red-500 mt-1 font-bold pl-1 italic">! {{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-4">
                        <button @click="$wire.resetVerification()"
                            class="flex-1 bg-gray-50 hover:bg-gray-100 text-gray-500 font-black h-16 rounded-2xl transition-all uppercase text-xs tracking-widest border border-gray-100">
                            Back
                        </button>
                        <button wire:click="confirmTwoFactor" :disabled="$wire.code.length < 6"
                            class="flex-1 bg-black hover:bg-gray-800 text-white font-black h-16 rounded-2xl transition-all shadow-xl shadow-black/20 uppercase text-xs tracking-widest disabled:opacity-50 active:scale-95">
                            Confirm & Activate
                        </button>
                    </div>
                </div>
                @else
                @error('setupData')
                <div
                    class="mb-6 p-4 bg-red-50 text-red-700 rounded-xl border border-red-100 flex items-center gap-3 text-sm font-bold">
                    <span class="material-symbols-outlined text-red-500">error</span>
                    {{ $message }}
                </div>
                @enderror

                <div class="flex justify-center mb-10">
                    <div class="relative p-6 bg-white border-4 border-gray-50 rounded-[40px] shadow-xl">
                        @empty($qrCodeSvg)
                        <div class="w-48 h-48 flex items-center justify-center animate-spin">
                            <span class="material-symbols-outlined text-primary text-4xl">refresh</span>
                        </div>
                        @else
                        <div class="w-48 h-48">
                            {!! $qrCodeSvg !!}
                        </div>
                        @endempty
                    </div>
                </div>

                <div class="space-y-8">
                    <button wire:click="showVerificationIfNecessary" :disabled="$errors->has('setupData')"
                        class="w-full bg-black hover:bg-gray-800 text-white font-black h-16 rounded-2xl transition-all shadow-xl shadow-black/20 uppercase text-xs tracking-widest active:scale-95">
                        {{ $this->modalConfig['buttonText'] }}
                    </button>

                    <div class="relative py-2">
                        <div class="absolute inset-x-0 top-1/2 -translate-y-1/2 h-px bg-gray-100"></div>
                        <span
                            class="relative bg-white px-4 mx-auto block w-fit text-[10px] font-black text-gray-400 uppercase tracking-widest">Manual
                            Setup</span>
                    </div>

                    <div x-data="{ copied: false }" class="relative group">
                        <input readonly value="{{ $manualSetupKey }}"
                            class="w-full bg-gray-50 text-gray-900 border border-gray-100 rounded-2xl h-16 px-4 pr-16 focus:outline-none transition-all font-mono text-sm text-center"
                            type="text" />
                        <button
                            @click="navigator.clipboard.writeText('{{ $manualSetupKey }}'); copied = true; setTimeout(() => copied = false, 2000)"
                            class="absolute right-3 top-1/2 -translate-y-1/2 h-10 w-10 flex items-center justify-center rounded-xl bg-white border border-gray-100 text-gray-400 hover:text-primary transition-all">
                            <span class="material-symbols-outlined text-[20px]"
                                x-text="copied ? 'check_circle' : 'content_copy'"></span>
                        </button>
                    </div>
                </div>
                @endif
            </div>

            <div class="bg-gray-50 p-6 flex flex-col items-center justify-center">
                <p
                    class="text-[10px] text-gray-400 font-bold uppercase tracking-widest tracking-widest flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">lock</span>
                    GISYO TRAVEL End-to-End Security
                </p>
            </div>
        </div>
    </div>
</div>