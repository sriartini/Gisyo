<?php

use Laravel\Fortify\Actions\GenerateNewRecoveryCodes;
use Livewire\Attributes\Locked;
use Livewire\Volt\Component;

new class extends Component {
    #[Locked]
    public array $recoveryCodes = [];

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->loadRecoveryCodes();
    }

    /**
     * Generate new recovery codes for the user.
     */
    public function regenerateRecoveryCodes(GenerateNewRecoveryCodes $generateNewRecoveryCodes): void
    {
        $generateNewRecoveryCodes(auth()->user());

        $this->loadRecoveryCodes();
    }

    /**
     * Load the recovery codes for the user.
     */
    private function loadRecoveryCodes(): void
    {
        $user = auth()->user();

        if ($user->hasEnabledTwoFactorAuthentication() && $user->two_factor_recovery_codes) {
            try {
                $this->recoveryCodes = json_decode(decrypt($user->two_factor_recovery_codes), true);
            } catch (Exception) {
                $this->addError('recoveryCodes', 'Failed to load recovery codes');

                $this->recoveryCodes = [];
            }
        }
    }
}; ?>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden" x-data="{ showRecoveryCodes: false }"
    wire:cloak>

    <div class="p-8 border-b border-gray-50 bg-gray-50/30 flex items-center justify-between">
        <h3 class="text-lg font-bold text-gray-900 flex items-center gap-3">
            <div class="h-8 w-8 rounded-lg bg-primary/10 flex items-center justify-center">
                <span class="material-symbols-outlined text-primary text-[20px]">key_visualizer</span>
            </div>
            Recovery Codes
        </h3>
        <span
            class="text-[10px] font-black uppercase tracking-widest text-gray-400 bg-gray-100 px-2 py-1 rounded">Backup
            Access</span>
    </div>

    <div class="p-8 space-y-6">
        <p class="text-sm font-medium text-gray-500 leading-relaxed">
            Recovery codes let you regain access if you lose your 2FA device. Store them in a secure password manager.
        </p>

        <div class="flex flex-col md:flex-row items-center gap-4">
            <button @click="showRecoveryCodes = !showRecoveryCodes"
                class="w-full md:w-auto bg-black hover:bg-gray-800 text-white font-bold h-12 px-6 rounded-xl transition-all flex items-center justify-center gap-3 group active:scale-95">
                <span x-text="showRecoveryCodes ? 'Hide Backup Codes' : 'Show Backup Codes'"></span>
                <span class="material-symbols-outlined text-[20px]"
                    x-text="showRecoveryCodes ? 'visibility_off' : 'visibility'"></span>
            </button>

            @if (filled($recoveryCodes))
                <button wire:click="regenerateRecoveryCodes"
                    class="w-full md:w-auto bg-gray-50 hover:bg-gray-100 text-gray-900 font-bold h-12 px-6 rounded-xl transition-all flex items-center justify-center gap-3 border border-gray-100 active:scale-95">
                    <span>Regenerate Codes</span>
                    <span
                        class="material-symbols-outlined text-[20px] group-hover:rotate-180 transition-transform">autorenew</span>
                </button>
            @endif
        </div>

        <div x-show="showRecoveryCodes" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            style="display: none;">

            @error('recoveryCodes')
                <div
                    class="p-4 bg-red-50 text-red-700 rounded-xl border border-red-100 flex items-center gap-3 text-sm font-bold mb-4">
                    <span class="material-symbols-outlined text-red-500 text-[20px]">error</span>
                    {{ $message }}
                </div>
            @enderror

            @if (filled($recoveryCodes))
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-6 bg-gray-900 rounded-2xl shadow-inner mb-4">
                    @foreach($recoveryCodes as $code)
                        <div class="bg-white/5 border border-white/10 rounded-xl p-3 text-center">
                            <code class="text-primary font-mono text-sm tracking-wider select-all"
                                wire:loading.class="opacity-50 animate-pulse">
                                        {{ $code }}
                                    </code>
                        </div>
                    @endforeach
                </div>

                <div class="p-4 bg-yellow-50 text-yellow-800 rounded-xl border border-yellow-100 flex items-start gap-3">
                    <span class="material-symbols-outlined text-yellow-600 text-[20px] shrink-0">info</span>
                    <p class="text-[11px] font-bold leading-relaxed">
                        Each recovery code can be used once to access your account and will be removed after use. If you
                        need more, click Regenerate Codes above.
                    </p>
                </div>
            @endif
        </div>
    </div>
</div>