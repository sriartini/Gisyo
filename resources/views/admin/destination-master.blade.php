@extends('layout-admins.layout')

@section('title', 'Destination Master')

@section('content')
    <div class="flex flex-col -m-8"> {{-- Removed h-full to allow natural height --}}
        <!-- Page Header (Internal) -->
        <header class="flex-none px-8 py-6 flex flex-col gap-6 border-b border-gray-200 bg-white/95 backdrop-blur-sm z-10">
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <a class="hover:text-gray-900 transition-colors" href="{{ route('dashboard') }}">Dashboard</a>
                <span class="text-gray-300">/</span>
                <span class="text-gray-900 font-bold">Master View</span>
            </div>

            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="flex flex-col gap-1">
                    <h2 class="text-gray-900 text-4xl font-black tracking-tight uppercase">Destination Master</h2>
                    <p class="text-gray-500 text-base max-w-xl">Manage destination details, update pricing, and curate image
                        galleries.</p>
                </div>
                <div class="flex items-center gap-3">
                    <button
                        class="flex items-center gap-2 px-4 h-10 rounded-lg border border-gray-200 text-gray-900 hover:bg-gray-50 transition-colors text-sm font-medium">
                        <span class="material-symbols-outlined text-lg">filter_list</span>
                        <span>Filters</span>
                    </button>
                    <a href="{{ route('admin.destinations.trash') }}"
                        class="flex items-center gap-2 px-4 h-10 rounded-lg border border-gray-200 text-gray-900 hover:bg-gray-50 transition-colors text-sm font-medium">
                        <span class="material-symbols-outlined text-lg">delete</span>
                        <span>View Trash</span>
                    </a>
                    <a href="{{ route('admin.destinations.create') }}"
                        class="flex items-center gap-2 px-5 h-10 rounded-lg bg-primary hover:bg-[#e6e205] text-gray-900 text-sm font-bold shadow-[0_0_20px_rgba(249,245,6,0.3)] transition-all transform hover:scale-105 active:scale-95">
                        <span class="material-symbols-outlined text-lg font-bold">add</span>
                        <span>Add New Destination</span>
                    </a>
                </div>
            </div>

            <div class="w-full max-w-md">
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span
                            class="material-symbols-outlined text-gray-400 group-focus-within:text-gray-900 transition-colors">search</span>
                    </div>
                    <input x-on:input.debounce.300ms="Livewire.dispatch('searchUpdated', { search: $el.value })"
                        class="block w-full pl-10 pr-3 py-2.5 border border-transparent rounded-lg leading-5 bg-gray-100 text-gray-900 placeholder-gray-400 focus:outline-none focus:bg-white focus:border-gray-200 focus:ring-2 focus:ring-primary/50 sm:text-sm transition-all shadow-sm"
                        placeholder="Search destinations by name, ID or country..." type="text" />
                </div>
            </div>
        </header>

        <!-- Main Content Area (Split View) -->
        <div class="flex flex-col lg:flex-row gap-0 lg:gap-6 p-0 lg:p-8 ">
            <!-- Sidebar List -->
            <livewire:admin.destination-list />

            <!-- Detail View -->
            <livewire:admin.destination-detail />
        </div>
    </div>
@endsection
