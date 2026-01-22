<!DOCTYPE html>
<html class="dark" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>GISYO TRAVEL - Confirm Password</title>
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

<body class="bg-background-dark font-display text-white antialiased overflow-hidden">
    <div class="flex h-screen w-full relative items-center justify-center">
        <!-- Background Overlay -->
        <div class="absolute inset-0 z-0 opacity-40 grayscale"
            style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCIhxWmn9UOPgR9k38rMZPX1VqI38otQ187ocnQZV6srv1hgdo8vTgWMt72iTkjg2h5qF4Dc8A7dPl3ZioHkZQlhh_zTlpPwQk3EXUty7gqtI_0rBsRych07SkT-QqJbQU7vfHEG42DeM-6Ha5W2waKe3FSgnIzX3sE3qvha4i0OV0HePGeN6DOc93wlpKIyECTndKTki5udRqkz1fNjqcyGkgstABHDdbeADd-kTJUdYvt8kIB-OXzlLyWP8r_9SGY0hiXazU-lyc'); background-size: cover; background-position: center;">
        </div>
        <div class="absolute inset-0 z-10 bg-gradient-to-b from-background-dark/80 via-background-dark/95 to-background-dark"></div>

        <!-- Confirm Password Card -->
        <div class="relative z-20 w-full max-w-md px-6">
            <div class="bg-surface-dark border border-border-dark p-8 md:p-10 rounded-3xl shadow-2xl backdrop-blur-sm">
                <div class="flex flex-col items-center mb-8">
                    <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-primary mb-6 shadow-[0_0_30px_rgba(249,245,6,0.3)]">
                        <span class="material-symbols-outlined text-black text-3xl font-bold">lock</span>
                    </div>
                    <h2 class="text-3xl font-black text-white tracking-tight uppercase mb-2">Secure Area</h2>
                    <p class="text-text-muted text-sm text-center font-medium leading-relaxed">
                        This is a secure area of the application. Please confirm your password before continuing.
                    </p>
                </div>

                <x-auth-session-status class="mb-4 text-center" :status="session('status')" />

                <form method="POST" action="{{ route('password.confirm.store') }}" class="flex flex-col gap-6">
                    @csrf

                    <div class="flex flex-col gap-2" x-data="{ show: false }">
                        <label class="text-white text-xs font-black uppercase tracking-[0.2em] ml-1">Confirm Password</label>
                        <div class="relative group">
                            <input :type="show ? 'text' : 'password'"
                                class="w-full bg-background-dark/50 text-white border border-border-dark rounded-xl h-14 px-4 pr-12 focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-all placeholder:text-gray-600 font-bold @error('password') border-red-500 @enderror"
                                placeholder="••••••••" name="password" required autocomplete="current-password" autofocus />

                            <button @click="show = !show"
                                class="absolute right-0 top-0 h-full px-4 text-gray-500 hover:text-primary transition-colors focus:outline-none"
                                type="button">
                                <span class="material-symbols-outlined text-[20px]"
                                    x-text="show ? 'visibility' : 'visibility_off'">visibility_off</span>
                            </button>
                        </div>
                        @error('password')
                        <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        class="mt-2 w-full bg-primary hover:bg-[#e6e205] text-black font-black h-14 rounded-xl shadow-[0_4px_0_0_rgba(0,0,0,0.2)] active:shadow-none active:translate-y-[2px] transition-all flex items-center justify-center gap-2 text-lg uppercase tracking-wider"
                        type="submit">
                        <span class="material-symbols-outlined font-black">verified_user</span>
                        <span>Confirm Access</span>
                    </button>

                    <a href="{{ route('dashboard') }}" class="text-center text-xs font-bold text-text-muted hover:text-primary transition-colors uppercase tracking-widest mt-2">
                        Back to Dashboard
                    </a>
                </form>
            </div>

            <!-- Footer Meta -->
            <div class="mt-8 flex items-center justify-center gap-3 opacity-50">
                <span class="material-symbols-outlined text-primary text-[20px]">shield</span>
                <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">Encrypted Session Security</p>
            </div>
        </div>
    </div>
</body>

</html>