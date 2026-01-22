<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;

new class extends Component {
    public string $password = '';

    /**
     * Delete the currently authenticated user.
     */
    public function deleteUser(Logout $logout): void
    {
        $this->validate([
            'password' => ['required', 'string', 'current_password'],
        ]);

        tap(Auth::user(), $logout(...))->delete();

        $this->redirect('/', navigate: true);
    }
}; ?>

<div x-data="{ open: false }" x-on:open-deletion-modal.window="open = true"
    x-on:close-deletion-modal.window="open = false" class="inline-block">

    <!-- Modal Backdrop -->
    <div x-show="open"
        class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[100] flex items-center justify-center p-4 transition-all"
        x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" style="display: none;">

        <!-- Modal Content -->
        <div class="bg-white rounded-[32px] w-full max-w-lg overflow-hidden shadow-2xl transform transition-all border border-gray-100"
            @click.away="open = false" x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100">

            <div class="p-10">
                <div class="flex items-center gap-5 mb-8">
                    <div
                        class="h-14 w-14 rounded-2xl bg-red-100 flex items-center justify-center shrink-0 shadow-sm shadow-red-100">
                        <span class="material-symbols-outlined text-red-600 text-3xl font-bold">warning</span>
                    </div>
                    <div>
                        <h4 class="text-2xl font-black text-gray-900 leading-tight">Confirm Deletion</h4>
                        <p class="text-xs font-bold text-red-600 uppercase tracking-widest mt-1">Irreversible Action</p>
                    </div>
                </div>

                <p class="text-sm font-medium text-gray-500 mb-8 leading-relaxed">
                    Once your account is deleted, all of its resources and data will be permanently wiped. Please enter
                    your password to confirm identity.
                </p>

                <form wire:submit="deleteUser" class="space-y-8">
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] pl-1">Security
                            Verification</label>
                        <div class="relative group">
                            <input wire:model="password"
                                class="w-full bg-gray-50 text-gray-900 border border-gray-100 rounded-2xl h-16 px-4 focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition-all font-medium pl-14"
                                placeholder="Enter Password" required type="password" />
                            <span
                                class="material-symbols-outlined absolute left-5 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-red-500 transition-colors">lock_person</span>
                        </div>
                        @error('password') <p class="text-xs text-red-500 mt-1 font-bold pl-1 italic">! {{ $message }}
                        </p> @enderror
                    </div>

                    <div class="flex gap-4 pt-2">
                        <button type="button" @click="open = false"
                            class="flex-1 bg-gray-50 hover:bg-gray-100 text-gray-500 font-black h-16 rounded-2xl transition-all uppercase text-xs tracking-widest border border-gray-100">
                            Cancel
                        </button>
                        <button type="submit"
                            class="flex-1 bg-red-600 hover:bg-red-700 text-white font-black h-16 rounded-2xl transition-all shadow-xl shadow-red-600/30 uppercase text-xs tracking-widest active:scale-95">
                            Terminate
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-gray-50 p-6 flex flex-col items-center justify-center">
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">GISYO TRAVEL Security Protocol</p>
            </div>
        </div>
    </div>
</div>