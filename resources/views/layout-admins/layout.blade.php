<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>{{ $title ?? 'GISYO TRAVEL Admin' }}</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#f9f506",
                        "background-light": "#f8f8f5",
                        "background-dark": "#23220f",
                        "sidebar-dark": "#0f0f0f",
                    },
                    fontFamily: {
                        "display": ["Inter", "sans-serif"],
                        "sans": ["Inter", "sans-serif"],
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
    <style>
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #e5e7eb;
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #d1d5db;
        }

        .sidebar-active {
            background-color: rgba(255, 255, 255, 0.05);
            color: #f9f506;
            border-left: 3px solid #f9f506;
        }

        .sidebar-item:hover {
            background-color: rgba(255, 255, 255, 0.03);
            color: #f9f506;
        }
    </style>
</head>

<body class="bg-background-light font-display text-slate-800 antialiased overflow-hidden">
    <div class="flex h-screen w-full">
        <aside
            class="w-64 flex-shrink-0 bg-sidebar-dark border-r border-gray-800 flex flex-col h-full z-20 transition-all duration-300">
            <div class="h-20 flex items-center px-8 border-b border-gray-800/50">
                <div class="flex flex-col">
                    <h1 class="text-white text-xl font-bold tracking-widest">GISYO</h1>
                    <span class="text-xs text-primary font-medium tracking-wide opacity-80 uppercase">Admin Panel</span>
                </div>
            </div>
            <nav class="flex-1 overflow-y-auto py-6 px-3 space-y-1">
                <div class="px-3 mb-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">Main</div>
                <a class="{{ request()->routeIs('admin.dashboard') ? 'sidebar-active' : 'sidebar-item text-gray-400' }} group flex items-center px-3 py-3 text-sm font-medium rounded-r-lg transition-colors border-l-3 border-transparent"
                    href="{{ route('admin.dashboard') }}">
                    <span class="material-symbols-outlined mr-3 text-[22px]">dashboard</span>
                    Dashboard
                </a>
                <a class="{{ request()->routeIs('admin.destinations') ? 'sidebar-active' : 'sidebar-item text-gray-400' }} group flex items-center px-3 py-3 text-sm font-medium rounded-r-lg transition-colors border-l-3 border-transparent"
                    href="{{ route('admin.destinations') }}">
                    <span class="material-symbols-outlined mr-3 text-[22px]">map</span>
                    Destination Master
                </a>
                <a class="{{ request()->routeIs('admin.packages') ? 'sidebar-active' : 'sidebar-item text-gray-400' }} group flex items-center px-3 py-3 text-sm font-medium rounded-r-lg transition-colors border-l-3 border-transparent"
                    href="{{ route('admin.packages') }}">
                    <span class="material-symbols-outlined mr-3 text-[22px]">luggage</span>
                    Tour Packages
                </a>
                <a class="{{ request()->routeIs('admin.guides*') ? 'sidebar-active' : 'sidebar-item text-gray-400' }} group flex items-center px-3 py-3 text-sm font-medium rounded-r-lg transition-colors border-l-3 border-transparent"
                    href="{{ route('admin.guides') }}">
                    <span class="material-symbols-outlined mr-3 text-[22px]">badge</span>
                    Guide Master
                </a>
                <a class="{{ request()->routeIs('admin.blogs*') ? 'sidebar-active' : 'sidebar-item text-gray-400' }} group flex items-center px-3 py-3 text-sm font-medium rounded-r-lg transition-colors border-l-3 border-transparent"
                    href="{{ route('admin.blogs') }}">
                    <span class="material-symbols-outlined mr-3 text-[22px]">article</span>
                    Blog Master
                </a>
                <div class="px-3 mt-6 mb-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">Operations
                </div>
                <a class="{{ request()->routeIs('admin.live-bookings') ? 'sidebar-active' : 'sidebar-item text-gray-400' }} group flex items-center px-3 py-3 text-sm font-medium rounded-r-lg transition-colors border-l-3 border-transparent"
                    href="{{ route('admin.live-bookings') }}">
                    <span class="material-symbols-outlined mr-3 text-[22px]">receipt_long</span>
                    Live Bookings
                </a>
                <a class="{{ request()->routeIs('admin.user-reviews') ? 'sidebar-active' : 'sidebar-item text-gray-400' }} group flex items-center px-3 py-3 text-sm font-medium rounded-r-lg transition-colors border-l-3 border-transparent"
                    href="{{ route('admin.user-reviews') }}">
                    <span class="material-symbols-outlined mr-3 text-[22px]">group</span>
                    Users & Reviews
                </a>
            </nav>
            <!-- Sidebar Profile Dropdown -->
            <div class="p-4 border-t border-gray-800 relative" x-data="{ open: false }">
                <!-- Dropdown Menu (Opens Upwards) -->
                <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-100"
                    x-transition:enter-start="transform opacity-0 scale-95 translate-y-2"
                    x-transition:enter-end="transform opacity-100 scale-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-75"
                    x-transition:leave-start="transform opacity-100 scale-100 translate-y-0"
                    x-transition:leave-end="transform opacity-0 scale-95 translate-y-2"
                    class="absolute bottom-full left-4 mb-2 w-56 bg-sidebar-dark rounded-xl shadow-[0_-10px_40px_rgba(0,0,0,0.5)] py-2 z-50 border border-gray-800">
                    <div class="px-4 py-3 border-b border-gray-800/50 mb-1">
                        <p class="text-xs text-gray-500 font-medium tracking-wider uppercase">Account Settings</p>
                    </div>
                    <a href="{{ route('profile.edit') }}" wire:navigate
                        class="flex items-center gap-3 px-4 py-2.5 text-sm {{ request()->routeIs('profile.edit') ? 'text-primary bg-white/5' : 'text-gray-400 hover:bg-white/5 hover:text-primary' }} transition-colors">
                        <span class="material-symbols-outlined text-[20px]">person</span>
                        Profil Settings
                    </a>
                    <div class="border-t border-gray-800/50 my-1"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="flex w-full items-center gap-3 px-4 py-2.5 text-sm text-red-500 hover:bg-red-500/10 transition-colors">
                            <span class="material-symbols-outlined text-[20px]">logout</span>
                            Logout
                        </button>
                    </form>
                </div>

                <!-- Trigger Button -->
                <button @click="open = !open" class="flex items-center gap-3 w-full group focus:outline-none">
                    <div class="h-10 w-10 rounded-full bg-cover bg-center ring-2 ring-primary/20 group-hover:ring-primary/50 transition-all"
                        style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDaUcQvD-JHr4KbRdkmrGSnZrmaYIHTPvvcdUEIBw9S79XPj6P6bngubs4rJzSBdK5UBb6L-bA6CrwpmbFSu1Cab6nma8NKa-koC2kF5UWYhriMlqQ3_LCEBnt8rCjAWoUP-QYpreSO7zJo_79Icxcmwi-vUQ8_mbD9y8X2KyrzPI2CeOWAJW3QlGYLTZ2FBJ4xoj_tc6oK98Sxgx2O6iMSkWo9bOrzHKSyx3oa4cccc-aXmMBIK9L6_vLKPkO_YzNQALl_kNUVOU4');">
                    </div>
                    <div class="flex flex-col items-start leading-tight">
                        <span
                            class="text-sm font-medium text-white group-hover:text-primary transition-colors text-left">{{ Auth::user()->username ?? 'Alex Morgan' }}</span>
                        <span class="text-[10px] text-gray-500 uppercase tracking-widest font-bold">Super Admin</span>
                    </div>
                    <span
                        class="material-symbols-outlined text-gray-600 group-hover:text-primary ml-auto transition-colors text-[20px]"
                        :class="open ? 'rotate-180' : ''">expand_more</span>
                </button>
            </div>
        </aside>
        <div class="flex-1 flex flex-col min-w-0 bg-background-light overflow-hidden">
            <header
                class="h-20 bg-white border-b border-gray-200 flex items-center justify-between px-8 z-10 sticky top-0">
                <div class="flex items-center flex-1 max-w-lg">

                </div>
                <div class="flex items-center gap-6">
                    @livewire('admin.notification-dropdown')
                </div>
            </header>
            <main class="flex-1 overflow-y-auto p-8">
                @if (isset($slot))
                {{ $slot }}
                @else
                @yield('content')
                @endif
            </main>
        </div>
    </div>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>

</html>