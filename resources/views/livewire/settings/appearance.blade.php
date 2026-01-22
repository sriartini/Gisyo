<?php

use Livewire\Volt\Component;
use function Livewire\Volt\layout;

new class extends Component {
    //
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

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-8" x-data="{ mode: 'light' }">
        <div class="p-8 border-b border-gray-50 flex items-center justify-between bg-gray-50/30">
            <h3 class="text-lg font-bold text-gray-900 flex items-center gap-3">
                <div class="h-8 w-8 rounded-lg bg-primary/10 flex items-center justify-center">
                    <span class="material-symbols-outlined text-primary text-[20px]">palette</span>
                </div>
                Theme Preference
            </h3>
        </div>

        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Light Mode -->
                <button
                    @click="mode = 'light'; document.documentElement.className = 'light'; $flux.appearance = 'light'"
                    class="relative p-5 rounded-[24px] border-2 transition-all group flex flex-col gap-5 text-left active:scale-[0.98]"
                    :class="mode === 'light' ? 'border-primary bg-primary/5 shadow-lg shadow-primary/10' : 'border-gray-50 hover:border-gray-200 bg-white shadow-sm'">
                    <div
                        class="h-32 w-full bg-gray-100/50 rounded-2xl overflow-hidden border border-gray-100 p-3 flex flex-col gap-3 shadow-inner">
                        <div class="h-4 w-1/2 bg-gray-200 rounded-full"></div>
                        <div class="flex gap-3 h-full">
                            <div class="h-14 w-14 bg-white rounded-xl shadow-sm border border-gray-100"></div>
                            <div class="flex-1 space-y-3">
                                <div class="h-3 w-full bg-gray-200 rounded-full"></div>
                                <div class="h-3 w-3/4 bg-gray-200 rounded-full"></div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="material-symbols-outlined text-sm"
                                :class="mode === 'light' ? 'text-primary' : 'text-gray-400'">wb_sunny</span>
                            <p class="font-black text-gray-900 uppercase text-xs tracking-widest">Light Mode</p>
                        </div>
                        <p class="text-[11px] text-gray-400 font-medium">Clear and crisp interface</p>
                    </div>
                    <div x-show="mode === 'light'"
                        class="absolute top-4 right-4 h-6 w-6 bg-primary rounded-full flex items-center justify-center shadow-lg shadow-primary/20">
                        <span class="material-symbols-outlined text-white text-[16px] font-bold">check</span>
                    </div>
                </button>

                <!-- Dark Mode -->
                <button @click="mode = 'dark'; document.documentElement.className = 'dark'; $flux.appearance = 'dark'"
                    class="relative p-5 rounded-[24px] border-2 transition-all group flex flex-col gap-5 text-left active:scale-[0.98]"
                    :class="mode === 'dark' ? 'border-primary bg-primary/5 shadow-lg shadow-primary/10' : 'border-gray-50 hover:border-gray-200 bg-white shadow-sm'">
                    <div
                        class="h-32 w-full bg-gray-900 rounded-2xl overflow-hidden border border-gray-800 p-3 flex flex-col gap-3 shadow-inner">
                        <div class="h-4 w-1/2 bg-gray-700 rounded-full"></div>
                        <div class="flex gap-3 h-full">
                            <div class="h-14 w-14 bg-gray-800 rounded-xl shadow-sm border border-gray-700"></div>
                            <div class="flex-1 space-y-3">
                                <div class="h-3 w-full bg-gray-700 rounded-full"></div>
                                <div class="h-3 w-3/4 bg-gray-700 rounded-full"></div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="material-symbols-outlined text-sm"
                                :class="mode === 'dark' ? 'text-primary' : 'text-gray-400'">bedtime</span>
                            <p class="font-black text-gray-900 uppercase text-xs tracking-widest">Dark Mode</p>
                        </div>
                        <p class="text-[11px] text-gray-400 font-medium">Reduced eye strain at night</p>
                    </div>
                    <div x-show="mode === 'dark'"
                        class="absolute top-4 right-4 h-6 w-6 bg-primary rounded-full flex items-center justify-center shadow-lg shadow-primary/20">
                        <span class="material-symbols-outlined text-white text-[16px] font-bold">check</span>
                    </div>
                </button>

                <!-- Auto Mode -->
                <button @click="mode = 'system'; $flux.appearance = 'system'"
                    class="relative p-5 rounded-[24px] border-2 transition-all group flex flex-col gap-5 text-left active:scale-[0.98]"
                    :class="mode === 'system' ? 'border-primary bg-primary/5 shadow-lg shadow-primary/10' : 'border-gray-50 hover:border-gray-200 bg-white shadow-sm'">
                    <div
                        class="h-32 w-full bg-gray-100 rounded-2xl overflow-hidden border border-gray-100 flex p-0 shadow-inner">
                        <div class="w-1/2 h-full bg-white p-3 space-y-3 border-r border-gray-50">
                            <div class="h-3 w-full bg-gray-100 rounded-full"></div>
                            <div class="h-8 w-8 bg-gray-50 rounded-lg"></div>
                        </div>
                        <div class="w-1/2 h-full bg-gray-900 p-3 space-y-3">
                            <div class="h-3 w-full bg-gray-700 rounded-full"></div>
                            <div class="h-8 w-8 bg-gray-800 rounded-lg"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="material-symbols-outlined text-sm"
                                :class="mode === 'system' ? 'text-primary' : 'text-gray-400'">settings_brightness</span>
                            <p class="font-black text-gray-900 uppercase text-xs tracking-widest">System Sync</p>
                        </div>
                        <p class="text-[11px] text-gray-400 font-medium">Follows OS preferences</p>
                    </div>
                    <div x-show="mode === 'system'"
                        class="absolute top-4 right-4 h-6 w-6 bg-primary rounded-full flex items-center justify-center shadow-lg shadow-primary/20">
                        <span class="material-symbols-outlined text-white text-[16px] font-bold">check</span>
                    </div>
                </button>
            </div>
        </div>

        <div class="p-8 bg-gray-50/50 border-t border-gray-100">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-gray-400 text-[20px]">info</span>
                <p class="text-xs text-gray-500 font-medium italic">Changes are applied immediately to your local
                    browser session.</p>
            </div>
        </div>
    </div>
</div>