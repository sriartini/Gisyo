<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Testimonial;

class ReviewManager extends Component
{
    use WithPagination;

    public $selectedId = null;

    public function mount()
    {
        // Auto-select the first pending review if available, otherwise the latest one
        $first = Testimonial::where('status', 'pending')->first() ?? Testimonial::latest()->first();
        if ($first) {
            $this->selectedId = $first->id;
        }
    }

    public function selectReview($id)
    {
        $this->selectedId = $id;
    }

    public function toggleStatus()
    {
        if (!$this->selectedId)
            return;

        $testimonial = Testimonial::findOrFail($this->selectedId);
        $testimonial->status = $testimonial->status === 'approved' ? 'pending' : 'approved';
        $testimonial->save();
    }

    public function toggleFeatured()
    {
        if (!$this->selectedId)
            return;

        $testimonial = Testimonial::findOrFail($this->selectedId);
        if ($testimonial->status !== 'approved')
            return;

        $testimonial->is_featured = !$testimonial->is_featured;
        $testimonial->save();
    }

    public function delete()
    {
        if (!$this->selectedId)
            return;

        Testimonial::findOrFail($this->selectedId)->delete();
        $this->selectedId = null;

        // Reselect another
        $next = Testimonial::latest()->first();
        if ($next) {
            $this->selectedId = $next->id;
        }
    }

    // Bulk Approve All Pending
    public function approveAll()
    {
        Testimonial::where('status', 'pending')->update(['status' => 'approved']);
    }

    public function render()
    {
        $testimonials = Testimonial::latest()->paginate(10);
        $selectedTestimonial = $this->selectedId ? Testimonial::find($this->selectedId) : null;

        // Count pending
        $pendingCount = Testimonial::where('status', 'pending')->count();

        return view('livewire.admin.review-manager', [
            'testimonials' => $testimonials,
            'selectedTestimonial' => $selectedTestimonial,
            'pendingCount' => $pendingCount
        ]);
    }
}
