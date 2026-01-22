<?php

namespace App\Livewire\Admin;

use Livewire\Component;

class GuideList extends Component
{
    public $search = '';
    public $selectedGuideId = null;

    protected $listeners = [
        'guideUpdated' => '$refresh',
        'searchUpdated' => 'updateSearch'
    ];

    public function updateSearch($search)
    {
        $this->search = $search;
    }

    public function selectGuide($guideId)
    {
        $this->selectedGuideId = $guideId;
        $this->dispatch('guideSelected', guideId: $guideId);
    }

    public function render()
    {
        $guides = \App\Models\Guide::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%')
                    ->orWhere('specialization', 'like', '%' . $this->search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livewire.admin.guide-list', [
            'guides' => $guides,
            'totalCount' => $guides->count(),
        ]);
    }
}
