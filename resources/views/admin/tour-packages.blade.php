@extends('layout-admins.layout')

@section('title', 'Tour Packages')

@section('content')
<div class="flex flex-col -m-8"> {{-- Removed h-full to allow natural height --}}
    <!-- Internal Top Bar / Breadcrumbs -->
    <div class="bg-white/95 backdrop-blur-sm border-b border-gray-100 px-8 py-4 flex items-center justify-between">
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <a class="hover:text-gray-900 transition-colors" href="{{ route('dashboard') }}">Dashboard</a>
            <span class="text-gray-300">/</span>
            <span class="text-gray-900 font-bold">Tour Packages</span>
        </div>
    </div>

    <!-- Page Content Container -->
    <div class="px-8 py-8 w-full mx-auto flex flex-col gap-8">
        <!-- Heading Section -->
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="flex flex-col gap-2 max-w-2xl">
                <h1 class="text-4xl font-black text-gray-900 tracking-tight uppercase">Tour Packages</h1>
                <p class="text-gray-500 text-base">Manage your global travel inventory, update pricing, and curate new
                    experiences.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.packages.trash') }}"
                    class="flex items-center gap-2 px-4 h-12 rounded-lg border border-gray-200 text-gray-900 hover:bg-gray-50 transition-colors text-sm font-medium">
                    <span class="material-symbols-outlined text-lg">delete</span>
                    <span>View Trash</span>
                </a>
                <a href="{{ route('admin.packages.create') }}"
                    class="h-12 px-6 bg-primary hover:bg-[#e6e205] text-gray-900 font-bold text-sm uppercase tracking-wide rounded-lg shadow-sm hover:shadow-[0_0_20px_rgba(249,245,6,0.3)] transition-all flex items-center gap-2 group active:scale-95">
                    <span class="material-symbols-outlined group-hover:scale-110 transition-transform">add</span>
                    Create New Package
                </a>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div
                class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex flex-col justify-between h-32 group hover:border-primary/50 transition-colors">
                <div class="flex justify-between items-start">
                    <span class="text-gray-400 text-xs font-bold uppercase tracking-wider">Total Packages</span>
                    <span
                        class="material-symbols-outlined text-gray-300 group-hover:text-primary transition-colors">inventory</span>
                </div>
                <div class="flex items-end gap-2">
                    <span class="text-3xl font-black text-gray-900">{{ $totalPackages }}</span>
                    <span class="text-gray-400 text-[10px] font-bold mb-1 uppercase tracking-widest">All time</span>
                </div>
            </div>
            <div
                class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex flex-col justify-between h-32 group hover:border-primary/50 transition-colors">
                <div class="flex justify-between items-start">
                    <span class="text-gray-400 text-xs font-bold uppercase tracking-wider">Active Tours</span>
                    <span
                        class="material-symbols-outlined text-gray-300 group-hover:text-primary transition-colors">flight_takeoff</span>
                </div>
                <div class="flex items-end gap-2">
                    <span class="text-3xl font-black text-gray-900">{{ $activePackages }}</span>
                    <span class="text-gray-400 text-[10px] font-bold mb-1 uppercase tracking-widest">Live now</span>
                </div>
            </div>
            <div
                class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex flex-col justify-between h-32 group hover:border-primary/50 transition-colors">
                <div class="flex justify-between items-start">
                    <span class="text-gray-400 text-xs font-bold uppercase tracking-wider">Drafts</span>
                    <span
                        class="material-symbols-outlined text-gray-300 group-hover:text-primary transition-colors">edit_document</span>
                </div>
                <div class="flex items-end gap-2">
                    <span class="text-3xl font-black text-gray-900">{{ $draftPackages }}</span>
                    <span class="text-gray-400 text-[10px] font-bold mb-1 uppercase tracking-widest">Unpublished</span>
                </div>
            </div>
            <div
                class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex flex-col justify-between h-32 group hover:border-primary/50 transition-colors">
                <div class="flex justify-between items-start">
                    <span class="text-gray-400 text-xs font-bold uppercase tracking-wider">Sold Out</span>
                    <span
                        class="material-symbols-outlined text-gray-300 group-hover:text-primary transition-colors">sell</span>
                </div>
                <div class="flex items-end gap-2">
                    <span class="text-3xl font-black text-gray-900">{{ $soldOutPackages }}</span>
                    <span
                        class="text-red-500 text-[10px] font-black bg-red-50 px-2 py-1 rounded-full flex items-center mb-1 uppercase tracking-tighter">
                        High demand
                    </span>
                </div>
            </div>
        </div>

        <!-- Livewire List Component -->
        <livewire:admin.tour-package-list />
    </div>
</div>
@endsection