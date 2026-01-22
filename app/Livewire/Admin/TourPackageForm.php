<?php

namespace App\Livewire\Admin;

use App\Models\TourPackage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;

class TourPackageForm extends Component
{
    use WithFileUploads;

    public $packageId;
    public $name;
    public $location;
    public $type;
    public $description;
    public $price;
    public $duration;
    public $max_group_size;
    public $status = 'draft';
    public $cover_image; // Existing image path
    public $new_cover_image; // Temporary file upload
    public $facilities = []; // Array of facility IDs
    public $promotional_label;
    public $available_labels = [];
    public $itinerary = [];

    protected $rules = [
        'name' => 'required|min:3',
        'location' => 'required',
        'type' => 'required',
        'description' => 'required|min:20',
        'price' => 'required|numeric|min:0',
        'duration' => 'required',
        'max_group_size' => 'required|integer|min:1',
        'status' => 'required|in:active,draft,archived',
        'new_cover_image' => 'nullable|image|max:5120', // 5MB Max
        'facilities' => 'nullable|array',
        'promotional_label' => 'nullable|string|max:50',
    ];

    public $destinations = [];

    public function mount($packageId = null)
    {
        $this->destinations = \App\Models\Destination::select('id', 'name')->get();

        if ($packageId) {
            $this->packageId = $packageId;
            $package = TourPackage::findOrFail($packageId);

            $this->name = $package->name;
            $this->location = $package->location;
            $this->type = $package->type;
            $this->description = $package->description;
            $this->price = $package->price;
            $this->duration = $package->duration;
            $this->max_group_size = $package->max_group_size;
            $this->status = $package->status;
            $this->cover_image = $package->cover_image;
            $this->facilities = $package->facilities ?? [];
            $this->promotional_label = $package->promotional_label;
            $this->itinerary = $package->itinerary ?? [['day' => 1, 'title' => '', 'description' => '']];
        } else {
            // Defaults for new package
            $this->facilities = [];
            $this->itinerary = [['day' => 1, 'title' => '', 'description' => '']];
        }

        // Fetch distinct existing promotional labels
        $this->available_labels = TourPackage::distinct()
            ->whereNotNull('promotional_label')
            ->where('promotional_label', '!=', '')
            ->orderBy('promotional_label')
            ->pluck('promotional_label')
            ->toArray();
    }

    public function addItineraryDay()
    {
        $this->itinerary[] = ['day' => count($this->itinerary) + 1, 'title' => '', 'description' => ''];
    }

    public function removeItineraryDay($index)
    {
        unset($this->itinerary[$index]);
        $this->itinerary = array_values($this->itinerary); // Re-index
    }

    public function save()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'slug' => Str::slug($this->name),
            'location' => $this->location,
            'type' => $this->type,
            'description' => $this->description,
            'price' => $this->price,
            'duration' => $this->duration,
            'max_group_size' => $this->max_group_size,
            'status' => $this->status,
            'facilities' => $this->facilities,
            'promotional_label' => $this->promotional_label,
            'itinerary' => $this->itinerary,
        ];

        // Handle Image Upload
        if ($this->new_cover_image) {
            $path = $this->new_cover_image->store('tour-packages/covers', 'public');
            $data['cover_image'] = $path;
        }

        if ($this->packageId) {
            TourPackage::where('id', $this->packageId)->update($data);
            session()->flash('message', 'Tour Package updated successfully.');
        } else {
            TourPackage::create($data);
            session()->flash('message', 'Tour Package created successfully.');
        }

        return redirect()->route('admin.packages');
    }

    public function toggleFacility($id)
    {
        if (in_array($id, $this->facilities)) {
            $this->facilities = array_diff($this->facilities, [$id]);
        } else {
            $this->facilities[] = $id;
        }
    }

    public function render()
    {
        return view('livewire.admin.tour-package-form');
    }
}
