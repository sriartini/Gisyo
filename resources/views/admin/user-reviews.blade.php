@extends('layout-admins.layout')

@section('title', 'Users & Reviews Management')

@section('content')
    <div class="flex flex-col -m-8">
        <div class="flex-1 p-8 max-w-[1600px] mx-auto w-full">
            <header class="flex flex-wrap justify-between items-end gap-6 mb-10">
                <div class="flex flex-col gap-2 max-w-2xl">
                    <h1
                        class="text-4xl md:text-5xl font-black text-black-accent dark:text-white tracking-tighter uppercase leading-none">
                        User & Reviews <span class="text-primary">Management</span></h1>
                    <p class="text-gray-600 dark:text-gray-400 text-base md:text-lg max-w-xl">Moderate customer feedback,
                        manage approvals, and oversee recent user registrations.</p>
                </div>
                <div class="flex gap-3 h-">
                    <button
                        class="flex items-center justify-center gap-2 h-10 px-4 rounded-lg border border-black/10 dark:border-white/10 bg-white dark:bg-white/5 text-sm font-medium hover:bg-gray-50 dark:hover:bg-white/10 transition-colors">
                        <span class="material-symbols-outlined text-[20px]">filter_list</span>
                        Filters
                    </button>
                    <button
                        class="flex items-center justify-center gap-2 h-10 px-4 rounded-lg bg-black text-white text-sm font-medium hover:bg-black/80 transition-colors shadow-lg shadow-black/20">
                        <span class="material-symbols-outlined text-[20px]">add</span>
                        Export Data
                    </button>
                </div>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-10">
                <div
                    class="flex flex-col gap-1 p-6 rounded-xl border border-black/10 bg-white dark:bg-[#1a190b] dark:border-white/10 shadow-sm relative overflow-hidden group">
                    <div class="absolute right-0 top-0 p-6 opacity-10 group-hover:opacity-20 transition-opacity">
                        <span class="material-symbols-outlined text-6xl text-primary">rate_review</span>
                    </div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm font-medium uppercase tracking-wider">Total Reviews
                    </p>
                    <div class="flex items-baseline gap-3">
                        <p class="text-4xl font-black text-black-accent dark:text-white tracking-tight">
                            {{ number_format($totalReviews) }}</p>
                        <span
                            class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400">
                            All time
                        </span>
                    </div>
                </div>
                <div
                    class="flex flex-col gap-1 p-6 rounded-xl border-2 border-primary bg-white dark:bg-[#1a190b] dark:border-primary shadow-sm relative overflow-hidden">
                    <div class="absolute right-0 top-0 p-6 opacity-10">
                        <span class="material-symbols-outlined text-6xl text-primary">pending_actions</span>
                    </div>
                    <p class="text-black-accent dark:text-white text-sm font-bold uppercase tracking-wider">Pending Approval
                    </p>
                    <div class="flex items-baseline gap-3">
                        <p class="text-4xl font-black text-black-accent dark:text-white tracking-tight">
                            {{ $pendingReviews }}</p>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-primary text-black">
                            Action Required
                        </span>
                    </div>
                </div>
                <div
                    class="flex flex-col gap-1 p-6 rounded-xl border border-black/10 bg-white dark:bg-[#1a190b] dark:border-white/10 shadow-sm relative overflow-hidden group">
                    <div class="absolute right-0 top-0 p-6 opacity-10 group-hover:opacity-20 transition-opacity">
                        <span class="material-symbols-outlined text-6xl text-primary">star</span>
                    </div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm font-medium uppercase tracking-wider">Avg Rating</p>
                    <div class="flex items-baseline gap-3">
                        <p class="text-4xl font-black text-black-accent dark:text-white tracking-tight">
                            {{ number_format($avgRating, 1) }}</p>
                        <div class="flex text-primary">
                            @php
                                $fullStars = floor($avgRating);
                                $hasHalfStar = $avgRating - $fullStars >= 0.5;
                                $emptyStars = 5 - $fullStars - ($hasHalfStar ? 1 : 0);
                            @endphp

                            @for ($i = 0; $i < $fullStars; $i++)
                                <span class="material-symbols-outlined text-[20px] fill-1">star</span>
                            @endfor

                            @if ($hasHalfStar)
                                <span class="material-symbols-outlined text-[20px] fill-1">star_half</span>
                            @endif

                            @for ($i = 0; $i < $emptyStars; $i++)
                                <span class="material-symbols-outlined text-[20px]">star</span>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>

            <livewire:admin.review-manager />
        </div>
    </div>
@endsection
