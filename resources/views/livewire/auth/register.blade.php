<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Register - GISYO TRAVEL</title>

    @vite('resources/css/app.css')

    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700;900&display=swap"
        rel="stylesheet" />

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #e6e6db;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #d4d4c8;
        }
    </style>
</head>

<body
    class="bg-[var(--color-background-light)] dark:bg-[var(--color-background-dark)] text-[var(--color-surface-dark)] dark:text-white font-[var(--font-display)] antialiased h-screen w-full flex overflow-hidden">
    <!-- Left Panel: Visual / Swiss Design Hero -->
    <div class="relative hidden lg:flex lg:w-1/2 h-full flex-col justify-between p-12 bg-[var(--color-surface-dark)] overflow-hidden group">
        <!-- Background Image -->
        <div class="absolute inset-0 w-full h-full bg-cover bg-center opacity-60 grayscale mix-blend-overlay transition-transform duration-1000 group-hover:scale-105"
            data-alt="Black and white wide shot of a traveler in a van overlooking mountains"
            style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAcuweD_rS19sT4SQhjJlSF5AE5RkxfTwdUahpJO1d7LNB5fBYev0rcVLbfDVxxdonIPjAIVVU8hhsaAtxEo7LuUFDJFydoOezLHjX1CgOKOnQNXwbWnl7_jtHiJsBfpudPL7BweGpHNT8WhULllTjgUT5ewFOwJSWYlSToWB1ONKYLT3ptlpI_he554MEVMKtIx6hHGknHjSPdwXRNCCkyMU0OZGRJagUlQUU2ZbX8QUT-zCNaSHDimouz8xp_BgoqGmBuKSHLVsQ');">
        </div>
        <!-- Yellow Overlay Gradient for depth -->
        <div class="absolute inset-0 bg-gradient-to-t from-[var(--color-surface-dark)]/90 via-transparent to-[var(--color-surface-dark)]/40"></div>
        <!-- Top Content -->
        <div class="relative z-10">
            <a href="{{ route('home') }}">
                <h1 class="text-[var(--color-primary)] text-6xl font-black tracking-tighter leading-none">GISYO TRAVEL</h1>
            </a>
            <div class="h-1 w-24 bg-[var(--color-primary)] mt-4"></div>
        </div>
        <!-- Bottom Content -->
        <div class="relative z-10 max-w-lg">
            <p class="text-white text-3xl font-bold leading-tight tracking-tight mb-4">
                "Start Your Adventure Today."
            </p>
            <div class="flex gap-4 items-center text-[var(--color-primary)]/80">
                <span class="material-symbols-outlined">public</span>
                <span class="text-sm font-medium tracking-widest uppercase">Join Our Travel Community</span>
            </div>
        </div>
    </div>
    <!-- Right Panel: Registration Form -->
    <div
        class="w-full lg:w-1/2 h-full flex flex-col items-center justify-center overflow-y-auto bg-white dark:bg-[var(--color-surface-dark)] relative">
        <!-- Mobile Logo (Visible only on small screens) -->
        <div class="lg:hidden absolute top-6 left-6">
            <a href="{{ route('home') }}">
                <span class="text-[var(--color-surface-dark)] dark:text-[var(--color-primary)] text-2xl font-black tracking-tighter">GISYO TRAVEL</span>
            </a>
        </div>
        <div class="w-full max-w-[520px] px-6 py-12 flex flex-col gap-8">
            <!-- Page Heading -->
            <div class="flex flex-col gap-2 text-center">
                <h2 class="text-[var(--color-surface-dark)] dark:text-white text-4xl font-black leading-tight tracking-[-0.033em]">Create Your Account</h2>
                <p class="text-[#8c8b5f] dark:text-[#a3a285] text-base font-normal leading-normal">Join us and start exploring amazing destinations.</p>
            </div>
            <!-- Form -->
            <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-5">
                @csrf
                <!-- Full Name -->
                <div class="flex flex-col gap-2">
                    <label class="text-[var(--color-surface-dark)] dark:text-white text-sm font-bold leading-normal">Full Name</label>
                    <div class="relative group">
                        <input
                            class="form-input flex w-full min-w-0 resize-none overflow-hidden rounded-lg text-[var(--color-surface-dark)] bg-white dark:bg-[#2a2a22] dark:text-white border border-[var(--color-border-light)] dark:border-[#444] focus:outline-0 focus:ring-1 focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)] h-12 px-4 text-base font-normal leading-normal transition-all duration-200 placeholder:text-[#8c8b5f] dark:placeholder:text-[#666] @error('name') border-red-500 @enderror"
                            placeholder="e.g. Jane Doe" type="text" name="name" value="{{ old('name') }}" required
                            autofocus autocomplete="name" />
                        <span class="material-symbols-outlined absolute right-4 top-3 text-[#8c8b5f]">person</span>
                    </div>
                    @error('name')
                    <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Username -->
                <div class="flex flex-col gap-2">
                    <label class="text-[var(--color-surface-dark)] dark:text-white text-sm font-bold leading-normal">Username</label>
                    <div class="relative group">
                        <input
                            class="form-input flex w-full min-w-0 resize-none overflow-hidden rounded-lg text-[var(--color-surface-dark)] bg-white dark:bg-[#2a2a22] dark:text-white border border-[var(--color-border-light)] dark:border-[#444] focus:outline-0 focus:ring-1 focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)] h-12 px-4 text-base font-normal leading-normal transition-all duration-200 placeholder:text-[#8c8b5f] dark:placeholder:text-[#666] @error('username') border-red-500 @enderror"
                            placeholder="e.g. janedoe" type="text" name="username" value="{{ old('username') }}" required
                            autocomplete="username" />
                        <span class="material-symbols-outlined absolute right-4 top-3 text-[#8c8b5f]">badge</span>
                    </div>
                    @error('username')
                    <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Email -->
                <div class="flex flex-col gap-2">
                    <label class="text-[var(--color-surface-dark)] dark:text-white text-sm font-bold leading-normal">Email</label>
                    <div class="relative group">
                        <input
                            class="form-input flex w-full min-w-0 resize-none overflow-hidden rounded-lg text-[var(--color-surface-dark)] bg-white dark:bg-[#2a2a22] dark:text-white border border-[var(--color-border-light)] dark:border-[#444] focus:outline-0 focus:ring-1 focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)] h-12 px-4 text-base font-normal leading-normal transition-all duration-200 placeholder:text-[#8c8b5f] dark:placeholder:text-[#666] @error('email') border-red-500 @enderror"
                            placeholder="e.g. jane@example.com" type="email" name="email" value="{{ old('email') }}"
                            required autocomplete="email" />
                        <span class="material-symbols-outlined absolute right-4 top-3 text-[#8c8b5f]">mail</span>
                    </div>
                    @error('email')
                    <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Phone Number & Country Row -->
                <div class="flex flex-col sm:flex-row gap-5">
                    <!-- Phone Number -->
                    <div class="flex flex-col gap-2 flex-1">
                        <label class="text-[var(--color-surface-dark)] dark:text-white text-sm font-bold leading-normal">Phone Number</label>
                        <div class="relative group">
                            <input
                                class="form-input flex w-full min-w-0 resize-none overflow-hidden rounded-lg text-[var(--color-surface-dark)] bg-white dark:bg-[#2a2a22] dark:text-white border border-[var(--color-border-light)] dark:border-[#444] focus:outline-0 focus:ring-1 focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)] h-12 px-4 text-base font-normal leading-normal transition-all duration-200 placeholder:text-[#8c8b5f] dark:placeholder:text-[#666] @error('phone_number') border-red-500 @enderror"
                                placeholder="+62 812 3456 7890" type="text" name="phone_number" value="{{ old('phone_number') }}" required
                                autocomplete="tel" />
                            <span class="material-symbols-outlined absolute right-4 top-3 text-[#8c8b5f]">phone</span>
                        </div>
                        @error('phone_number')
                        <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- Country -->
                    <div class="flex flex-col gap-2 flex-1">
                        <label class="text-[var(--color-surface-dark)] dark:text-white text-sm font-bold leading-normal">Country</label>
                        <div class="relative group">
                            <input
                                class="form-input flex w-full min-w-0 resize-none overflow-hidden rounded-lg text-[var(--color-surface-dark)] bg-white dark:bg-[#2a2a22] dark:text-white border border-[var(--color-border-light)] dark:border-[#444] focus:outline-0 focus:ring-1 focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)] h-12 px-4 text-base font-normal leading-normal transition-all duration-200 placeholder:text-[#8c8b5f] dark:placeholder:text-[#666] @error('country') border-red-500 @enderror"
                                placeholder="e.g. Indonesia" type="text" name="country" value="{{ old('country') }}" required
                                autocomplete="country" />
                            <span class="material-symbols-outlined absolute right-4 top-3 text-[#8c8b5f]">public</span>
                        </div>
                        @error('country')
                        <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <!-- Password Row -->
                <div class="flex flex-col sm:flex-row gap-5">
                    <!-- Password -->
                    <div class="flex flex-col gap-2 flex-1">
                        <label class="text-[var(--color-surface-dark)] dark:text-white text-sm font-bold leading-normal">Password</label>
                        <div class="relative group" x-data="{ show: false }">
                            <input
                                class="form-input flex w-full min-w-0 resize-none overflow-hidden rounded-lg text-[var(--color-surface-dark)] bg-white dark:bg-[#2a2a22] dark:text-white border border-[var(--color-border-light)] dark:border-[#444] focus:outline-0 focus:ring-1 focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)] h-12 px-4 pr-12 text-base font-normal leading-normal transition-all duration-200 placeholder:text-[#8c8b5f] dark:placeholder:text-[#666] @error('password') border-red-500 @enderror"
                                placeholder="Min 8 characters" :type="show ? 'text' : 'password'" name="password" required
                                autocomplete="new-password" />
                            <button @click="show = !show"
                                class="absolute right-0 top-0 h-full px-4 text-[#8c8b5f] hover:text-[var(--color-primary)] transition-colors focus:outline-none"
                                type="button">
                                <span class="material-symbols-outlined text-[20px]"
                                    x-text="show ? 'visibility' : 'visibility_off'">visibility_off</span>
                            </button>
                        </div>
                        @error('password')
                        <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- Confirm Password -->
                    <div class="flex flex-col gap-2 flex-1">
                        <label class="text-[var(--color-surface-dark)] dark:text-white text-sm font-bold leading-normal">Confirm
                            Password</label>
                        <div class="relative group" x-data="{ show: false }">
                            <input
                                class="form-input flex w-full min-w-0 resize-none overflow-hidden rounded-lg text-[var(--color-surface-dark)] bg-white dark:bg-[#2a2a22] dark:text-white border border-[var(--color-border-light)] dark:border-[#444] focus:outline-0 focus:ring-1 focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)] h-12 px-4 pr-12 text-base font-normal leading-normal transition-all duration-200 placeholder:text-[#8c8b5f] dark:placeholder:text-[#666]"
                                placeholder="Re-enter password" :type="show ? 'text' : 'password'" name="password_confirmation" required
                                autocomplete="new-password" />
                            <button @click="show = !show"
                                class="absolute right-0 top-0 h-full px-4 text-[#8c8b5f] hover:text-[var(--color-primary)] transition-colors focus:outline-none"
                                type="button">
                                <span class="material-symbols-outlined text-[20px]"
                                    x-text="show ? 'visibility' : 'visibility_off'">visibility_off</span>
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Terms Checkbox -->
                <div class="flex items-start gap-3 mt-2">
                    <input
                        class="mt-1 h-4 w-4 rounded border-gray-300 text-[var(--color-primary)] focus:ring-[var(--color-primary)] bg-white dark:bg-[#2a2a22] dark:border-[#444]"
                        id="terms" type="checkbox" required />
                    <label class="text-sm text-[#8c8b5f] dark:text-[#a3a285]" for="terms">
                        I agree to the <a
                            class="text-[var(--color-surface-dark)] dark:text-white font-bold underline decoration-[var(--color-primary)] decoration-2 underline-offset-2"
                            href="#">Terms of Service</a> and <a
                            class="text-[var(--color-surface-dark)] dark:text-white font-bold underline decoration-[var(--color-primary)] decoration-2 underline-offset-2"
                            href="#">Privacy Policy</a>.
                    </label>
                </div>
                <!-- Submit Button -->
                <button
                    class="mt-4 flex w-full cursor-pointer items-center justify-center overflow-hidden rounded-lg h-12 px-5 bg-[var(--color-primary)] hover:bg-[#e0dd05] text-[var(--color-surface-dark)] text-base font-bold leading-normal tracking-[0.015em] transition-colors duration-200 shadow-md"
                    type="submit">
                    <span class="truncate">Create Account</span>
                    <span class="material-symbols-outlined ml-2 text-xl">arrow_forward</span>
                </button>
            </form>
            <!-- Footer Link -->
            <div class="text-center mt-4">
                <p class="text-sm text-[#8c8b5f] dark:text-[#a3a285]">
                    Already have an account?
                    <a class="text-[var(--color-surface-dark)] dark:text-white font-bold hover:text-[var(--color-primary)] transition-colors"
                        href="{{ route('login') }}">Log in here</a>
                </p>
            </div>
        </div>
    </div>
</body>

</html>