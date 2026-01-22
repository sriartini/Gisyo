<?php

namespace App\Livewire\Travels;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Testimonial;

class TestimonialForm extends Component
{
    use WithFileUploads;

    public $name;
    public $email;
    public $destination;
    public $rating = 5;
    public $review;
    public $photo;
    public $success = false;

    // Hover state for star rating interaction
    public $hover = 0;

    public function mount()
    {
        if (auth()->check()) {
            $this->name = auth()->user()->name;
            $this->email = auth()->user()->email;
        }
    }

    protected $rules = [
        'name' => 'required|min:3|max:255',
        'email' => 'nullable|email|max:255',
        'destination' => 'required|min:3|max:255',
        'rating' => 'required|integer|min:1|max:5',
        'review' => 'required|min:10|max:1000',
        'photo' => 'nullable|image|max:2048', // 2MB Max
    ];

    public function setRating($value)
    {
        $this->rating = $value;
    }

    public function setHover($value)
    {
        $this->hover = $value;
    }

    public function save()
    {
        $this->validate();

        $photoPath = null;
        if ($this->photo) {
            $photoPath = $this->photo->store('testimonials', 'public');
        }

        Testimonial::create([
            'name' => $this->name,
            'email' => $this->email,
            'destination' => $this->destination,
            'rating' => $this->rating,
            'review' => $this->review,
            'photo' => $photoPath,
            'status' => 'pending',
        ]);

        $this->reset(['name', 'email', 'destination', 'rating', 'review', 'photo']);
        $this->rating = 5; // Reset rating to default
        $this->success = true;
    }

    public function render()
    {
        return view('livewire.travels.testimonial-form', [
            'destinationsList' => \App\Models\Destination::select('id', 'name')->orderBy('name')->get()
        ]);
    }
}
