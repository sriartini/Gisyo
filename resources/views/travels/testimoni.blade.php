@extends('layout-travels.layout')

@section('content')
    <main
        class="flex-grow w-full max-w-[1440px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-0 lg:gap-12 px-0 lg:px-12 py-0 lg:py-12 pt-10 mt-10">
        <!-- Left Column: Branding & Context -->
        <div
            class="lg:col-span-5 flex flex-col gap-8 bg-white lg:bg-transparent p-8 lg:p-0 border-b lg:border-none border-dark/10 sticky top-24 self-start">
            <div class="flex flex-col gap-4">
                <div class="w-12 h-1 bg-primary mb-2"></div>
                <h1 class="text-5xl lg:text-7xl font-black leading-[0.9] tracking-tighter text-dark dark:text-white">
                    SHARE<br />YOUR<br />JOURNEY
                </h1>
                <p class="text-gray-500 dark:text-gray-400 text-lg lg:text-xl font-medium leading-relaxed max-w-md mt-4">
                    Your stories help us guide future nomads to the perfect destination. Tell us what moved you.
                </p>
            </div>
            <div class="relative overflow-hidden rounded-xl aspect-[4/5] w-full hidden lg:block group">
                <img alt="Hiker standing on a rocky outcrop overlooking a vast canyon landscape"
                    class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700 ease-in-out"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuAI3rtbeKWYzKbh3gILz63SCvfFigvrJc5_UAyTMufFs0NHQkogmGiHP79ZQvryzINx4YjvwBMaxR9fgH-XqCFSG6eCUN66HCRReCPWBqliXpd-lgPKyCHCnBXjrROtrnAd8t51y8VhLBMyfZATomKmiojg0oZMtZedNs3gKo-MFflbj-cbbEpedyZpUfp7teRFQOvr4YXJURmzQMtOSZN1655A9NuyreFQ2fHeSeaud0j58kLEevAJqSuv7BEddaaIMC6D_b1hZcw" />
                <div
                    class="absolute bottom-4 left-4 bg-primary px-3 py-1 text-xs font-bold uppercase tracking-widest text-dark">
                    Community
                </div>
            </div>
        </div>
        <!-- Right Column: Form -->
        <livewire:travels.testimonial-form />
    </main>
@endsection
