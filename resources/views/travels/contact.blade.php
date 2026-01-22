@extends('layout-travels.layout')

@section('content')
<main class="grow flex flex-col pt-24">
    <section class="w-full px-6 py-16 lg:px-20 bg-gray-50 border-b border-black/5">
        <div class="max-w-4xl mx-auto text-center">
            <h1 class="text-4xl md:text-5xl font-black text-dark-black uppercase tracking-tight mb-4">Contact Us</h1>
            <p class="text-gray-500 text-lg">We'd love to hear from you. Get in touch with our team.</p>
        </div>
    </section>

    <section class="w-full px-6 py-20 lg:px-20 bg-white">
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-16">
            <!-- Contact Info -->
            <div>
                <h3 class="text-2xl font-black text-dark-black mb-6">Get in Touch</h3>
                <p class="text-gray-600 mb-8 leading-relaxed">
                    Have questions about a destination? Need help planning your itinerary? Our team of travel experts is
                    ready to assist you.
                </p>

                <div class="space-y-6">
                    <div class="flex items-start gap-4">
                        <div class="bg-primary/20 p-3 rounded-full text-dark-black">
                            <span class="material-symbols-outlined">location_on</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-dark-black">Our Office</h4>
                            <p class="text-gray-500">123 Travel Lane, Bali, Indonesia</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="bg-primary/20 p-3 rounded-full text-dark-black">
                            <span class="material-symbols-outlined">mail</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-dark-black">Email Us</h4>
                            <p class="text-gray-500">hello@gisyotravel.com</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="bg-primary/20 p-3 rounded-full text-dark-black">
                            <span class="material-symbols-outlined">call</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-dark-black">Call Us</h4>
                            <p class="text-gray-500">+62 858 4792 9082</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm">
                <form class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-dark-black mb-2">First Name</label>
                            <input type="text"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
                                placeholder="John">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-dark-black mb-2">Last Name</label>
                            <input type="text"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
                                placeholder="Doe">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-dark-black mb-2">Email Address</label>
                        <input type="email"
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
                            placeholder="john@example.com">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-dark-black mb-2">Message</label>
                        <textarea rows="4"
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
                            placeholder="How can we help you?"></textarea>
                    </div>

                    <button type="submit"
                        class="w-full bg-dark text-white font-bold py-4 rounded-lg hover:bg-primary hover:text-dark-black transition-colors">
                        Send Message
                    </button>
                </form>
            </div>
        </div>
    </section>
</main>
@endsection