@extends('layout-travels.layout')

@section('content')
<main class="grow flex flex-col pt-24">
    <section class="w-full px-6 py-16 lg:px-20 bg-gray-50 border-b border-black/5">
        <div class="max-w-4xl mx-auto text-center">
            <h1 class="text-4xl md:text-5xl font-black text-dark-black uppercase tracking-tight mb-4">Terms of Service
            </h1>
            <p class="text-gray-500 text-lg mb-6">Welcome to GISYO TRAVEL. By accessing and using this website, you agree
                to comply with and be bound by the following Terms of Service. If you do not agree with any part of
                these terms, please do not use our website or services.</p>
            <p class="text-gray-500 text-lg">Last updated: January 2026</p>
        </div>
    </section>

    <section class="w-full px-6 py-20 lg:px-20 bg-white">
        <div class="max-w-4xl mx-auto space-y-12">
            <!-- Section 1 -->
            <div
                class="bg-white rounded-2xl border border-gray-100 p-8 shadow-sm hover:shadow-md transition-shadow duration-300">
                <div class="flex items-start gap-4 mb-6">
                    <div
                        class="shrink-0 size-10 rounded-full bg-primary/20 flex items-center justify-center text-dark-black font-black">
                        1</div>
                    <h2 class="text-2xl font-black text-dark-black uppercase tracking-tight pt-1">Services</h2>
                </div>
                <p class="text-gray-600 mb-4 leading-relaxed">GISYO TRAVEL provides travel-related services, including but
                    not limited to:</p>
                <ul class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-6">
                    <li class="flex items-center gap-2 text-gray-700 font-medium">
                        <span class="material-symbols-outlined text-primary text-sm">check_circle</span>
                        Tour and travel packages
                    </li>
                    <li class="flex items-center gap-2 text-gray-700 font-medium">
                        <span class="material-symbols-outlined text-primary text-sm">check_circle</span>
                        Tour guide services
                    </li>
                    <li class="flex items-center gap-2 text-gray-700 font-medium">
                        <span class="material-symbols-outlined text-primary text-sm">check_circle</span>
                        Travel planning
                    </li>
                    <li class="flex items-center gap-2 text-gray-700 font-medium">
                        <span class="material-symbols-outlined text-primary text-sm">check_circle</span>
                        Tourism content
                    </li>
                </ul>
                <p class="text-sm text-gray-500 italic border-l-2 border-primary pl-4">We reserve the right to modify,
                    suspend, or discontinue any part of our services at any time without prior notice.</p>
            </div>

            <!-- Section 2 -->
            <div
                class="bg-white rounded-2xl border border-gray-100 p-8 shadow-sm hover:shadow-md transition-shadow duration-300">
                <div class="flex items-start gap-4 mb-6">
                    <div
                        class="shrink-0 size-10 rounded-full bg-primary/20 flex items-center justify-center text-dark-black font-black">
                        2</div>
                    <h2 class="text-2xl font-black text-dark-black uppercase tracking-tight pt-1">Booking & Payment</h2>
                </div>
                <ul class="space-y-4">
                    <li class="flex items-start gap-3 text-gray-600 leading-relaxed">
                        <span class="material-symbols-outlined text-gray-400 mt-1">arrow_right</span>
                        <span>All bookings are made through our website, WhatsApp, or other official GISYO TRAVEL
                            communication channels.</span>
                    </li>
                    <li class="flex items-start gap-3 text-gray-600 leading-relaxed">
                        <span class="material-symbols-outlined text-gray-400 mt-1">arrow_right</span>
                        <span>Prices are subject to change depending on availability, season, and operational
                            conditions.</span>
                    </li>
                    <li class="flex items-start gap-3 text-gray-600 leading-relaxed">
                        <span class="material-symbols-outlined text-gray-400 mt-1">arrow_right</span>
                        <span>A booking is considered confirmed <strong class="text-dark-black">only after
                                payment</strong> has been received and verified.</span>
                    </li>
                    <li class="flex items-start gap-3 text-gray-600 leading-relaxed">
                        <span class="material-symbols-outlined text-gray-400 mt-1">arrow_right</span>
                        <span>We reserve the right to reject any booking if the provided information is
                            inaccurate.</span>
                    </li>
                </ul>
            </div>

            <!-- Section 3 -->
            <div
                class="bg-white rounded-2xl border border-gray-100 p-8 shadow-sm hover:shadow-md transition-shadow duration-300">
                <div class="flex items-start gap-4 mb-6">
                    <div
                        class="shrink-0 size-10 rounded-full bg-primary/20 flex items-center justify-center text-dark-black font-black">
                        3</div>
                    <h2 class="text-2xl font-black text-dark-black uppercase tracking-tight pt-1">Cancellation & Refund
                        Policy</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="col-span-1 md:col-span-2 space-y-4">
                        <p class="text-gray-600 leading-relaxed">Cancellation and refund policies will be communicated
                            clearly at the time of booking. Refunds, if applicable, will be processed using the original
                            payment method.</p>
                    </div>
                    <div class="bg-red-50 p-4 rounded-xl border border-red-100 col-span-1">
                        <h4 class="font-bold text-red-800 text-sm uppercase tracking-wide mb-2 flex items-center gap-2">
                            <span class="material-symbols-outlined text-base">warning</span> Disclaimer
                        </h4>
                        <p class="text-xs text-red-600 leading-relaxed">GISYO TRAVEL is not responsible for delays caused
                            by force majeure events, natural disasters, or government regulations.</p>
                    </div>
                </div>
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
                        <h2 class="text-xl font-black text-dark-black uppercase tracking-tight pt-1">User
                            Responsibilities</h2>
                    </div>
                    <p class="text-sm text-gray-500 mb-4">By using this website, you agree to:</p>
                    <ul class="space-y-3 mt-auto">
                        <li class="flex items-center gap-2 text-gray-700 text-sm font-medium">
                            <span class="size-1.5 rounded-full bg-primary shrink-0"></span> Provide accurate information
                        </li>
                        <li class="flex items-center gap-2 text-gray-700 text-sm font-medium">
                            <span class="size-1.5 rounded-full bg-primary shrink-0"></span> Use for lawful purposes only
                        </li>
                        <li class="flex items-center gap-2 text-gray-700 text-sm font-medium">
                            <span class="size-1.5 rounded-full bg-primary shrink-0"></span> No unauthorized content use
                        </li>
                    </ul>
                </div>

                <!-- Section 5 -->
                <div
                    class="bg-white rounded-2xl border border-gray-100 p-8 shadow-sm hover:shadow-md transition-shadow duration-300 flex flex-col">
                    <div class="flex items-start gap-4 mb-6">
                        <div
                            class="shrink-0 size-10 rounded-full bg-primary/20 flex items-center justify-center text-dark-black font-black">
                            5</div>
                        <h2 class="text-xl font-black text-dark-black uppercase tracking-tight pt-1">Intellectual
                            Property</h2>
                    </div>
                    <p class="text-gray-600 text-sm leading-relaxed mb-4">All content (text, images, logos) is the
                        property of GISYO TRAVEL or its partners and is protected by law.</p>
                    <div class="mt-auto bg-gray-50 px-4 py-3 rounded-lg border border-gray-200">
                        <p class="text-xs font-bold text-gray-500 uppercase text-center">Unauthorized use is strictly
                            prohibited</p>
                    </div>
                </div>
            </div>

            <!-- Section 6 -->
            <div
                class="bg-white rounded-2xl border border-gray-100 p-8 shadow-sm hover:shadow-md transition-shadow duration-300">
                <div class="flex items-start gap-4 mb-6">
                    <div
                        class="shrink-0 size-10 rounded-full bg-primary/20 flex items-center justify-center text-dark-black font-black">
                        6</div>
                    <h2 class="text-2xl font-black text-dark-black uppercase tracking-tight pt-1">Limitation of
                        Liability</h2>
                </div>
                <p class="text-gray-600 mb-6">GISYO TRAVEL shall not be held liable for:</p>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-gray-50 p-4 rounded-xl text-center">
                        <span class="material-symbols-outlined text-gray-400 mb-2">luggage</span>
                        <p class="text-sm font-bold text-gray-700">Loss of Belongings</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-xl text-center">
                        <span class="material-symbols-outlined text-gray-400 mb-2">schedule</span>
                        <p class="text-sm font-bold text-gray-700">Third-party Delays</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-xl text-center">
                        <span class="material-symbols-outlined text-gray-400 mb-2">event_busy</span>
                        <p class="text-sm font-bold text-gray-700">Unforeseen Schedule Changes</p>
                    </div>
                </div>
            </div>

            <!-- Remaining Sections -->
            <div class="space-y-8 pl-4 border-l-2 border-gray-100">
                <div>
                    <h3 class="text-lg font-black text-dark-black uppercase tracking-tight mb-2">7. Third-Party Links
                    </h3>
                    <p class="text-gray-600 text-sm leading-relaxed">This website may contain links to third-party
                        websites. GISYO TRAVEL has no control over and assumes no responsibility for content or practices.
                    </p>
                </div>
                <div>
                    <h3 class="text-lg font-black text-dark-black uppercase tracking-tight mb-2">8. Changes to These
                        Terms</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">We reserve the right to update these terms. Changes
                        become effective immediately upon posting. Continued use constitutes acceptance.</p>
                </div>
                <div>
                    <h3 class="text-lg font-black text-dark-black uppercase tracking-tight mb-2">9. Governing Law</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">These Terms of Service shall be governed by the
                        laws of the Republic of Indonesia.</p>
                </div>
            </div>

            <!-- Contact -->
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
    </section>
</main>
@endsection