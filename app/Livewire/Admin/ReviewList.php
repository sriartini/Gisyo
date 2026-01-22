<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Testimonial;

class ReviewList extends Component
{
    use WithPagination;

    public function toggleStatus($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        $testimonial->status = $testimonial->status === 'approved' ? 'pending' : 'approved';
        $testimonial->save();
    }

    public function toggleFeatured($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        // Only allow featuring if approved
        if ($testimonial->status !== 'approved') {
            return;
        }
        $testimonial->is_featured = !$testimonial->is_featured;
        $testimonial->save();
    }

    public function delete($id)
    {
        Testimonial::findOrFail($id)->delete();
    }

    public function render()
    {
        $testimonials = Testimonial::latest()->paginate(10);
        return view('livewire.admin.review-list', [
            'testimonials' => $testimonials
        ]);
    }
}
