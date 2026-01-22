<!DOCTYPE html>
<html class="dark" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>GISYO TRAVEL Admin Login</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#f9f506",
                        "background-light": "#f8f8f5",
                        "background-dark": "#0a0a0a",
                        "surface-dark": "#181811",
                        "border-dark": "#333333",
                        "text-muted": "#888888"
                    },
                    fontFamily: {
                        "display": ["Inter", "Noto Sans", "sans-serif"]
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
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&amp;family=Noto+Sans:wght@400;500;700&amp;display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <style>
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #181811;
        }

        ::-webkit-scrollbar-thumb {
            background: #333;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body
    class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-white antialiased overflow-hidden">
    <div class="flex h-screen w-full flex-row overflow-hidden">
        <div class="hidden lg:flex w-1/2 relative bg-[#121212] items-center justify-center overflow-hidden">
            <div class="absolute inset-0 z-0 opacity-60"
                data-alt="Desaturated adventurous landscape with a camper van on a dusty road"
                style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCIhxWmn9UOPgR9k38rMZPX1VqI38otQ187ocnQZV6srv1hgdo8vTgWMt72iTkjg2h5qF4Dc8A7dPl3ZioHkZQlhh_zTlpPwQk3EXUty7gqtI_0rBsRych07SkT-QqJbQU7vfHEG42DeM-6Ha5W2waKe3FSgnIzX3sE3qvha4i0OV0HePGeN6DOc93wlpKIyECTndKTki5udRqkz1fNjqcyGkgstABHDdbeADd-kTJUdYvt8kIB-OXzlLyWP8r_9SGY0hiXazU-lyc'); background-size: cover; background-position: center;">
            </div>
            <div class="absolute inset-0 z-10 bg-gradient-to-t from-background-dark via-background-dark/50 to-transparent">
            </div>
            <div class="relative z-20 p-12 flex flex-col justify-between h-full w-full">
                <div class="pt-10">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-primary mb-6">
                        <span class="material-symbols-outlined text-black text-2xl">flight_takeoff</span>
                    </div>
                    <h1 class="text-6xl font-black tracking-tighter text-white leading-tight mb-4">
                        GO<br />FURTHER.
                    </h1>
                    <p class="text-xl text-gray-300 max-w-md font-light">
                        Exploring the unknown requires precise data. Welcome to the command center.
                    </p>
                </div>
                <div class="flex flex-col gap-4">
                    <div class="flex items-center gap-4 text-sm font-medium text-gray-400">
                        <div class="flex -space-x-2 overflow-hidden">
                            <img alt="User Avatar"
                                class="inline-block h-8 w-8 rounded-full ring-2 ring-background-dark grayscale opacity-70"
                                data-alt="Avatar of a male user"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBkZDYlD9bisImeoD5EMXPiotE4vHpRQOO3U0U1-IPo_4C7vEJi2xuS-WJ9TksP8C4R1EfgJ_Mpb0yAYuAyDpacLl5GRkPnukzzpxUZP_MH1PFkKciE2qZXhVk703BzKOnyKdsWX-R1SXtkC3IQJt9mNhzXflmLDzke9cMWZ7kP76Ag_TjIbVma3gmP_APDOm_EutB7WNX6kHEUUhV2kDZPCArlaYN2hgyrXSDTAO81_VFD3pmV4X4fyoB28UYbeLpiWTLreCPbCgg" />
                            <img alt="User Avatar"
                                class="inline-block h-8 w-8 rounded-full ring-2 ring-background-dark grayscale opacity-70"
                                data-alt="Avatar of a female user"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuDUgmAWFVDrmfOvXdOOmOcNx76TAHgPjfUafzB-CKVKVwLbyduFWmEqJyIF6EZDI_Orhn-tPO22e4-23oZmIKwpCtqoxe_37zlGEnzDvEkS443l06tllhvZiTHkiwiu13T3vC-HPBe1Cc8gF7SiNpYznLky2nvOV_hkQD4bQodnNINzSEFHiNDO5MBeBl9wthucueqLlFLkTqSExlSc5DGRduLULD7QoZlwA5vRMz7vszC4b3YnyW6t8lqSwraKLkVKb_wxpmYzWXo" />
                            <img alt="User Avatar"
                                class="inline-block h-8 w-8 rounded-full ring-2 ring-background-dark grayscale opacity-70"
                                data-alt="Avatar of a female user"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuB9cF4RTjs5cZ86hBkAQ9Zbz7gQFQsKYD-HaCWsZHpPTa7RtdueRLiw7vuYQ0V3XbwIJENnalYcl0VyS_UIpQAItL_ssG9DhLKiC6CVburCCc8cyk8HCyao7NrcB2ppC0W2A5tXAithhccIivzzL1wfmNPTVgWGHELtDXoHZTjnuf2XWAp4NvozakvbNPVFWBEWKfMbNyHPTaBCXEaQCeQbe5PNLGlNWAGx_5z7kfNUmbq9CGop4-UInv3WSWltOneiATanizvtjTA" />
                        </div>
                        <span>42 Agents Online</span>
                    </div>
                    <div class="h-px w-24 bg-primary/50"></div>
                </div>
            </div>
        </div>
        <div class="w-full lg:w-1/2 flex flex-col relative bg-white">
            <div class="flex-1 flex flex-col justify-center px-8 sm:px-20 lg:px-24 xl:px-32 relative z-10">
                <div class="lg:hidden mb-8">
                    <div class="inline-flex items-center justify-center w-10 h-10 rounded bg-primary mb-4">
                        <span class="material-symbols-outlined text-black">flight_takeoff</span>
                    </div>
                </div>
                <div class="mb-10 mx-auto">
                    <p class="text-primary text-sm font-bold tracking-widest uppercase mb-2 text-center">Internal System</p>
                    <h2 class="text-4xl md:text-5xl font-black text-black tracking-[-0.033em] mb-3 text-center">GISYO TRAVEL</h2>
                    <p class="text-gray-500 text-lg font-normal text-center">Admin Console Access</p>
                </div>

                @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-600">
                    {{ session('status') }}
                </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-6 w-full max-w-[500px] mx-auto">
                    @csrf
                    <div class="flex flex-col gap-2">
                        <label class="text-black text-sm font-semibold uppercase tracking-wide">Email Address</label>
                        <div class="relative group">
                            <input
                                class="w-full bg-white text-black border border-gray-300 rounded-lg h-14 px-4 focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-all placeholder:text-gray-400 font-medium @error('email') border-red-500 @enderror"
                                placeholder="admin@gisyotravel.com" type="email" name="email" value="{{ old('email') }}"
                                required autofocus autocomplete="username" />
                            <span
                                class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-primary transition-colors">mail</span>
                        </div>
                        @error('email')
                        <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex flex-col gap-2" x-data="{ show: false }">
                        <div class="flex justify-between items-center">
                            <label class="text-black text-sm font-semibold uppercase tracking-wide">Password</label>
                        </div>
                        <div class="relative group">
                            <input :type="show ? 'text' : 'password'"
                                class="w-full bg-white text-black border border-gray-300 rounded-lg h-14 px-4 pr-12 focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-all placeholder:text-gray-400 font-medium @error('password') border-red-500 @enderror"
                                placeholder="••••••••" name="password" required autocomplete="current-password" />
                            <button @click="show = !show"
                                class="absolute right-0 top-0 h-full px-4 text-gray-400 hover:text-gray-600 transition-colors focus:outline-none"
                                type="button">
                                <span class="material-symbols-outlined text-[20px]"
                                    x-text="show ? 'visibility' : 'visibility_off'">visibility_off</span>
                            </button>
                        </div>
                        @error('password')
                        <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex flex-row items-center justify-between pt-1">
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <div class="relative flex items-center">
                                <input
                                    class="peer h-5 w-5 cursor-pointer appearance-none rounded border border-gray-300 bg-white checked:bg-primary checked:border-primary focus:ring-0 focus:ring-offset-0 transition-all"
                                    type="checkbox" name="remember" id="remember_me" />
                                <span
                                    class="material-symbols-outlined absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 text-[16px] text-black opacity-0 peer-checked:opacity-100 pointer-events-none font-bold">check</span>
                            </div>
                            <span class="text-gray-600 text-sm font-medium group-hover:text-black transition-colors">Keep me
                                logged in</span>
                        </label>
                        @if (Route::has('password.request'))
                        <a class="text-sm font-medium text-gray-500 hover:text-primary transition-colors underline decoration-gray-300 underline-offset-4 hover:decoration-primary"
                            href="{{ route('password.request') }}">
                            Forgot your password?
                        </a>
                        @endif
                    </div>
                    <button
                        class="mt-4 w-full bg-primary hover:bg-[#e6e205] text-black font-bold h-14 rounded-lg shadow-[0_4px_0_0_rgba(0,0,0,0.2)] active:shadow-none active:translate-y-[2px] transition-all flex items-center justify-center gap-2 text-lg uppercase tracking-wide"
                        type="submit">
                        <span>Authenticate</span>
                        <span class="material-symbols-outlined text-[24px] font-bold">arrow_forward</span>
                    </button>
                    @if (Route::has('register'))
                    <div class="flex flex-row items-center justify-center gap-2 pt-2">
                        <span class="text-sm font-medium text-gray-500">Don't have an account?</span>
                        <a class="text-sm font-bold text-black border-b-2 border-primary hover:text-primary hover:border-transparent transition-all px-1"
                            href="{{ route('register') }}">Register</a>
                    </div>
                    @endif
                </form>
                <div class="mt-12 pt-8 border-t border-gray-200">
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary text-[20px] mt-0.5">lock</span>
                        <div class="flex flex-col">
                            <p class="text-black text-sm font-bold">Restricted Access</p>
                            <p class="text-gray-500 text-xs mt-1 leading-relaxed">
                                This system is for the use of authorized GISYO TRAVEL personnel only. Individuals using this
                                computer system without authority, or in excess of their authority, are subject to having
                                all of their activities on this system monitored and recorded.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="p-6 text-center lg:text-left lg:px-24 xl:px-32">
                <p class="text-gray-400 text-xs font-medium">© 2024 GISYO TRAVEL Systems. v2.4.0</p>
            </div>
        </div>
    </div>
</body>

</html>