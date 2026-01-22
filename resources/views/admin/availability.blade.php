@extends('layout-admins.layout')

@section('title', 'Availability Calendar')

@section('content')
    <div class="flex flex-col -m-8">
        <!-- Header Section (Fixed inside content area) -->
        <header class="w-full bg-white/95 backdrop-blur-sm border-b border-neutral-200 p-6 shrink-0 z-10 shadow-sm">
            <div class="flex flex-col gap-6 max-w-[1400px] mx-auto w-full">
                <!-- Title & Main Action -->
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div class="flex flex-col gap-1">
                        <h1 class="text-slate-900 text-3xl font-black tracking-tight uppercase">Availability Calendar</h1>
                        <p class="text-slate-500 text-sm font-normal">Manage tour slots, pricing, and capacity across all
                            regions.</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <button
                            class="bg-white border border-neutral-200 text-slate-900 hover:bg-neutral-50 px-4 py-2.5 rounded-lg text-sm font-semibold flex items-center gap-2 transition-colors">
                            <span class="material-symbols-outlined text-[20px]">file_download</span>
                            Export
                        </button>
                        <button
                            class="bg-primary text-black hover:bg-[#e6e205] px-5 py-2.5 rounded-lg text-sm font-bold flex items-center gap-2 shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] active:translate-y-[1px] active:shadow-none transition-all">
                            <span class="material-symbols-outlined text-[20px]">add</span>
                            Add New Slot
                        </button>
                    </div>
                </div>
                <!-- Filters & Controls Bar -->
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <!-- Search & Filters -->
                    <div class="flex items-center gap-3 flex-1 min-w-[300px]">
                        <!-- Search Input -->
                        <div class="relative flex items-center w-full max-w-sm">
                            <span class="absolute left-3 text-slate-400 material-symbols-outlined">search</span>
                            <input
                                class="w-full bg-white border border-neutral-200 text-slate-900 rounded-lg pl-10 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent placeholder:text-slate-400"
                                placeholder="Search tours, regions or guides..." />
                        </div>
                        <!-- Filter Button -->
                        <button
                            class="flex items-center justify-center p-2.5 bg-white border border-neutral-200 rounded-lg text-slate-600 hover:text-slate-900 hover:border-slate-400 transition-colors">
                            <span class="material-symbols-outlined">filter_list</span>
                        </button>
                    </div>
                    <!-- Date Navigation & View Toggle -->
                    <div class="flex items-center gap-4">
                        <div class="flex items-center gap-2 bg-white border border-neutral-200 rounded-lg p-1">
                            <button class="p-1 hover:bg-neutral-100 rounded text-slate-600">
                                <span class="material-symbols-outlined">chevron_left</span>
                            </button>
                            <span class="px-2 text-sm font-bold text-slate-900 min-w-[120px] text-center">October
                                2023</span>
                            <button class="p-1 hover:bg-neutral-100 rounded text-slate-600">
                                <span class="material-symbols-outlined">chevron_right</span>
                            </button>
                        </div>
                        <div class="flex bg-neutral-100 p-1 rounded-lg">
                            <button
                                class="px-4 py-1.5 bg-white text-slate-900 text-xs font-bold rounded shadow-sm">Month</button>
                            <button
                                class="px-4 py-1.5 text-slate-500 hover:text-slate-900 text-xs font-medium rounded">Week</button>
                            <button
                                class="px-4 py-1.5 text-slate-500 hover:text-slate-900 text-xs font-medium rounded">List</button>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Content Area -->
        <div class="p-6">
            <div class="max-w-[1400px] mx-auto w-full flex flex-col gap-6">
                <!-- Stats Section -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div
                        class="flex flex-col gap-1 p-5 rounded-xl border border-neutral-200 bg-white shadow-sm relative overflow-hidden group">
                        <div class="absolute right-0 top-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                            <span class="material-symbols-outlined text-4xl text-black">flag</span>
                        </div>
                        <p class="text-slate-500 text-sm font-medium">Active Tours</p>
                        <div class="flex items-baseline gap-3">
                            <p class="text-slate-900 text-3xl font-black tracking-tighter">42</p>
                            <span
                                class="text-emerald-600 text-xs font-bold bg-emerald-50 px-2 py-0.5 rounded-full">+5%</span>
                        </div>
                    </div>
                    <div
                        class="flex flex-col gap-1 p-5 rounded-xl border border-neutral-200 bg-white shadow-sm relative overflow-hidden group">
                        <div class="absolute right-0 top-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                            <span class="material-symbols-outlined text-4xl text-black">confirmation_number</span>
                        </div>
                        <p class="text-slate-500 text-sm font-medium">Total Bookings</p>
                        <div class="flex items-baseline gap-3">
                            <p class="text-slate-900 text-3xl font-black tracking-tighter">1,250</p>
                            <span
                                class="text-emerald-600 text-xs font-bold bg-emerald-50 px-2 py-0.5 rounded-full">+12%</span>
                        </div>
                    </div>
                    <div
                        class="flex flex-col gap-1 p-5 rounded-xl border border-neutral-200 bg-white shadow-sm relative overflow-hidden group">
                        <div class="absolute right-0 top-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                            <span class="material-symbols-outlined text-4xl text-black">payments</span>
                        </div>
                        <p class="text-slate-500 text-sm font-medium">Revenue Forecast</p>
                        <div class="flex items-baseline gap-3">
                            <p class="text-slate-900 text-3xl font-black tracking-tighter">$125k</p>
                            <span class="text-neutral-400 text-xs font-medium">vs last month</span>
                        </div>
                    </div>
                </div>

                <!-- Calendar Grid Container -->
                <div
                    class="bg-white border border-neutral-200 rounded-xl shadow-sm overflow-hidden flex flex-col min-h-[800px]">
                    <!-- Days of Week Header -->
                    <div class="grid grid-cols-7 border-b border-neutral-200 bg-neutral-50">
                        <div class="py-3 px-2 text-center text-xs font-bold uppercase tracking-widest text-slate-500">Mon
                        </div>
                        <div class="py-3 px-2 text-center text-xs font-bold uppercase tracking-widest text-slate-500">Tue
                        </div>
                        <div class="py-3 px-2 text-center text-xs font-bold uppercase tracking-widest text-slate-500">Wed
                        </div>
                        <div class="py-3 px-2 text-center text-xs font-bold uppercase tracking-widest text-slate-500">Thu
                        </div>
                        <div class="py-3 px-2 text-center text-xs font-bold uppercase tracking-widest text-slate-500">Fri
                        </div>
                        <div class="py-3 px-2 text-center text-xs font-bold uppercase tracking-widest text-slate-500">Sat
                        </div>
                        <div class="py-3 px-2 text-center text-xs font-bold uppercase tracking-widest text-slate-500">Sun
                        </div>
                    </div>
                    <!-- Calendar Grid -->
                    <div class="grid grid-cols-7 auto-rows-fr flex-1 bg-neutral-200 gap-[1px]">
                        <!-- Previous Month Days -->
                        <div class="bg-neutral-50 p-2 min-h-[140px] flex flex-col gap-1">
                            <span class="text-slate-400 text-sm font-medium">25</span>
                        </div>
                        <div class="bg-neutral-50 p-2 min-h-[140px] flex flex-col gap-1">
                            <span class="text-slate-400 text-sm font-medium">26</span>
                        </div>
                        <div class="bg-neutral-50 p-2 min-h-[140px] flex flex-col gap-1">
                            <span class="text-slate-400 text-sm font-medium">27</span>
                        </div>
                        <div class="bg-neutral-50 p-2 min-h-[140px] flex flex-col gap-1">
                            <span class="text-slate-400 text-sm font-medium">28</span>
                        </div>
                        <div class="bg-neutral-50 p-2 min-h-[140px] flex flex-col gap-1">
                            <span class="text-slate-400 text-sm font-medium">29</span>
                        </div>
                        <div class="bg-neutral-50 p-2 min-h-[140px] flex flex-col gap-1">
                            <span class="text-slate-400 text-sm font-medium">30</span>
                        </div>
                        <!-- Current Month Days -->
                        <!-- Day 1 -->
                        <div
                            class="bg-white p-2 min-h-[140px] flex flex-col gap-2 group hover:bg-neutral-50 transition-colors cursor-pointer relative">
                            <span class="text-slate-700 text-sm font-bold">1</span>
                            <div
                                class="bg-primary/20 border-l-2 border-primary p-1.5 rounded-r text-xs mb-1 hover:shadow-md transition-shadow">
                                <div class="font-bold text-slate-900 truncate">Sahara Trek</div>
                                <div class="flex justify-between items-center mt-1">
                                    <span class="text-slate-600 font-medium">8/12</span>
                                    <span class="text-slate-900 font-bold">$1.2k</span>
                                </div>
                            </div>
                            <!-- Add button on hover -->
                            <button
                                class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 p-1 bg-slate-100 rounded-full hover:bg-primary transition-all text-slate-600 hover:text-black">
                                <span class="material-symbols-outlined text-[16px]">add</span>
                            </button>
                        </div>
                        <!-- Day 2 -->
                        <div
                            class="bg-white p-2 min-h-[140px] flex flex-col gap-2 group hover:bg-neutral-50 transition-colors cursor-pointer relative">
                            <span class="text-slate-700 text-sm font-bold">2</span>
                            <div class="bg-black text-white p-1.5 rounded text-xs mb-1 hover:shadow-md transition-shadow">
                                <div class="font-bold truncate">Kyoto Cultural</div>
                                <div class="flex justify-between items-center mt-1">
                                    <span class="text-neutral-400 font-medium">Full</span>
                                    <span class="text-primary font-bold">$2.5k</span>
                                </div>
                            </div>
                            <button
                                class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 p-1 bg-slate-100 rounded-full hover:bg-primary transition-all text-slate-600 hover:text-black">
                                <span class="material-symbols-outlined text-[16px]">add</span>
                            </button>
                        </div>
                        <!-- Day 3 -->
                        <div
                            class="bg-white p-2 min-h-[140px] flex flex-col gap-2 group hover:bg-neutral-50 transition-colors cursor-pointer relative">
                            <span class="text-slate-700 text-sm font-bold">3</span>
                            <button
                                class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 p-1 bg-slate-100 rounded-full hover:bg-primary transition-all text-slate-600 hover:text-black">
                                <span class="material-symbols-outlined text-[16px]">add</span>
                            </button>
                        </div>
                        <!-- Day 4 -->
                        <div
                            class="bg-white p-2 min-h-[140px] flex flex-col gap-2 group hover:bg-neutral-50 transition-colors cursor-pointer relative">
                            <span class="text-slate-700 text-sm font-bold">4</span>
                            <div class="bg-slate-100 border border-slate-200 p-1.5 rounded text-xs mb-1 opacity-60">
                                <div class="font-bold text-slate-500 truncate">Draft: Alps</div>
                            </div>
                            <button
                                class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 p-1 bg-slate-100 rounded-full hover:bg-primary transition-all text-slate-600 hover:text-black">
                                <span class="material-symbols-outlined text-[16px]">add</span>
                            </button>
                        </div>
                        <!-- Day 5 -->
                        <div
                            class="bg-white p-2 min-h-[140px] flex flex-col gap-2 group hover:bg-neutral-50 transition-colors cursor-pointer relative">
                            <span class="text-slate-700 text-sm font-bold">5</span>
                            <button
                                class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 p-1 bg-slate-100 rounded-full hover:bg-primary transition-all text-slate-600 hover:text-black">
                                <span class="material-symbols-outlined text-[16px]">add</span>
                            </button>
                        </div>
                        <!-- Day 6 (Weekend) -->
                        <div
                            class="bg-neutral-50 p-2 min-h-[140px] flex flex-col gap-2 group hover:bg-neutral-100 transition-colors cursor-pointer relative">
                            <span class="text-slate-500 text-sm font-medium">6</span>
                            <div
                                class="bg-primary border border-black p-1.5 rounded text-xs mb-1 shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">
                                <div class="font-bold text-black truncate">Safari VIP</div>
                                <div class="flex justify-between items-center mt-1">
                                    <span class="text-slate-800 font-medium">2/5</span>
                                    <span class="text-black font-bold">$5k</span>
                                </div>
                            </div>
                            <button
                                class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 p-1 bg-slate-100 rounded-full hover:bg-primary transition-all text-slate-600 hover:text-black">
                                <span class="material-symbols-outlined text-[16px]">add</span>
                            </button>
                        </div>
                        <!-- Day 7 (Weekend) -->
                        <div
                            class="bg-neutral-50 p-2 min-h-[140px] flex flex-col gap-2 group hover:bg-neutral-100 transition-colors cursor-pointer relative">
                            <span class="text-slate-500 text-sm font-medium">7</span>
                            <button
                                class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 p-1 bg-slate-100 rounded-full hover:bg-primary transition-all text-slate-600 hover:text-black">
                                <span class="material-symbols-outlined text-[16px]">add</span>
                            </button>
                        </div>
                        <!-- Row 2 -->
                        <!-- Day 8 -->
                        <div
                            class="bg-white p-2 min-h-[140px] flex flex-col gap-2 group hover:bg-neutral-50 transition-colors cursor-pointer relative">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-700 text-sm font-bold">8</span>
                                <span class="w-2 h-2 rounded-full bg-primary"></span>
                            </div>
                            <div
                                class="bg-primary/20 border-l-2 border-primary p-1.5 rounded-r text-xs mb-1 hover:shadow-md transition-shadow">
                                <div class="font-bold text-slate-900 truncate">Amazon Exp.</div>
                                <div class="flex justify-between items-center mt-1">
                                    <span class="text-slate-600 font-medium">4/10</span>
                                    <span class="text-slate-900 font-bold">$2.1k</span>
                                </div>
                            </div>
                            <button
                                class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 p-1 bg-slate-100 rounded-full hover:bg-primary transition-all text-slate-600 hover:text-black">
                                <span class="material-symbols-outlined text-[16px]">add</span>
                            </button>
                        </div>
                        <!-- Day 9 -->
                        <div
                            class="bg-white p-2 min-h-[140px] flex flex-col gap-2 group hover:bg-neutral-50 transition-colors cursor-pointer relative ring-2 ring-inset ring-primary z-10">
                            <span class="bg-primary text-black px-1.5 rounded-sm text-xs font-bold w-fit">Today</span>
                            <span class="text-slate-900 text-sm font-bold">9</span>
                            <div class="bg-black text-white p-1.5 rounded text-xs mb-1 hover:shadow-md transition-shadow">
                                <div class="font-bold truncate">City Cycle</div>
                                <div class="flex justify-between items-center mt-1">
                                    <span class="text-neutral-400 font-medium">15/15</span>
                                    <span class="text-primary font-bold">$80</span>
                                </div>
                            </div>
                            <button
                                class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 p-1 bg-slate-100 rounded-full hover:bg-primary transition-all text-slate-600 hover:text-black">
                                <span class="material-symbols-outlined text-[16px]">add</span>
                            </button>
                        </div>
                        <!-- Filling up space to match original design -->
                        @for ($i = 10; $i <= 31; $i++)
                            <div
                                class="bg-white p-2 min-h-[140px] flex flex-col gap-2 group hover:bg-neutral-50 transition-colors cursor-pointer relative">
                                <span class="text-slate-700 text-sm font-bold">{{ $i }}</span>
                                <button
                                    class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 p-1 bg-slate-100 rounded-full hover:bg-primary transition-all text-slate-600 hover:text-black">
                                    <span class="material-symbols-outlined text-[16px]">add</span>
                                </button>
                            </div>
                        @endfor
                        <!-- Next Month -->
                        @for ($i = 1; $i <= 4; $i++)
                            <div class="bg-neutral-50 p-2 min-h-[140px] flex flex-col gap-1">
                                <span class="text-slate-400 text-sm font-medium">{{ $i }}</span>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection