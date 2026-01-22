<div class="px-8 py-8 w-full mx-auto flex flex-col gap-8 pb-20">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="flex flex-col gap-2 max-w-2xl">
            <h1 class="text-4xl font-black text-gray-900 tracking-tight uppercase">
                {{ $destinationId ? 'Edit Destination' : 'Add New Destination' }}
            </h1>
            <p class="text-gray-500 text-base">
                {{ $destinationId ? 'Update destination details and settings.' : 'Create a new travel package. Fill in the details below.' }}
            </p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.destinations') }}"
                class="h-12 px-6 bg-white border border-gray-300 text-gray-900 font-bold text-sm uppercase tracking-wide rounded-lg hover:bg-gray-50 transition-all flex items-center gap-2">
                Cancel
            </a>
            <button wire:click="save" wire:loading.attr="disabled"
                class="h-12 px-6 bg-primary hover:bg-[#e6e205] text-gray-900 font-bold text-sm uppercase tracking-wide rounded-lg shadow-sm hover:shadow-[0_0_20px_rgba(249,245,6,0.3)] transition-all flex items-center gap-2 group disabled:opacity-50">
                <span class="material-symbols-outlined group-hover:scale-110 transition-transform" wire:loading.remove>save</span>
                <span class="material-symbols-outlined animate-spin" wire:loading>sync</span>
                Save Destination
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
                    <span class="material-symbols-outlined text-primary">info</span>
                    Basic Information
                </h2>
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">
                            Destination Name <span class="text-red-500">*</span>
                        </label>
                        <input wire:model="name"
                            class="w-full bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-primary/20 text-gray-900 p-3 font-bold"
                            placeholder="e.g. Kyoto Cherry Blossom Tour" type="text" />
                        @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">
                            Tagline (Short Description)
                        </label>
                        <input wire:model="tagline"
                            class="w-full bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-primary/20 text-gray-900 p-3 font-bold"
                            placeholder="e.g. Experience the ancient capital in spring" type="text" />
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">
                                Country <span class="text-red-500">*</span>
                            </label>
                            <input wire:model="country"
                                class="w-full bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-primary/20 text-gray-900 p-3 font-bold"
                                placeholder="e.g. Japan" type="text" />
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">
                                City / Region
                            </label>
                            <input wire:model="region"
                                class="w-full bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-primary/20 text-gray-900 p-3 font-bold"
                                placeholder="e.g. Kyoto" type="text" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">description</span>
                    Description
                </h2>
                <div class="border border-gray-100 rounded-2xl overflow-hidden bg-gray-50">
                    <textarea wire:model="description"
                        class="w-full p-4 bg-transparent border-none focus:ring-0 text-gray-900 min-h-[200px] font-medium"
                        placeholder="Write a detailed description of the tour package here..."></textarea>
                </div>
            </div>

            <!-- Itinerary -->

        </div>

        <!-- Right Sidebar -->
        <div class="flex flex-col gap-6">
            <!-- Status & Availability -->
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                <h2 class="text-lg font-bold text-gray-900 mb-6 uppercase tracking-tight">Status</h2>
                <div class="flex flex-col gap-6">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 mb-2 uppercase tracking-[0.2em]">Availability</label>
                        <select wire:model="status"
                            class="w-full bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-primary/20 text-gray-900 p-3 font-bold appearance-none cursor-pointer">
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                            <option value="hidden">Hidden</option>
                            <option value="archived">Archived</option>
                        </select>
                    </div>
                    <div class="pt-6 border-t border-gray-50">
                        <label class="relative flex items-center justify-between cursor-pointer group">
                            <div class="flex flex-col">
                                <span class="text-sm font-black text-gray-900">Featured Package</span>
                                <span class="text-[10px] text-gray-400 font-bold uppercase">Show on Hero Section</span>
                            </div>
                            <div class="relative">
                                <input wire:model="is_featured" class="peer sr-only" type="checkbox" />
                                <div class="w-11 h-6 bg-gray-100 rounded-full peer peer-checked:bg-primary transition-colors"></div>
                                <div class="absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition-transform peer-checked:translate-x-5 shadow-sm"></div>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Pricing & Capacity -->
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                <h2 class="text-lg font-bold text-gray-900 mb-6 uppercase tracking-tight">Details</h2>
                <div class="space-y-6">

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 mb-2 uppercase tracking-tight">Duration (Days)</label>
                            <input wire:model="duration_days"
                                class="w-full bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-primary/20 text-gray-900 p-3 font-bold"
                                placeholder="7" type="number" />
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 mb-2 uppercase tracking-tight">Max Group Size</label>
                            <input wire:model="max_group_size"
                                class="w-full bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-primary/20 text-gray-900 p-3 font-bold"
                                placeholder="12" type="number" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gallery -->
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2 uppercase tracking-tight">
                    <span class="material-symbols-outlined text-primary">perm_media</span>
                    Gallery
                </h2>
                
                <!-- Cover Image -->
                <div class="mb-6">
                     <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2">Main Cover Image</p>
                    <div class="relative group">
                         @if ($new_cover_image)
                            <img src="{{ $new_cover_image->temporaryUrl() }}" class="w-full h-32 object-cover rounded-xl" />
                         @elseif ($cover_image)
                            <img src="{{ asset('storage/'.$cover_image) }}" class="w-full h-32 object-cover rounded-xl" />
                         @else
                            <div class="w-full h-32 bg-gray-100 rounded-xl flex items-center justify-center text-gray-400 text-xs font-bold uppercase">No Cover</div>
                         @endif
                         
                         <label class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center cursor-pointer rounded-xl">
                             <span class="text-white text-xs font-bold uppercase">Change</span>
                             <input type="file" wire:model="new_cover_image" class="hidden" accept="image/*">
                         </label>
                    </div>
                </div>

                <!-- Gallery Upload -->
                <div class="border-2 border-dashed border-gray-100 rounded-2xl p-8 flex flex-col items-center justify-center text-center cursor-pointer hover:bg-gray-50 hover:border-primary transition-all group relative">
                    <input type="file" wire:model="new_gallery_images" multiple class="absolute inset-0 opacity-0 cursor-pointer" accept="image/*" />
                    <span class="material-symbols-outlined text-4xl text-gray-300 group-hover:text-primary mb-3 transition-colors">cloud_upload</span>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">
                        <span class="text-gray-900">Click to upload</span><br>multiple gallery images
                    </p>
                </div>
                
                <!-- Existing Gallery -->
                 @if (!empty($gallery_images))
                    <div class="mt-4 grid grid-cols-3 gap-2">
                        @foreach ($gallery_images as $img)
                            <div class="h-16 rounded-lg bg-cover bg-center" style="background-image: url('{{ asset('storage/'.$img) }}')"></div>
                        @endforeach
                    </div>
                 @endif
            </div>

            <!-- Tags -->
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                <h2 class="text-lg font-bold text-gray-900 mb-6 uppercase tracking-tight">Facility Tags</h2>
                <div class="flex flex-wrap gap-2">
                    @php $availableTags = ['WiFi', 'Meals', 'Transport', 'Guide', 'Hotel', 'Insurance']; @endphp
                    @foreach($availableTags as $tag)
                        <button wire:click="toggleFacility('{{ $tag }}')"
                            class="inline-flex items-center px-4 py-2 rounded-xl border text-[10px] font-black uppercase tracking-widest cursor-pointer transition-all select-none
                            {{ in_array($tag, $facilities) ? 'border-primary bg-primary text-nomad-black' : 'border-gray-100 bg-gray-50 text-gray-400 hover:border-primary' }}">
                            {{ $tag }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
