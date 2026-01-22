@extends('layout-travels.layout')

@section('content')
<main class="grow flex flex-col pt-24">
    <section class="w-full px-6 py-16 lg:px-20 bg-gray-50 border-b border-black/5">
        <div class="max-w-3xl mx-auto text-center">
            <h1 class="text-4xl md:text-5xl font-black text-dark-black uppercase tracking-tight mb-4">Help Center</h1>
            <p class="text-gray-500 text-lg">Find answers to your questions about your next journey.</p>
        </div>
    </section>

    <section class="w-full px-6 py-20 lg:px-20 bg-white">
        <div class="max-w-4xl mx-auto space-y-12">
            <!-- FAQ Header -->
            <div class="flex flex-col md:flex-row gap-6 justify-between items-end border-b border-gray-100 pb-8">
                <div>
                    <h2 class="text-2xl font-black text-dark-black uppercase tracking-tight mb-2">Frequently Asked
                        Questions</h2>
                    <p class="text-gray-500">Common questions about booking, payments, and cancellations.</p>
                </div>
                {{-- Optional: If search functionality is added later --}}
                {{-- <div class="relative w-full md:w-64">
                        <input type="text" placeholder="Search articles..." class="w-full bg-gray-50 border-none rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-primary/50">
                        <span class="material-symbols-outlined absolute right-3 top-2.5 text-gray-400 text-lg">search</span>
                    </div> --}}
            </div>

            <!-- FAQ List -->
            <div class="space-y-4">
                <!-- FAQ Item 1 -->
                <div x-data="{ open: true }"
                    class="group bg-white border border-gray-100 rounded-2xl transition-all duration-300 hover:shadow-md hover:border-gray-200">
                    <button @click="open = !open" class="flex items-center justify-between w-full p-6 text-left">
                        <div class="flex items-center gap-4">
                            <span
                                class="size-10 rounded-full bg-primary/10 text-primary flex items-center justify-center group-hover:bg-primary group-hover:text-dark-black transition-colors duration-300">
                                <span class="material-symbols-outlined text-xl">airplane_ticket</span>
                            </span>
                            <span class="text-lg font-bold text-dark-black">How do I book a trip?</span>
                        </div>
                        <span
                            class="material-symbols-outlined text-gray-400 transition-transform duration-300 group-hover:text-primary"
                            :class="open ? 'rotate-180 text-primary' : ''">expand_more</span>
                    </button>
                    <div x-show="open" x-collapse class="px-6 pb-6 pt-0 pl-18">
                        <p class="text-gray-600 leading-relaxed border-l-2 border-gray-100 pl-4 py-1">
                            Booking is easy! Simply browse our destinations or tours, select your preferred package,
                            choose your dates, and click the "Book Now" button. Follow the prompts to complete your
                            payment and secure your spot.
                        </p>
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div x-data="{ open: false }"
                    class="group bg-white border border-gray-100 rounded-2xl transition-all duration-300 hover:shadow-md hover:border-gray-200">
                    <button @click="open = !open" class="flex items-center justify-between w-full p-6 text-left">
                        <div class="flex items-center gap-4">
                            <span
                                class="size-10 rounded-full bg-primary/10 text-primary flex items-center justify-center group-hover:bg-primary group-hover:text-dark-black transition-colors duration-300">
                                <span class="material-symbols-outlined text-xl">payments</span>
                            </span>
                            <span class="text-lg font-bold text-dark-black">What payment methods do you accept?</span>
                        </div>
                        <span
                            class="material-symbols-outlined text-gray-400 transition-transform duration-300 group-hover:text-primary"
                            :class="open ? 'rotate-180 text-primary' : ''">expand_more</span>
                    </button>
                    <div x-show="open" x-collapse class="px-6 pb-6 pt-0 pl-18">
                        <p class="text-gray-600 leading-relaxed border-l-2 border-gray-100 pl-4 py-1">
                            We accept major credit cards (Visa, Mastercard, American Express), PayPal, and bank
                            transfers. All transactions are secured with industry-standard encryption.
                        </p>
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div x-data="{ open: false }"
                    class="group bg-white border border-gray-100 rounded-2xl transition-all duration-300 hover:shadow-md hover:border-gray-200">
                    <button @click="open = !open" class="flex items-center justify-between w-full p-6 text-left">
                        <div class="flex items-center gap-4">
                            <span
                                class="size-10 rounded-full bg-primary/10 text-primary flex items-center justify-center group-hover:bg-primary group-hover:text-dark-black transition-colors duration-300">
                                <span class="material-symbols-outlined text-xl">event_busy</span>
                            </span>
                            <span class="text-lg font-bold text-dark-black">Can I cancel my booking?</span>
                        </div>
                        <span
                            class="material-symbols-outlined text-gray-400 transition-transform duration-300 group-hover:text-primary"
                            :class="open ? 'rotate-180 text-primary' : ''">expand_more</span>
                    </button>
                    <div x-show="open" x-collapse class="px-6 pb-6 pt-0 pl-18">
                        <p class="text-gray-600 leading-relaxed border-l-2 border-gray-100 pl-4 py-1">
                            Yes, cancellations are possible subject to our cancellation policy. Generally, cancellations
                            made 30 days prior to departure are fully refundable. Please check the specific terms of
                            your package for details.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Support Banner -->
            <div class="mt-12 bg-dark text-white rounded-3xl p-8 md:p-12 text-center relative overflow-hidden">
                <div class="absolute inset-0 bg-primary/10"></div>
                <!-- Decorative circles -->
                <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 rounded-full bg-white/5 blur-3xl"></div>
                <div class="absolute bottom-0 left-0 -ml-16 -mb-16 w-64 h-64 rounded-full bg-primary/20 blur-3xl"></div>

                <div class="relative z-10 flex flex-col items-center">
                    <div
                        class="size-16 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center mb-6 text-primary">
                        <span class="material-symbols-outlined text-3xl">support_agent</span>
                    </div>
                    <h3 class="text-3xl font-black text-white uppercase tracking-tight mb-4">Still have questions?</h3>
                    <p class="text-gray-400 mb-8 max-w-lg text-lg">Can't find the answer you're looking for? Our
                        friendly support team is here to help you 24/7.</p>

                    <div class="flex flex-col sm:flex-row gap-4 w-full justify-center">
                        <a href="{{ route('travels.contact') }}"
                            class="inline-flex items-center justify-center gap-2 bg-white  text-black font-bold py-4 px-8 rounded-xl hover:bg-white hover:text-primary hover:border-primary hover:border hover:scale-105 transition-all duration-300 shadow-lg shadow-primary/20">
                            Contact Support
                        </a>
                        <a href="https://wa.me/6285847929082?"
                            class="inline-flex items-center justify-center gap-2 bg-[#25D366] text-white font-bold py-4 px-8 rounded-xl hover:bg-[#128C7E] hover:scale-105 transition-all duration-300 shadow-lg cursor-pointer">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" class="w-6 h-6 filter brightness-0 invert" alt="WhatsApp">
                            WhatsApp Support
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection