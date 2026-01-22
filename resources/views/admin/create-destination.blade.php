@extends('layout-admins.layout')

@section('title', 'Add New Destination')

@section('content')
    <div class="flex flex-col -m-8">
        <!-- Internal Top Bar / Breadcrumbs -->
        <div class="bg-white/95 backdrop-blur-sm border-b border-gray-100 px-8 py-4 flex items-center justify-between">
            <div class="flex flex-col gap-1">
                <nav class="flex items-center text-sm text-gray-500 font-medium">
                    <a class="hover:text-gray-900 transition-colors" href="{{ route('dashboard') }}">Dashboard</a>
                    <span class="mx-2 text-gray-300">/</span>
                    <a class="hover:text-gray-900 transition-colors"
                        href="{{ route('admin.destinations') }}">Destinations</a>
                    <span class="mx-2 text-gray-300">/</span>
                    <span class="text-gray-900 font-semibold">{{ isset($id) ? 'Edit Destination' : 'New Destination' }}</span>
                </nav>
            </div>
            <div class="flex items-center gap-4">
                <button
                    class="flex items-center justify-center h-10 w-10 rounded-full bg-gray-50 border border-gray-100 hover:border-gray-200 text-gray-500 transition-colors">
                    <span class="material-symbols-outlined text-[20px]">help</span>
                </button>
            </div>
        </div>

        <livewire:admin.destination-form :destinationId="$id ?? null" />
    </div>
@endsection