@extends('layout-admins.layout')

@section('title', 'Write New Article')

@section('content')
    <div class="flex flex-col -m-8">
        <!-- Internal Top Bar / Breadcrumbs -->
        <div class="bg-white/95 backdrop-blur-sm border-b border-gray-100 px-8 py-4 flex items-center justify-between">
            <div class="flex flex-col gap-1">
                <nav class="flex items-center text-sm text-gray-500 font-medium">
                    <a class="hover:text-gray-900 transition-colors" href="{{ route('dashboard') }}">Dashboard</a>
                    <span class="mx-2 text-gray-300">/</span>
                    <a class="hover:text-gray-900 transition-colors" href="{{ route('admin.blogs') }}">Blog Master</a>
                    <span class="mx-2 text-gray-300">/</span>
                    <span class="text-gray-900 font-semibold">{{ isset($id) ? 'Edit Article' : 'New Article' }}</span>
                </nav>
            </div>
        </div>

        <livewire:admin.blog-form :blogId="$id ?? null" />
    </div>
@endsection
