<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 flex flex-col gap-6">
        <!-- Package Information -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2 uppercase tracking-tight">
                <span class="material-symbols-outlined text-primary">info</span>
                Package Information
            </h2>
            <div class="space-y-6">
                <div>
                    <label class="block text-xs font-black text-gray-400 mb-2 uppercase tracking-[0.2em]" for="tour-name">Tour Name</label>
                    <input wire:model="name"
                        class="w-full px-4 py-3 bg-gray-50 border-none focus:ring-2 focus:ring-primary/20 rounded-xl text-sm text-gray-900 font-bold placeholder-gray-400 transition-all outline-none @error('name') ring-2 ring-red-500 @enderror"
                        id="tour-name" placeholder="e.g. Bali Digital Nomad Retreat" type="text" />
                    @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-black text-gray-400 mb-2 uppercase tracking-[0.2em]" for="destination">Location</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">location_on</span>
                            <select wire:model="location"
                                class="w-full pl-10 pr-4 py-3 bg-gray-50 border-none focus:ring-2 focus:ring-primary/20 rounded-xl text-sm text-gray-900 font-bold transition-all outline-none cursor-pointer appearance-none @error('location') ring-2 ring-red-500 @enderror"
                                id="destination">
                                <option value="">Select Location...</option>
                                @foreach($destinations as $destination)
                                    <option value="{{ $destination->name }}">{{ $destination->name }}</option>
                                @endforeach
                            </select>
                           
                        </div>
                        @error('location') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-black text-gray-400 mb-2 uppercase tracking-[0.2em]" for="tour-type">Tour Type</label>
                        <select wire:model="type"
                            class="w-full px-4 py-3 bg-gray-50 border-none focus:ring-2 focus:ring-primary/20 rounded-xl text-sm text-gray-900 font-bold transition-all outline-none cursor-pointer appearance-none @error('type') ring-2 ring-red-500 @enderror">
                            <option value="">Select Type...</option>
                            <option value="Adventure">Adventure</option>
                            <option value="Relaxation">Relaxation</option>
                            <option value="Cultural">Cultural</option>
                            <option value="Digital Nomad">Digital Nomad</option>
                            <option value="Wildlife">Wildlife</option>
                        </select>
                        @error('type') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-black text-gray-400 mb-2 uppercase tracking-[0.2em]" for="description">Detailed Description</label>
                    <textarea wire:model="description"
                        class="w-full px-4 py-3 bg-gray-50 border-none focus:ring-2 focus:ring-primary/20 rounded-xl text-sm text-gray-900 font-medium placeholder-gray-400 transition-all outline-none min-h-[160px] resize-none @error('description') ring-2 ring-red-500 @enderror"
                        id="description"
                        placeholder="Describe the experience, itinerary highlights, and what makes this tour unique..."></textarea>
                    @error('description') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <!-- Itinerary -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2 uppercase tracking-tight">
                    <span class="material-symbols-outlined text-primary">route</span>
                    Itinerary Highlights
                </h2>
                <button wire:click="addItineraryDay"
                    class="text-[10px] font-black uppercase text-primary hover:text-white transition-all bg-nomad-black px-4 py-2 rounded-xl active:scale-95 shadow-lg shadow-black/10">
                    + Add Day
                </button>
            </div>
            <div class="space-y-4">
                @foreach($itinerary as $index => $day)
                    <div wire:key="day-{{ $index }}"
                        class="flex gap-4 p-5 rounded-2xl border border-gray-50 bg-gray-50/50 hover:bg-white hover:border-primary/20 hover:shadow-xl transition-all group">
                        <div class="flex flex-col items-center gap-1">
                            <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Day</span>
                            <span class="text-2xl font-black text-gray-900 tracking-tighter">{{ $day['day'] }}</span>
                        </div>
                        <div class="flex-1">
                            <input wire:model="itinerary.{{ $index }}.title"
                                class="w-full bg-transparent border-none p-0 text-sm font-black text-gray-900 focus:ring-0 placeholder-gray-400 mb-1 uppercase tracking-tight"
                                placeholder="Title of the day (e.g. Arrival in Bali)" type="text" />
                            <textarea wire:model="itinerary.{{ $index }}.description"
                                class="w-full bg-transparent border-none p-0 text-[11px] text-gray-500 font-medium focus:ring-0 placeholder-gray-400 resize-none"
                                placeholder="Brief description of activities..." rows="2"></textarea>
                        </div>
                        <button wire:click="removeItineraryDay({{ $index }})" 
                            class="text-gray-300 hover:text-red-500 transition-colors self-start">
                            <span class="material-symbols-outlined text-[20px]">delete</span>
                        </button>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Logistics & Pricing -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2 uppercase tracking-tight">
                <span class="material-symbols-outlined text-primary">schedule</span>
                Logistics & Pricing
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-black text-gray-400 mb-2 uppercase tracking-[0.2em]" for="duration">Duration</label>
                    <input wire:model="duration"
                        class="w-full px-4 py-3 bg-gray-50 border-none focus:ring-2 focus:ring-primary/20 rounded-xl text-sm text-gray-900 font-bold placeholder-gray-400 transition-all outline-none @error('duration') ring-2 ring-red-500 @enderror"
                        id="duration" placeholder="e.g. 3D2N" type="text" />
                    @error('duration') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-black text-gray-400 mb-2 uppercase tracking-[0.2em]" for="group-size">Max Group Size</label>
                    <input wire:model="max_group_size"
                        class="w-full px-4 py-3 bg-gray-50 border-none focus:ring-2 focus:ring-primary/20 rounded-xl text-sm text-gray-900 font-bold placeholder-gray-400 transition-all outline-none @error('max_group_size') ring-2 ring-red-500 @enderror"
                        id="group-size" placeholder="e.g. 12" type="number" />
                    @error('max_group_size') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-black text-gray-400 mb-2 uppercase tracking-[0.2em]" for="price">Price (IDR)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-black"></span>
                        <input wire:model="price"
                            class="w-full pl-8 pr-4 py-3 bg-gray-50 border-none focus:ring-2 focus:ring-primary/20 rounded-xl text-sm text-gray-900 font-black placeholder-gray-400 transition-all outline-none @error('price') ring-2 ring-red-500 @enderror"
                            id="price" placeholder="0.00" type="number" />
                    </div>
                    @error('price') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-black text-gray-400 mb-2 uppercase tracking-[0.2em]">Status</label>
                    <div class="flex items-center gap-6 mt-3">
                        <label class="relative flex items-center gap-2 cursor-pointer group">
                            <input wire:model="status" value="draft" type="radio" name="status" class="sr-only peer" />
                            <div class="w-5 h-5 rounded-full border-2 border-gray-200 flex items-center justify-center peer-checked:border-primary peer-checked:bg-primary transition-all shadow-sm">
                                <div class="w-2 h-2 rounded-full bg-white opacity-0 peer-checked:opacity-100"></div>
                            </div>
                            <span class="text-sm font-bold text-gray-500 peer-checked:text-gray-900 uppercase tracking-widest transition-colors">Draft</span>
                        </label>
                        <label class="relative flex items-center gap-2 cursor-pointer group">
                            <input wire:model="status" value="active" type="radio" name="status" class="sr-only peer" />
                            <div class="w-5 h-5 rounded-full border-2 border-gray-200 flex items-center justify-center peer-checked:border-primary peer-checked:bg-primary transition-all shadow-sm">
                                <div class="w-2 h-2 rounded-full bg-white opacity-0 peer-checked:opacity-100"></div>
                            </div>
                            <span class="text-sm font-bold text-gray-500 peer-checked:text-gray-900 uppercase tracking-widest transition-colors">Active</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Sidebar -->
    <div class="flex flex-col gap-6">
        <!-- Actions -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <button wire:click="save" wire:loading.attr="disabled"
                class="w-full h-12 px-6 bg-primary hover:bg-[#e6e205] text-gray-900 font-bold text-sm uppercase tracking-wide rounded-lg shadow-sm hover:shadow-md transition-all flex items-center justify-center gap-2 group disabled:opacity-50">
                <span wire:loading.remove class="material-symbols-outlined group-hover:scale-110 transition-transform">save</span>
                <span wire:loading class="material-symbols-outlined animate-spin">refresh</span>
                <span wire:loading.remove>{{ $packageId ? 'Update' : 'Save' }} Tour Package</span>
                <span wire:loading>Saving...</span>
            </button>
            <a href="{{ route('admin.packages') }}"
                class="mt-4 w-full h-12 px-6 bg-white hover:bg-gray-50 text-gray-900 border border-gray-300 font-bold text-sm uppercase tracking-wide rounded-lg transition-all flex items-center justify-center">
                Cancel
            </a>
        </div>

        <!-- Cover Image -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2 uppercase tracking-tight">
                <span class="material-symbols-outlined text-primary">image</span>
                Cover Image
            </h2>
            <div class="w-full">
                @if ($new_cover_image)
                    <div class="mb-4 relative rounded-2xl overflow-hidden aspect-video">
                        <img src="{{ $new_cover_image->temporaryUrl() }}" class="w-full h-full object-cover">
                    </div>
                @elseif ($cover_image)
                    <div class="mb-4 relative rounded-2xl overflow-hidden aspect-video">
                        <img src="{{ Storage::url($cover_image) }}" class="w-full h-full object-cover">
                    </div>
                @endif

                <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-100 rounded-2xl cursor-pointer bg-gray-50/50 hover:bg-white hover:border-primary hover:shadow-xl transition-all group overflow-hidden relative">
                    <div class="flex flex-col items-center justify-center pt-5 pb-6 text-center px-4 relative z-10">
                        <div class="h-8 w-8 rounded-xl bg-white shadow-sm flex items-center justify-center mb-2 group-hover:scale-110 group-hover:bg-primary transition-all">
                            <span class="material-symbols-outlined text-gray-300 group-hover:text-gray-900 transition-colors text-lg">cloud_upload</span>
                        </div>
                        <p class="mb-1 text-[10px] font-black uppercase tracking-widest text-gray-400">Click to upload</p>
                    </div>
                    <input wire:model="new_cover_image" type="file" class="hidden" accept="image/*" />
                </label>
                @error('new_cover_image') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Key Facilities -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2 uppercase tracking-tight">
                <span class="material-symbols-outlined text-primary">stars</span>
                Key Facilities
            </h2>
            <div class="grid grid-cols-2 gap-3">
                @php
                    $availableFacilities = [
                        ['id' => 'wifi', 'icon' => 'wifi', 'label' => 'WiFi'],
                        ['id' => 'desk', 'icon' => 'desk', 'label' => 'Workspace'],
                        ['id' => 'meals', 'icon' => 'restaurant', 'label' => 'Meals'],
                        ['id' => 'transport', 'icon' => 'directions_bus', 'label' => 'Transport'],
                        ['id' => 'hiking', 'icon' => 'hiking', 'label' => 'Hiking'],
                        ['id' => 'guide', 'icon' => 'face', 'label' => 'Guide'],
                        ['id' => 'hotel', 'icon' => 'hotel', 'label' => 'Hotel'],
                        ['id' => 'translation', 'icon' => 'translate', 'label' => 'Translation'],
                    ];
                @endphp

                @foreach($availableFacilities as $facility)
                    <div wire:key="facility-{{ $facility['id'] }}" wire:click="toggleFacility('{{ $facility['id'] }}')"
                         class="flex items-center gap-3 p-3 rounded-xl border cursor-pointer transition-all hover:bg-white active:scale-95 select-none
                         {{ in_array($facility['id'], $facilities) ? 'border-primary bg-primary/10 shadow-sm' : 'border-gray-50 bg-gray-50/50' }}">
                        <span class="material-symbols-outlined text-[20px] {{ in_array($facility['id'], $facilities) ? 'text-primary' : 'text-gray-300' }} transition-colors">
                            {{ $facility['icon'] }}
                        </span>
                        <span class="text-[10px] font-black {{ in_array($facility['id'], $facilities) ? 'text-gray-900' : 'text-gray-400' }} uppercase tracking-widest transition-colors">
                            {{ $facility['label'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
        
        <!-- Promotional Label -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
             <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2 uppercase tracking-tight">
                <span class="material-symbols-outlined text-primary">label</span>
                Promo Label
            </h2>
            <select wire:model="promotional_label" class="w-full px-4 py-3 bg-gray-50 border-none focus:ring-2 focus:ring-primary/20 rounded-xl text-sm text-gray-900 font-bold transition-all outline-none cursor-pointer appearance-none">
                <option value="">No Label</option>
                @foreach($available_labels as $label)
                    <option value="{{ $label }}">{{ $label }}</option>
                @endforeach
                <!-- Fallback defaults if list is empty or for common options -->
                @if(!in_array('Best Seller', $available_labels)) <option value="Best Seller">Best Seller</option> @endif
                @if(!in_array('Popular', $available_labels)) <option value="Popular">Popular</option> @endif
                @if(!in_array('New Arrival', $available_labels)) <option value="New Arrival">New Arrival</option> @endif
            </select>
        </div>
    </div>
</div>
