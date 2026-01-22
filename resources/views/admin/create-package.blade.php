@extends('layout-admins.layout')

@section('title', 'Add New Tour Package')

@section('content')
    <div class="flex flex-col -m-8">
        <!-- Internal Top Bar / Breadcrumbs -->
        <div
            class="bg-white/95 backdrop-blur-sm border-b border-gray-100 px-8 py-4 flex items-center justify-between font-display">
            <div class="flex flex-col gap-1">
                <nav class="flex items-center text-sm text-gray-500 font-medium">
                    <a class="hover:text-gray-900 transition-colors" href="{{ route('dashboard') }}">Dashboard</a>
                    <span class="mx-2 text-gray-300">/</span>
                    <a class="hover:text-gray-900 transition-colors" href="{{ route('admin.packages') }}">Tour Packages</a>
                    <span class="mx-2 text-gray-300">/</span>
                    <span class="text-gray-900 font-semibold">New Package</span>
                </nav>
            </div>
            <div class="flex items-center gap-4">
                <button
                    class="flex items-center justify-center h-10 w-10 rounded-full bg-gray-50 border border-gray-100 hover:border-gray-200 text-gray-500 transition-colors">
                    <span class="material-symbols-outlined text-[20px]">help</span>
                </button>
            </div>
        </div>

        <!-- Page Content Container -->
        <div class="px-8 py-8 w-full mx-auto flex flex-col gap-8 pb-20 font-display">
            <!-- Heading Section -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div class="flex flex-col gap-2 max-w-2xl">
                    <h1 class="text-3xl font-black text-gray-900 tracking-tight uppercase">
                        {{ isset($id) ? 'Edit Tour Package' : 'New Tour Package' }}
                    </h1>
                    <p class="text-gray-500 text-base">
                        {{ isset($id) ? 'Update the details for this tour package.' : 'Fill in the details below to add a new destination to your inventory.' }}
                    </p>
                </div>
            </div>

            <!-- Livewire Form -->
            <livewire:admin.tour-package-form :packageId="$id ?? null" />
        </div>
    </div>
@endsection