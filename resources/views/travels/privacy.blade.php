@extends('layout-travels.layout')

@section('content')
<main class="grow flex flex-col pt-24">
    <section class="w-full px-6 py-16 lg:px-20 bg-gray-50 border-b border-black/5">
        <div class="max-w-4xl mx-auto text-center">
            <h1 class="text-4xl md:text-5xl font-black text-dark-black uppercase tracking-tight mb-4">Privacy Policy</h1>
            <p class="text-gray-500 text-lg">At GISYO TRAVEL, we value your privacy and are committed to protecting your
                personal data. This Privacy Policy explains how we collect, use, store, and protect your information
                when you visit or use our website and services.</p>
            <p class="text-gray-500 text-lg">By using our website, you agree to the collection and use of information in
                accordance with this policy.</p>
            <p>update on : 18 Januari 2026</p>
        </div>
    </section>

    <div class="max-w-4xl mx-auto space-y-12">
        <!-- Section 1 -->
        <div
            class="bg-white rounded-2xl border border-gray-100 p-8 shadow-sm hover:shadow-md transition-shadow duration-300 mt-12">
            <div class="flex items-start gap-4 mb-6">
                <div
                    class="shrink-0 size-10 rounded-full bg-primary/20 flex items-center justify-center text-dark-black font-black">
                    1</div>
                <h2 class="text-2xl font-black text-dark-black uppercase tracking-tight pt-1">Information We Collect
                </h2>
            </div>
            <p class="text-gray-600 mb-6">We may collect the following types of information:</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <h3 class="font-bold text-dark-black mb-3 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">person</span>
                        Personal Information
                    </h3>
                    <ul class="space-y-2">
                        <li class="flex items-center gap-2 text-gray-600 text-sm">
                            <span class="size-1.5 rounded-full bg-gray-300"></span> Full name
                        </li>
                        <li class="flex items-center gap-2 text-gray-600 text-sm">
                            <span class="size-1.5 rounded-full bg-gray-300"></span> Email address
                        </li>
                        <li class="flex items-center gap-2 text-gray-600 text-sm">
                            <span class="size-1.5 rounded-full bg-gray-300"></span> Phone number (WhatsApp)
                        </li>
                        <li class="flex items-center gap-2 text-gray-600 text-sm">
                            <span class="size-1.5 rounded-full bg-gray-300"></span> Travel preferences
                        </li>
                        <li class="flex items-center gap-2 text-gray-600 text-sm">
                            <span class="size-1.5 rounded-full bg-gray-300"></span> Booking and payment details
                        </li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-bold text-dark-black mb-3 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">devices</span>
                        Non-Personal Information
                    </h3>
                    <ul class="space-y-2">
                        <li class="flex items-center gap-2 text-gray-600 text-sm">
                            <span class="size-1.5 rounded-full bg-gray-300"></span> IP address
                        </li>
                        <li class="flex items-center gap-2 text-gray-600 text-sm">
                            <span class="size-1.5 rounded-full bg-gray-300"></span> Browser type
                        </li>
                        <li class="flex items-center gap-2 text-gray-600 text-sm">
                            <span class="size-1.5 rounded-full bg-gray-300"></span> Device information
                        </li>
                        <li class="flex items-center gap-2 text-gray-600 text-sm">
                            <span class="size-1.5 rounded-full bg-gray-300"></span> Pages visited info
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Section 2 -->
        <div
            class="bg-white rounded-2xl border border-gray-100 p-8 shadow-sm hover:shadow-md transition-shadow duration-300">
            <div class="flex items-start gap-4 mb-6">
                <div
                    class="shrink-0 size-10 rounded-full bg-primary/20 flex items-center justify-center text-dark-black font-black">
                    2</div>
                <h2 class="text-2xl font-black text-dark-black uppercase tracking-tight pt-1">How We Use Your
                    Information</h2>
            </div>
            <p class="text-gray-600 mb-4">We use the collected information to:</p>
            <ul class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <li class="flex items-center gap-3 text-gray-700 bg-gray-50 p-3 rounded-lg border border-gray-100">
                    <span class="material-symbols-outlined text-primary text-sm">check_circle</span>
                    <span class="text-sm font-bold">Process bookings and payments</span>
                </li>
                <li class="flex items-center gap-3 text-gray-700 bg-gray-50 p-3 rounded-lg border border-gray-100">
                    <span class="material-symbols-outlined text-primary text-sm">check_circle</span>
                    <span class="text-sm font-bold">Communicate regarding services</span>
                </li>
                <li class="flex items-center gap-3 text-gray-700 bg-gray-50 p-3 rounded-lg border border-gray-100">
                    <span class="material-symbols-outlined text-primary text-sm">check_circle</span>
                    <span class="text-sm font-bold">Provide customer support</span>
                </li>
                <li class="flex items-center gap-3 text-gray-700 bg-gray-50 p-3 rounded-lg border border-gray-100">
                    <span class="material-symbols-outlined text-primary text-sm">check_circle</span>
                    <span class="text-sm font-bold">Improve website and services</span>
                </li>
            </ul>
            <p class="text-sm text-gray-500 italic mt-4 pl-2 border-l-2 border-primary">We may send promotional offers,
                but only with your explicit consent.</p>
        </div>

        <!-- Section 3 -->
        <div
            class="bg-white rounded-2xl border border-gray-100 p-8 shadow-sm hover:shadow-md transition-shadow duration-300">
            <div class="flex items-start gap-4 mb-6">
                <div
                    class="shrink-0 size-10 rounded-full bg-primary/20 flex items-center justify-center text-dark-black font-black">
                    3</div>
                <h2 class="text-2xl font-black text-dark-black uppercase tracking-tight pt-1">Data Sharing & Disclosure
                </h2>
            </div>
            <div class="bg-green-50 p-4 rounded-xl border border-green-100 mb-6 flex items-start gap-3">
                <span class="material-symbols-outlined text-green-600 mt-0.5">verified_user</span>
                <p class="text-green-800 text-sm font-bold pt-1">GISYO TRAVEL does not sell or rent your personal data.
                </p>
            </div>
            <p class="text-gray-600 mb-4">We may share your information only with:</p>
            <ul class="space-y-3 mb-6">
                <li class="flex items-start gap-3 text-gray-600">
                    <span class="material-symbols-outlined text-gray-400 mt-0.5 text-sm">arrow_forward</span>
                    <span>Trusted tour partners and guides for service delivery</span>
                </li>
                <li class="flex items-start gap-3 text-gray-600">
                    <span class="material-symbols-outlined text-gray-400 mt-0.5 text-sm">arrow_forward</span>
                    <span>Payment service providers</span>
                </li>
                <li class="flex items-start gap-3 text-gray-600">
                    <span class="material-symbols-outlined text-gray-400 mt-0.5 text-sm">arrow_forward</span>
                    <span>Legal authorities if required by law</span>
                </li>
            </ul>
            <p class="text-xs text-gray-500">All third parties are required to protect your information and use it only
                for authorized purposes.</p>
        </div>

        <!-- Section 4 & 5 Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Section 4 -->
            <div
                class="bg-white rounded-2xl border border-gray-100 p-8 shadow-sm hover:shadow-md transition-shadow duration-300 flex flex-col">
                <div class="flex items-start gap-4 mb-6">
                    <div
                        class="shrink-0 size-10 rounded-full bg-primary/20 flex items-center justify-center text-dark-black font-black">
                        4</div>
                    <h2 class="text-xl font-black text-dark-black uppercase tracking-tight pt-1">Data Security</h2>
                </div>
                <p class="text-gray-600 text-sm leading-relaxed mb-4">We implement appropriate technical and
                    organizational measures to protect your personal data against unauthorized access, loss, or misuse.
                </p>
                <div class="mt-auto bg-orange-50 p-4 rounded-xl border border-orange-100">
                    <p class="text-xs text-orange-800 leading-relaxed"><strong class="block mb-1">Note:</strong> No
                        online transmission or storage system is 100% secure, and we cannot guarantee absolute security.
                    </p>
                </div>
            </div>

            <!-- Section 5 -->
            <div
                class="bg-white rounded-2xl border border-gray-100 p-8 shadow-sm hover:shadow-md transition-shadow duration-300 flex flex-col">
                <div class="flex items-start gap-4 mb-6">
                    <div
                        class="shrink-0 size-10 rounded-full bg-primary/20 flex items-center justify-center text-dark-black font-black">
                        5</div>
                    <h2 class="text-xl font-black text-dark-black uppercase tracking-tight pt-1">Cookies</h2>
                </div>
                <p class="text-gray-600 text-sm mb-4">Our website may use cookies to:</p>
                <ul class="space-y-2 mb-4">
                    <li class="flex items-center gap-2 text-gray-700 text-sm font-medium">
                        <span class="size-1.5 rounded-full bg-primary shrink-0"></span> Improve user experience
                    </li>
                    <li class="flex items-center gap-2 text-gray-700 text-sm font-medium">
                        <span class="size-1.5 rounded-full bg-primary shrink-0"></span> Analyze website traffic
                    </li>
                    <li class="flex items-center gap-2 text-gray-700 text-sm font-medium">
                        <span class="size-1.5 rounded-full bg-primary shrink-0"></span> Remember user preferences
                    </li>
                </ul>
                <p class="text-xs text-gray-400 mt-auto">You may disable cookies through your browser settings, but some
                    features may not function properly.</p>
            </div>
        </div>

        <!-- Section 6 & 7 Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Section 6 -->
            <div
                class="bg-white rounded-2xl border border-gray-100 p-8 shadow-sm hover:shadow-md transition-shadow duration-300">
                <div class="flex items-start gap-4 mb-6">
                    <div
                        class="shrink-0 size-10 rounded-full bg-primary/20 flex items-center justify-center text-dark-black font-black">
                        6</div>
                    <h2 class="text-xl font-black text-dark-black uppercase tracking-tight pt-1">Data Retention</h2>
                </div>
                <p class="text-gray-600 text-sm mb-4">We retain your personal information only for as long as necessary
                    to:</p>
                <ul class="space-y-2">
                    <li class="flex items-center gap-2 text-gray-700 text-sm">
                        <span class="material-symbols-outlined text-primary text-base">history</span>
                        Fulfill policy purposes
                    </li>
                    <li class="flex items-center gap-2 text-gray-700 text-sm">
                        <span class="material-symbols-outlined text-primary text-base">gavel</span>
                        Comply with legal requirements
                    </li>
                </ul>
            </div>

            <!-- Section 7 -->
            <div
                class="bg-white rounded-2xl border border-gray-100 p-8 shadow-sm hover:shadow-md transition-shadow duration-300">
                <div class="flex items-start gap-4 mb-6">
                    <div
                        class="shrink-0 size-10 rounded-full bg-primary/20 flex items-center justify-center text-dark-black font-black">
                        7</div>
                    <h2 class="text-xl font-black text-dark-black uppercase tracking-tight pt-1">Your Rights</h2>
                </div>
                <ul class="space-y-2 mb-4">
                    <li class="flex items-center gap-2 text-gray-700 text-sm font-medium">
                        <span class="material-symbols-outlined text-gray-400 text-base">arrow_right</span> Access your
                        personal data
                    </li>
                    <li class="flex items-center gap-2 text-gray-700 text-sm font-medium">
                        <span class="material-symbols-outlined text-gray-400 text-base">arrow_right</span> Request
                        correction or deletion
                    </li>
                    <li class="flex items-center gap-2 text-gray-700 text-sm font-medium">
                        <span class="material-symbols-outlined text-gray-400 text-base">arrow_right</span> Withdraw
                        consent
                    </li>
                    <li class="flex items-center gap-2 text-gray-700 text-sm font-medium">
                        <span class="material-symbols-outlined text-gray-400 text-base">arrow_right</span> Opt out of
                        marketing
                    </li>
                </ul>
                <p class="text-xs text-gray-500">To exercise these rights, please contact us.</p>
            </div>
        </div>

        <!-- Remaining Sections -->
        <div class="space-y-8 pl-4 border-l-2 border-gray-100">
            <div>
                <h3 class="text-lg font-black text-dark-black uppercase tracking-tight mb-2">8. Third-Party Links</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Our website may contain links to third-party websites.
                    GISYO TRAVEL is not responsible for the privacy practices or content of those websites.</p>
            </div>
            <div>
                <h3 class="text-lg font-black text-dark-black uppercase tracking-tight mb-2">9. Changes to This Privacy
                    Policy</h3>
                <p class="text-gray-600 text-sm leading-relaxed">GISYO TRAVEL reserves the right to update or modify this
                    Privacy Policy at any time. Changes will be effective immediately upon posting. We encourage you to
                    review this page periodically.</p>
            </div>
        </div>

        <!-- Contact -->
        <div class="bg-dark text-white rounded-3xl p-8 md:p-12 text-center relative overflow-hidden mb-12">
            <div class="absolute inset-0 bg-primary/10"></div>
            <div class="relative z-10">
                <h2 class="text-3xl font-black uppercase tracking-tight mb-6">10. Contact Us</h2>
                <p class="text-gray-400 mb-8">If you have any questions or concerns about this Privacy Policy or how we
                    handle your data, please contact us:</p>
               <div class="bg-dark text-white rounded-3xl p-8 md:p-12 text-center relative overflow-hidden">
                <div class="absolute inset-0 bg-primary/10"></div>
                <div class="relative z-10">
                    <h2 class="text-3xl font-black uppercase tracking-tight mb-6">Questions?</h2>
                    <div class="flex flex-col md:flex-row justify-center gap-6">
                        <a href="mailto:your@email.com"
                            class="flex items-center justify-center gap-3 bg-white/10 hover:bg-white/20 backdrop-blur-sm px-6 py-4 rounded-xl transition-all group">
                            <span
                                class="material-symbols-outlined text-primary group-hover:scale-110 transition-transform">mail</span>
                            <div class="text-left">
                                <p class="text-xs text-gray-400 uppercase font-bold">Email Us</p>
                                <p class="font-bold">Admin@gisyo.com</p>
                            </div>
                        </a>
                        <a href="https://wa.me/6285847929082?text=Halo%20Admin%2C%20Saya%20ingin%20mengetahui%20lebih%20lanjut%20tentang%20GISYO%20Travel"
                            class="flex items-center justify-center gap-3 bg-white/10 hover:bg-white/20 backdrop-blur-sm px-6 py-4 rounded-xl transition-all group" target="blank">
                            <span
                                class="material-symbols-outlined text-primary group-hover:scale-110 transition-transform">call</span>
                            <div class="text-left">
                                
                                <p class="text-xs text-gray-400 uppercase font-bold">WhatsApp</p>
                                <p class="font-bold">+6285847929082</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </div>
</main>
@endsection