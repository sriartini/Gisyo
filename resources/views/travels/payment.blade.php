@extends('layout-travels.layout')

@section('content')
    <main class="pt-24 pb-20 min-h-screen">
        <div class="max-w-7xl mx-auto px-6">
            <div class="mb-12 border-b border-border-light pb-8">
                <a class="inline-flex items-center gap-2 text-text-muted hover:text-black transition-colors mb-6 text-sm font-bold group"
                    href="{{ route('travels.itinerary', $tour->slug) }}">
                    <span
                        class="material-symbols-outlined text-[18px] group-hover:-translate-x-1 transition-transform">arrow_back</span>
                    Back to Tour Details
                </a>
                <h1 class="text-4xl md:text-5xl font-black tracking-tight text-text-main uppercase mb-4">Confirm Booking
                </h1>
                <p class="text-text-muted text-lg max-w-2xl">You're just a few steps away from your adventure in <span
                        class="text-black font-bold">{{ $tour->location }}</span>.
                    Please review your details and secure your spot.</p>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-[1fr_400px] gap-12 items-start" x-data="{
                basePrice: {{ $tour->price }},
                additionalTravelers: [],
                get guestCount() {
                    return 1 + this.additionalTravelers.length;
                },
                get subtotal() {
                    return this.basePrice * this.guestCount;
                },
                get tax() {
                    return this.subtotal * 0.05;
                },
                get total() {
                    return this.subtotal + this.tax;
                },
                addTraveler() {
                    this.additionalTravelers.push({
                        id: Date.now(),
                        name: '',
                        dob: '',
                        diet: ''
                    });
                },
                removeTraveler(index) {
                    this.additionalTravelers.splice(index, 1);
                },
                formatPrice(value) {
                    return new Intl.NumberFormat('id-ID').format(value);
                }
            }">
                <div class="space-y-10">
                    @guest
                        <div
                            class="bg-surface-light border border-border-light rounded-xl p-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                            <div class="flex items-center gap-4 text-center sm:text-left">
                                <div
                                    class="size-12 rounded-full bg-white border border-gray-200 flex items-center justify-center flex-shrink-0 shadow-sm">
                                    <span class="material-symbols-outlined text-black">person</span>
                                </div>
                                <div>
                                    <h3 class="font-bold text-black text-lg">Already have an account?</h3>
                                    <p class="text-sm text-text-muted">Log in to pre-fill your details and access member
                                        pricing.</p>
                                </div>
                            </div>
                            <a href="{{ route('login') }}"
                                class="text-black font-bold border border-black px-6 py-2 rounded-lg hover:bg-black hover:text-white transition-colors whitespace-nowrap">Log
                                In</a>
                        </div>
                    @endguest
                    <form id="payment-form" action="{{ route('travels.payment.store', $tour->slug) }}" method="POST"
                        class="space-y-10">
                        @csrf
                        <section>
                            <h2 class="text-2xl font-bold mb-6 flex items-center gap-3">
                                <span
                                    class="flex items-center justify-center size-8 bg-black text-white rounded-full text-sm font-bold">1</span>
                                Contact Details
                            </h2>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="text-xs font-bold uppercase tracking-wider text-text-muted">First
                                        Name</label>
                                    <input
                                        class="w-full bg-white border border-border-light rounded-lg p-3 text-black placeholder:text-gray-400 focus:ring-1 focus:ring-black focus:border-black transition-shadow"
                                        placeholder="Jane" type="text"
                                        value="{{ Auth::check() ? explode(' ', Auth::user()->name)[0] : '' }}" />
                                </div>
                                <div class="space-y-2">
                                    <label class="text-xs font-bold uppercase tracking-wider text-text-muted">Last
                                        Name</label>
                                    <input
                                        class="w-full bg-white border border-border-light rounded-lg p-3 text-black placeholder:text-gray-400 focus:ring-1 focus:ring-black focus:border-black transition-shadow"
                                        placeholder="Doe" type="text"
                                        value="{{ Auth::check() ? explode(' ', Auth::user()->name, 2)[1] ?? '' : '' }}" />
                                </div>
                                <div class="space-y-2 md:col-span-2">
                                    <label class="text-xs font-bold uppercase tracking-wider text-text-muted">Email
                                        Address</label>
                                    <input
                                        class="w-full bg-white border border-border-light rounded-lg p-3 text-black placeholder:text-gray-400 focus:ring-1 focus:ring-black focus:border-black transition-shadow"
                                        placeholder="jane@example.com" type="email"
                                        value="{{ Auth::check() ? Auth::user()->email : '' }}" />
                                    <p class="text-xs text-text-muted mt-1">We'll send your booking confirmation here.</p>
                                </div>
                                <div class="space-y-2">
                                    <label class="text-xs font-bold uppercase tracking-wider text-text-muted">Phone
                                        Number</label>
                                    <input
                                        class="w-full bg-white border border-border-light rounded-lg p-3 text-black placeholder:text-gray-400 focus:ring-1 focus:ring-black focus:border-black transition-shadow"
                                        placeholder="+1 (555) 000-0000" type="tel"
                                        value="{{ Auth::check() ? Auth::user()->phone_number : '' }}" />
                                </div>
                                <div class="space-y-2">
                                    <label class="text-xs font-bold uppercase tracking-wider text-text-muted">Country of
                                        Residence</label>
                                    <div class="relative">
                                        <select
                                            class="w-full bg-white border border-border-light rounded-lg p-3 appearance-none focus:ring-1 focus:ring-black focus:border-black cursor-pointer transition-shadow">
                                            @php
                                                $selectedCountry = Auth::check() ? Auth::user()->country : '';
                                                $countries = [
                                                    'United States',
                                                    'Canada',
                                                    'United Kingdom',
                                                    'Australia',
                                                    'Germany',
                                                ];
                                                if ($selectedCountry && !in_array($selectedCountry, $countries)) {
                                                    $countries[] = $selectedCountry;
                                                }
                                            @endphp
                                            @foreach ($countries as $country)
                                                <option {{ $selectedCountry == $country ? 'selected' : '' }}>
                                                    {{ $country }}</option>
                                            @endforeach
                                        </select>
                                        <div class="absolute right-3 top-3 pointer-events-none text-text-muted">
                                            <span class="material-symbols-outlined">expand_more</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="pt-10 border-t border-border-light">
                            <h2 class="text-2xl font-bold mb-6 flex items-center gap-3">
                                <span
                                    class="flex items-center justify-center size-8 bg-black text-white rounded-full text-sm font-bold">2</span>
                                Traveler Information
                            </h2>
                            <div class="space-y-6">
                                <div
                                    class="p-5 border border-border-light rounded-lg bg-surface-light flex flex-col md:flex-row md:items-center justify-between gap-4">
                                    <div>
                                        <div class="flex items-center gap-3 mb-1">
                                            <h4 class="font-bold text-sm uppercase tracking-wide text-black">Guest 1
                                                (Primary)</h4>
                                            <span
                                                class="bg-black text-white text-[10px] px-2 py-0.5 rounded font-bold uppercase">Adult</span>
                                        </div>
                                        <p class="text-sm text-text-muted">Details copied from contact section.</p>
                                    </div>
                                    <button
                                        class="text-sm font-bold text-text-muted hover:text-black underline decoration-2 underline-offset-4"
                                        type="button">Edit Details</button>
                                </div>

                                <template x-for="(traveler, index) in additionalTravelers" :key="traveler.id">
                                    <div class="p-6 border border-border-light rounded-lg bg-white shadow-sm">
                                        <div
                                            class="flex items-center justify-between mb-6 border-b border-border-light pb-4">
                                            <div class="flex items-center gap-3">
                                                <h4 class="font-bold text-sm uppercase tracking-wide text-black">Guest <span
                                                        x-text="index + 2"></span></h4>
                                                <span
                                                    class="bg-gray-200 text-gray-700 text-[10px] px-2 py-0.5 rounded font-bold uppercase">Adult</span>
                                            </div>
                                            <button
                                                class="text-red-500 hover:text-red-700 text-xs font-bold uppercase flex items-center gap-1 cursor-pointer"
                                                type="button" @click="removeTraveler(index)">
                                                <span class="material-symbols-outlined text-[16px] ">delete</span> Remove
                                            </button>
                                        </div>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div class="space-y-2">
                                                <label
                                                    class="text-xs font-bold uppercase tracking-wider text-text-muted">Full
                                                    Name</label>
                                                <input x-model="traveler.name"
                                                    class="w-full bg-white border border-border-light rounded-lg p-3 text-black focus:ring-1 focus:ring-black focus:border-black"
                                                    placeholder="Full legal name" type="text" />
                                            </div>
                                            <div class="space-y-2">
                                                <label
                                                    class="text-xs font-bold uppercase tracking-wider text-text-muted">Date
                                                    of Birth</label>
                                                <input x-model="traveler.dob"
                                                    class="w-full bg-white border border-border-light rounded-lg p-3 text-black focus:ring-1 focus:ring-black focus:border-black"
                                                    type="date" />
                                            </div>
                                            <div class="space-y-2 md:col-span-2">
                                                <label
                                                    class="text-xs font-bold uppercase tracking-wider text-text-muted">Dietary
                                                    Requirements (Optional)</label>
                                                <input x-model="traveler.diet"
                                                    class="w-full bg-white border border-border-light rounded-lg p-3 text-black focus:ring-1 focus:ring-black focus:border-black"
                                                    placeholder="e.g. Vegetarian, Gluten-free" type="text" />
                                            </div>
                                        </div>
                                    </div>
                                </template>

                                <button
                                    class="flex items-center gap-2 text-sm font-bold text-black hover:bg-surface-light px-4 py-2 rounded-lg transition-colors border border-dashed border-gray-300 w-full justify-center cursor-pointer"
                                    type="button" @click="addTraveler()">
                                    <span class="material-symbols-outlined text-[18px]">add</span>
                                    Add Another Traveler
                                </button>
                            </div>
                        </section>
                        

                        <section class="pt-10 border-t border-border-light">
                            <h2 class="text-2xl font-bold mb-6 flex items-center gap-3">
                                <span
                                    class="flex items-center justify-center size-8 bg-black text-white rounded-full text-sm font-bold">3</span>
                                Billing Address
                            </h2>
                            <div class="bg-white border border-border-light rounded-xl p-6 md:p-8 shadow-sm">
                                <div
                                    class="flex items-center gap-3 p-4 bg-surface-light border border-border-light rounded-lg">
                                    <input checked=""
                                        class="rounded border-gray-300 text-black focus:ring-black size-5 cursor-pointer"
                                        id="billing-same" type="checkbox" />
                                    <label class="text-sm font-medium text-text-main cursor-pointer select-none"
                                        for="billing-same">Same as contact information</label>
                                </div>
                            </div>

                            <div class="lg:hidden border-t border-border-light pt-8 mt-4">
                                <div class="flex justify-between items-baseline mb-4">
                                    <span class="text-sm font-bold text-text-muted uppercase tracking-wider">Total
                                        Due</span>
                                    <span class="text-3xl font-black text-black tracking-tight">IDR
                                        <span x-text="formatPrice(total)"></span></span>
                                </div>
                                <button
                                    class="w-full bg-primary hover:bg-[#e6e205] text-black font-bold text-lg py-4 rounded-lg shadow-[4px_4px_0_#18181b] hover:shadow-[2px_2px_0_#18181b] hover:translate-x-[2px] hover:translate-y-[2px] active:shadow-none active:translate-x-[4px] active:translate-y-[4px] transition-all uppercase tracking-wide flex items-center justify-center gap-2 group border-2 border-black"
                                    type="submit">
                                    Pay & Confirm Booking
                                    <span
                                        class="material-symbols-outlined group-hover:translate-x-1 transition-transform">arrow_forward</span>
                                </button>
                            </div>
                    </form>
                </div>
                <div class="lg:sticky lg:top-28">
                    <div
                        class="bg-white border border-border-light rounded-xl overflow-hidden shadow-xl ring-1 ring-black/5">
                        <div class="relative h-48">
                            <img class="w-full h-full object-cover" alt="{{ $tour->name }}"
                                src="{{ $tour->cover_image ? Storage::url($tour->cover_image) : asset('img/asset-foto/banner-dashboard.png') }}" />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                            <div class="absolute bottom-4 left-6 text-white">
                                <p class="text-[10px] font-bold uppercase tracking-widest mb-1 opacity-90 text-primary">
                                    {{ $tour->type }}</p>
                                <h3 class="text-2xl font-black leading-none uppercase tracking-tight">{{ $tour->name }}
                                </h3>
                            </div>
                        </div>
                        <div class="p-6 space-y-6">
                            <div class="space-y-4">
                                <div class="flex items-start gap-4">
                                    <div
                                        class="bg-surface-light p-2.5 rounded-lg border border-border-light text-black shadow-sm">
                                        <span class="material-symbols-outlined text-[20px]">calendar_today</span>
                                    </div>
                                    <div>
                                        <p class="text-[10px] text-text-muted uppercase tracking-widest font-bold mb-0.5">
                                            Dates</p>
                                        <p class="font-bold text-black text-sm">Oct 12 - Oct 26, 2023</p>
                                        <p class="text-xs text-text-muted font-medium">14 Days</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-4">
                                    <div
                                        class="bg-surface-light p-2.5 rounded-lg border border-border-light text-black shadow-sm">
                                        <span class="material-symbols-outlined text-[20px]">group</span>
                                    </div>
                                    <div>
                                        <p class="text-[10px] text-text-muted uppercase tracking-widest font-bold mb-0.5">
                                            Travelers</p>
                                        <p class="font-bold text-black text-sm"><span x-text="guestCount"></span> Guests
                                        </p>
                                        <p class="text-xs text-text-muted font-medium">Adults</p>
                                    </div>
                                </div>
                            </div>
                            <div class="border-t border-border-light border-dashed pt-5 space-y-3">
                                <div class="flex justify-between text-sm">
                                    <span class="text-text-muted">Expedition Price (x<span
                                            x-text="guestCount"></span>)</span>
                                    <span class="text-black font-bold">IDR <span
                                            x-text="formatPrice(subtotal)"></span></span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-text-muted">Taxes &amp; Fees (10%)</span>
                                    <span class="text-black font-bold">IDR <span x-text="formatPrice(tax)"></span></span>
                                </div>
                            </div>
                            <div class="border-t border-border-light pt-5">
                                <div class="flex justify-between items-baseline mb-1">
                                    <span class="text-sm font-bold text-text-muted uppercase tracking-wider">Total
                                        Due</span>
                                    <span class="text-3xl font-black text-black tracking-tight">IDR
                                        <span x-text="formatPrice(total)"></span></span>
                                </div>
                                <p class="text-xs text-text-muted text-right mb-6 font-medium">IDR, inclusive of all taxes
                                </p>
                                <button onclick="document.getElementById('payment-form').submit()"
                                    class="w-full bg-primary hover:bg-[#e6e205] text-black font-bold text-lg py-4 rounded-lg shadow-[4px_4px_0_#18181b] hover:shadow-[2px_2px_0_#18181b] hover:translate-x-[2px] hover:translate-y-[2px] active:shadow-none active:translate-x-[4px] active:translate-y-[4px] transition-all uppercase tracking-wide flex items-center justify-center gap-2 group border-2 border-black"
                                    type="button">
                                    Proceed to Payment
                                    <span
                                        class="material-symbols-outlined group-hover:translate-x-1 transition-transform">arrow_forward</span>
                                </button>
                            </div>
                            <div
                                class="flex items-center justify-center gap-2 text-[10px] font-bold text-text-muted mt-4 uppercase tracking-wider">
                                <span class="material-symbols-outlined text-[14px]">lock</span>
                                SSL Secure Checkout
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 bg-surface-medium border border-border-light rounded-xl p-6 flex gap-4 items-start">
                        <div class="size-10 rounded-full bg-black flex items-center justify-center flex-shrink-0">
                            <span class="material-symbols-outlined text-primary text-[20px]">support_agent</span>
                        </div>
                        <div>
                            <h5 class="font-bold text-black text-sm mb-1">Need help booking?</h5>
                            <p class="text-xs text-text-muted mb-2 leading-relaxed">Talk to an expert who has been on this
                                exact trip.</p>
                            <a class="text-black text-sm font-bold hover:underline decoration-2 underline-offset-2"
                                href="https://wa.me/6285847929082?" target="_blank">+62 858-4792-9082</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
