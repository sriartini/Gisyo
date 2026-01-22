<!DOCTYPE html>
<html class="light scroll-smooth" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>GISYO TRAVEL Agency</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200..800&amp;display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@400;500;700&display=swap" rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <style>
        .swiss-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 1rem;
        }
    </style>
</head>

<body class="bg-background-light dark:bg-background-dark font-display text-dark-text dark:text-white antialiased">
    <div class="relative flex h-auto min-h-screen w-full flex-col overflow-x-hidden">
        <!-- Navigation -->
        <header
            class="fixed top-0 z-50 w-full border-b border-[#e6e6db] bg-white/90 backdrop-blur-md px-4 py-3 md:px-10 dark:bg-background-dark/90 dark:border-gray-800">
            <div class="mx-auto flex max-w-7xl items-center justify-between">
                <div class="flex items-center gap-2 text-dark-text dark:text-white">
                    <div
                        class="flex size-8 items-center justify-center rounded-lg bg-black text-primary dark:bg-white dark:text-black">
                        <span class="material-symbols-outlined text-2xl leading-none">flight_takeoff</span>
                    </div>
                    <a href="">
                        <h2 class="text-xl font-black leading-tight tracking-tight">GISYO TRAVEL</h2>
                    </a>

                </div>
                <nav class="hidden gap-8 md:flex">
                    <a class="text-sm font-bold text-dark-text hover:text-gray-600 dark:text-white dark:hover:text-gray-300 border-b-2 border-transparent hover:border-black transition-colors pb-1"
                        href="{{ route('home') }}">Home</a>
                    <a class="text-sm font-bold text-dark-text hover:text-gray-600 dark:text-white dark:hover:text-gray-300 border-b-2 border-transparent hover:border-black transition-colors pb-1"
                        href="{{ route('travels.destinations') }}">Destinations</a>
                    <a class="text-sm font-bold text-dark-text hover:text-gray-600 dark:text-white dark:hover:text-gray-300 border-b-2 border-transparent hover:border-black transition-colors pb-1"
                        href="{{ route('travels.tours') }}">Tours</a>
                    <a class="text-sm font-bold text-dark-text hover:text-gray-600 dark:text-white dark:hover:text-gray-300 border-b-2 border-transparent hover:border-black transition-colors pb-1"
                        href="{{ route('travels.about') }}">About</a>
                    <a class="text-sm font-bold text-dark-text hover:text-gray-600 dark:text-white dark:hover:text-gray-300 border-b-2 border-transparent hover:border-black transition-colors pb-1"
                        href="{{ route('travels.blog') }}">Blog</a>
                </nav>
                <div class="flex items-center gap-4">
                    @auth
                    <!-- User Menu Dropdown (When Logged In) -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open"
                            class="flex items-center gap-2 rounded-lg px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                            <div class="flex items-center gap-2">
                                <div class="h-8 w-8 rounded-full bg-primary flex items-center justify-center">
                                    <span
                                        class="text-sm font-bold text-black">{{ substr(Auth::user()->name, 0, 1) }}</span>
                                </div>
                                <span
                                    class="hidden md:block text-sm font-bold text-dark-text dark:text-white">{{ Auth::user()->username }}</span>
                            </div>
                            <span class="material-symbols-outlined text-dark-text dark:text-white">expand_more</span>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="open" @click.away="open = false"
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="transform opacity-0 scale-95"
                            x-transition:enter-end="transform opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="transform opacity-100 scale-100"
                            x-transition:leave-end="transform opacity-0 scale-95"
                            class="absolute right-0 mt-2 w-56 bg-white dark:bg-gray-900 rounded-xl shadow-lg py-2 z-50 border border-gray-200 dark:border-gray-800">

                            <div class="px-4 py-3 border-b border-gray-200 dark:border-gray-800">
                                <p class="text-sm font-bold text-dark-text dark:text-white">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ Auth::user()->email }}</p>
                            </div>
                            <a href="{{ route('user.profile.edit') }}"
                                class="flex items-center gap-3 px-4 py-2.5 text-sm text-dark-text dark:text-white hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                                <span class="material-symbols-outlined text-[20px]">person</span>
                                Profile Settings
                            </a>
                            <a class="flex items-center gap-3 px-4 py-2.5 text-sm text-dark-text dark:text-white hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors"
                                href="{{ route('my-bookings') }}">
                                <span class="material-symbols-outlined text-[20px]">book_online</span>
                                My Bookings
                            </a>

                            <div class="border-t border-gray-200 dark:border-gray-800 my-1"></div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="flex w-full items-center gap-3 px-4 py-2.5 text-sm text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                    <span class="material-symbols-outlined text-[20px]">logout</span>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                    @else
                    <!-- Login & Register Buttons (When Not Logged In) -->

                    <a href="{{ route('travels.tours') }}"
                        class="hidden min-w-[100px] cursor-pointer items-center justify-center rounded-lg bg-dark px-5 py-2.5 text-sm font-bold text-primary transition-transform hover:-translate-y-0.5 hover:shadow-lg md:flex">
                        Book Now
                    </a>

                    <a href="{{ route('login') }}"
                        class="hidden min-w-[100px] cursor-pointer items-center justify-center rounded-lg bg-primary px-5 py-2.5 text-sm font-bold text-black transition-transform hover:-translate-y-0.5 hover:shadow-lg md:flex">
                        <span class="material-symbols-outlined text-[20px] mr-1">login</span>
                        sign up
                    </a>
                    @endauth

                    <!-- Mobile Menu Icon -->
                    <button class="flex items-center justify-center md:hidden text-dark-text dark:text-white">
                        <span class="material-symbols-outlined">menu</span>
                    </button>
                </div>
            </div>
        </header>

        @yield('content')

        <!-- Footer -->
        <footer class="bg-black py-16 text-white">
            <div class="mx-auto max-w-7xl px-4 md:px-10">
                <div class="grid grid-cols-1 gap-12 md:grid-cols-4">
                    <!-- Brand -->
                    <div class="flex flex-col gap-4">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">flight_takeoff</span>
                            <h3 class="text-2xl font-black">GISYO TRAVEL</h3>
                        </div>
                        <p class="text-sm text-gray-400">Curating the world's most authentic travel experiences for the
                            modern explorer.</p>
                    </div>
                    <!-- Links Column 1 -->
                    <div class="flex flex-col gap-4">
                        <h4 class="font-bold text-primary text-center">Company</h4>
                        <a class="text-sm text-gray-300 hover:text-white text-center"
                            href="{{ route('home') }}">Home</a>
                        <a class="text-sm text-gray-300 hover:text-white text-center"
                            href="{{ route('travels.about') }}">About Us</a>
                        <a class="text-sm text-gray-300 hover:text-white text-center"
                            href="{{ route('travels.destinations') }}">Destinations</a>
                        <a class="text-sm text-gray-300 hover:text-white text-center"
                            href="{{ route('travels.tours') }}">Tours</a>
                        <a class="text-sm text-gray-300 hover:text-white text-center"
                            href="{{ route('travels.blog') }}">Blog</a>
                    </div>
                    <!-- Links Column 2 -->
                    <div class="flex flex-col gap-4">
                        <h4 class="font-bold text-primary mx-auto">Support</h4>
                        <a class="text-sm text-gray-300 hover:text-white text-center"
                            href="{{ route('travels.help-center') }}">Help Center</a>
                        <a class="text-sm text-gray-300 hover:text-white text-center"
                            href="{{ route('travels.terms') }}">Terms of Service</a>
                        <a class="text-sm text-gray-300 hover:text-white text-center"
                            href="{{ route('travels.privacy') }}">Privacy Policy</a>
                        <a class="text-sm text-gray-300 hover:text-white text-center"
                            href="{{ route('travels.contact') }}">Contact Us</a>
                        <a class="text-sm text-gray-300 hover:text-white text-center"
                            href="{{ route('travels.testimoni') }}">Share Your Journey</a>
                    </div>
                    <!-- Social -->
                    <div class="flex flex-col items-center gap-4 text-center md:items-start md:text-left">
                        <h4 class="font-bold text-primary mx-auto">Follow Us</h4>
                        <div class="flex gap-4 mx-auto">
                            <a class="flex size-10 items-center justify-center rounded-full bg-gray-800 transition-colors hover:bg-primary hover:text-black"
                                href="https://www.instagram.com" target="blank">
                                <svg class="size-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z"
                                        clip-rule="evenodd" />
                                </svg>
                            </a>
                            <a class="flex size-10 items-center justify-center rounded-full bg-gray-800 transition-colors hover:bg-primary hover:text-black"
                                href="https://www.x.com" target="blank">
                                <svg class="size-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path
                                        d="M13.6823 10.6218L20.2391 3H18.6854L13.0471 9.58404L8.47355 3H3.21094L10.0874 13.0491L3.21094 21H4.76483L10.7222 14.0869L15.4124 21H20.675L13.682 10.6218H13.6823ZM11.5113 13.1661L10.8143 12.1648L5.32637 4.28181H7.71261L12.1287 10.6231L12.8257 11.6244L18.5956 19.9126H16.2093L11.5113 13.1678V13.1661Z" />
                                </svg>
                            </a>
                            <a class="flex size-10 items-center justify-center rounded-full bg-gray-800 transition-colors hover:bg-primary hover:text-black"
                                href="https://www.facebook.com" target="blank">
                                <svg class="size-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"
                                        clip-rule="evenodd" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="mt-16 border-t border-gray-800 pt-8 text-center text-sm text-gray-500">
                    © 2024 GISYO TRAVEL Agency. All rights reserved.
                </div>
            </div>
        </footer>
    </div>
</body>

</html>