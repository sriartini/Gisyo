<?php

namespace App\Livewire\Admin;

use Livewire\Component;

class GuideForm extends Component
{
    use \Livewire\WithFileUploads;

    public $guideId;
    public $name;
    public $email;
    public $phone;
    public $specialization;
    public $bio;
    public $photo;
    public $new_photo;
    public $languages = [];
    public $experience_years = 0;
    public $rating = 0;
    public $status = 'active';

    // Available language options
    public $availableLanguages = ['English', 'Indonesian', 'Mandarin', 'Japanese', 'Spanish', 'French', 'German'];

    protected $rules = [
        'name' => 'required|min:3',
        'email' => 'required|email',
        'phone' => 'nullable',
        'specialization' => 'nullable',
        'bio' => 'nullable',
        'new_photo' => 'nullable|image|max:2048',
        'experience_years' => 'nullable|integer',
        'rating' => 'nullable|numeric|min:0|max:5',
        'status' => 'required',
    ];

    public function mount($guideId = null)
    {
        if ($guideId) {
            $guide = \App\Models\Guide::findOrFail($guideId);
            $this->guideId = $guide->id;
            $this->name = $guide->name;
            $this->email = $guide->email;
            $this->phone = $guide->phone;
            $this->specialization = $guide->specialization;
            $this->bio = $guide->bio;
            $this->photo = $guide->photo;
            $this->languages = $guide->languages ?? [];
            $this->experience_years = $guide->experience_years;
            $this->rating = $guide->rating;
            $this->status = $guide->status;
        }
    }

    public function toggleLanguage($language)
    {
        if (in_array($language, $this->languages)) {
            $this->languages = array_diff($this->languages, [$language]);
        } else {
            $this->languages[] = $language;
        }
    }

    public function save()
    {
        $this->validate();

        // Handle Image Upload
        $photoPath = $this->photo;
        if ($this->new_photo) {
            $photoPath = $this->new_photo->store('guides', 'public');
        }

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'specialization' => $this->specialization,
            'bio' => $this->bio,
            'photo' => $photoPath,
            'languages' => $this->languages,
            'experience_years' => $this->experience_years,
            'rating' => $this->rating,
            'status' => $this->status,
        ];

        if ($this->guideId) {
            $guide = \App\Models\Guide::find($this->guideId);
            $guide->update($data);
            $message = 'Guide updated successfully.';
        } else {
            \App\Models\Guide::create($data);
            $message = 'Guide created successfully.';
        }

        session()->flash('message', $message);
        return redirect()->route('admin.guides');
    }

    public function render()
    {
        return view('livewire.admin.guide-form');
    }
}
