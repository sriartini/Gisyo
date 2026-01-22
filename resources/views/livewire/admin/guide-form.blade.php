<div class="px-8 py-8 w-full mx-auto flex flex-col gap-8 pb-20">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="flex flex-col gap-2 max-w-2xl">
            <h1 class="text-4xl font-black text-gray-900 tracking-tight uppercase">
                {{ $guideId ? 'Edit Guide' : 'Add New Guide' }}
            </h1>
            <p class="text-gray-500 text-base">
                {{ $guideId ? 'Update guide profile and information.' : 'Register a new tour guide. Fill in the details below.' }}
            </p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.guides') }}"
                class="h-12 px-6 bg-white border border-gray-300 text-gray-900 font-bold text-sm uppercase tracking-wide rounded-lg hover:bg-gray-50 transition-all flex items-center gap-2">
                Cancel
            </a>
            <button wire:click="save" wire:loading.attr="disabled"
                class="h-12 px-6 bg-primary hover:bg-[#e6e205] text-gray-900 font-bold text-sm uppercase tracking-wide rounded-lg shadow-sm hover:shadow-[0_0_20px_rgba(249,245,6,0.3)] transition-all flex items-center gap-2 group disabled:opacity-50">
                <span class="material-symbols-outlined group-hover:scale-110 transition-transform"
                    wire:loading.remove>save</span>
                <span class="material-symbols-outlined animate-spin" wire:loading>sync</span>
                Save Guide
            </button>
        </div>
    </div>

    <!-- Validation Errors -->
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 p-4 rounded-xl text-sm font-bold">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 flex flex-col gap-6">
            <!-- Basic Info -->
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">person</span>
                    Basic Information
                </h2>
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">
                            Full Name <span class="text-red-500">*</span>
                        </label>
                        <input wire:model="name"
                            class="w-full bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-primary/20 text-gray-900 p-3 font-bold"
                            placeholder="e.g. John Doe" type="text" />
                        @error('name')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">
                                Email <span class="text-red-500">*</span>
                            </label>
                            <input wire:model="email"
                                class="w-full bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-primary/20 text-gray-900 p-3 font-bold"
                                placeholder="e.g. john@example.com" type="email" />
                            @error('email')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">
                                Phone Number
                            </label>
                            <input wire:model="phone"
                                class="w-full bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-primary/20 text-gray-900 p-3 font-bold"
                                placeholder="e.g. +62 812 3456 7890" type="text" />
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">
                            Specialization
                        </label>
                        <input wire:model="specialization"
                            class="w-full bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-primary/20 text-gray-900 p-3 font-bold"
                            placeholder="e.g. Mountain Trekking, Cultural Tours" type="text" />
                    </div>
                </div>
            </div>

            <!-- Bio -->
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">description</span>
                    Biography
                </h2>
                <div class="border border-gray-100 rounded-2xl overflow-hidden bg-gray-50">
                    <textarea wire:model="bio"
                        class="w-full p-4 bg-transparent border-none focus:ring-0 text-gray-900 min-h-[200px] font-medium"
                        placeholder="Write a brief bio about this guide..."></textarea>
                </div>
            </div>

            <!-- Languages -->
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">translate</span>
                    Languages Spoken
                </h2>
                <div class="flex flex-wrap gap-3">
                    @foreach ($availableLanguages as $language)
                        <button type="button" wire:click="toggleLanguage('{{ $language }}')"
                            class="px-4 py-2 rounded-lg font-bold text-sm transition-all {{ in_array($language, $languages) ? 'bg-primary text-black' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                            {{ $language }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Right Sidebar -->
        <div class="lg:col-span-1 flex flex-col gap-6">
            <!-- Photo Upload -->
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">photo_camera</span>
                    Profile Photo
                </h2>

                <div
                    class="relative group w-full h-64 rounded-xl overflow-hidden border-2 border-dashed border-gray-200 hover:border-primary transition-all bg-gray-50 flex flex-col items-center justify-center text-center cursor-pointer hover:bg-white">

                    {{-- Preview --}}
                    @if ($new_photo)
                        <img src="{{ $new_photo->temporaryUrl() }}"
                            class="absolute inset-0 w-full h-full object-cover z-10" />
                    @elseif ($photo)
                        <img src="{{ asset('storage/' . $photo) }}"
                            class="absolute inset-0 w-full h-full object-cover z-10" />
                    @else
                        {{-- Empty State Content --}}
                        <span
                            class="material-symbols-outlined text-4xl text-gray-300 group-hover:text-primary mb-2 transition-colors z-0">cloud_upload</span>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wide z-0 px-4">
                            <span class="text-gray-900 border-b-2 border-primary/50">Click to upload</span> or drag and
                            drop<br>
                            <span class="font-medium text-[10px] normal-case mt-1 block">SVG, PNG, JPG or GIF (max.
                                2MB)</span>
                        </p>
                    @endif

                    {{-- Overlay for Change --}}
                    @if ($new_photo || $photo)
                        <div
                            class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity z-20 flex items-center justify-center backdrop-blur-sm">
                            <span
                                class="text-white font-bold uppercase tracking-wider text-sm flex items-center gap-2 bg-white/20 px-4 py-2 rounded-full border border-white/30 backdrop-blur-md">
                                <span class="material-symbols-outlined">edit</span> Change Photo
                            </span>
                        </div>
                    @endif

                    {{-- Input --}}
                    <input type="file" wire:model="new_photo" accept="image/*"
                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-30" />

                    {{-- Loading State --}}
                    <div wire:loading wire:target="new_photo"
                        class="absolute inset-0 bg-white/80 z-40 flex items-center justify-center">
                        <span class="material-symbols-outlined animate-spin text-primary text-4xl">sync</span>
                    </div>
                </div>
            </div>

            <!-- Additional Info -->
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">info</span>
                    Additional Info
                </h2>
                <div class="flex flex-col gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">
                            Experience (Years)
                        </label>
                        <input wire:model="experience_years"
                            class="w-full bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-primary/20 text-gray-900 p-3 font-bold"
                            placeholder="e.g. 5" type="number" min="0" />
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">
                            Rating (0-5)
                        </label>
                        <input wire:model="rating"
                            class="w-full bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-primary/20 text-gray-900 p-3 font-bold"
                            placeholder="e.g. 4.5" type="number" min="0" max="5" step="0.1" />
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">
                            Status <span class="text-red-500">*</span>
                        </label>
                        <select wire:model="status"
                            class="w-full bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-primary/20 text-gray-900 p-3 font-bold">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
