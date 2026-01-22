<?php

namespace App\Livewire\Admin;

use Livewire\Component;

class DestinationForm extends Component
{
    use \Livewire\WithFileUploads;

    public $destinationId;
    public $name;
    public $tagline;
    public $country;
    public $region;
    public $description;
    public $duration_days;
    public $max_group_size;
    public $status = 'draft';
    public $is_featured = false;

    // Images
    public $cover_image;
    public $new_cover_image;
    public $gallery_images = [];
    public $new_gallery_images = [];

    // Arrays
    public $facilities = []; // ['WiFi', 'Meals']

    protected $rules = [
        'name' => 'required|min:3',
        'country' => 'required',
        'status' => 'required',
        'new_cover_image' => 'nullable|image|max:2048', // 2MB Max
        'new_gallery_images.*' => 'image|max:2048',
    ];

    public function mount($destinationId = null)
    {
        if ($destinationId) {
            $destination = \App\Models\Destination::with('category')->findOrFail($destinationId);
            $this->destinationId = $destination->id;
            $this->name = $destination->name;
            $this->tagline = $destination->tagline;
            $this->country = $destination->country;
            $this->region = $destination->region;
            $this->description = $destination->description;
            $this->duration_days = $destination->duration_days;
            $this->max_group_size = $destination->max_group_size;
            $this->status = $destination->category->slug ?? 'draft';
            $this->is_featured = $destination->is_featured;
            $this->cover_image = $destination->cover_image;
            $this->gallery_images = $destination->gallery_images ?? [];
            $this->facilities = $destination->facilities ?? [];
        }
    }

    public function toggleFacility($tag)
    {
        if (in_array($tag, $this->facilities)) {
            $this->facilities = array_diff($this->facilities, [$tag]);
        } else {
            $this->facilities[] = $tag;
        }
    }

    public function save()
    {
        $this->validate();

        // Handle Category/Status
        $category = \App\Models\Category::firstOrCreate(
            ['slug' => $this->status],
            ['name' => ucfirst($this->status), 'type' => 'status']
        );

        // Handle Image Uploads
        $coverImagePath = $this->cover_image;
        if ($this->new_cover_image) {
            $coverImagePath = $this->new_cover_image->store('destinations/covers', 'public');
        }

        $galleryPaths = $this->gallery_images;
        if (!empty($this->new_gallery_images)) {
            foreach ($this->new_gallery_images as $image) {
                $galleryPaths[] = $image->store('destinations/gallery', 'public');
            }
        }

        $data = [
            'name' => $this->name,
            'tagline' => $this->tagline,
            'country' => $this->country,
            'region' => $this->region,
            'description' => $this->description,
            'duration_days' => $this->duration_days,
            'max_group_size' => $this->max_group_size,
            'category_id' => $category->id,
            'is_featured' => $this->is_featured,
            'cover_image' => $coverImagePath,
            'gallery_images' => $galleryPaths,
            'facilities' => $this->facilities,
        ];

        if ($this->destinationId) {
            $destination = \App\Models\Destination::find($this->destinationId);
            $destination->update($data);
            $message = 'Destination updated successfully.';
        } else {
            \App\Models\Destination::create($data);
            $message = 'Destination created successfully.';
        }

        session()->flash('message', $message);
        return redirect()->route('admin.destinations');
    }

    public function render()
    {
        return view('livewire.admin.destination-form');
    }
}
