<?php

namespace App\Livewire\Admin;

use Livewire\Component;

class GuideDetail extends Component
{
    public $guideId = null;
    public $guide = null;

    protected $listeners = [
        'guideSelected' => 'loadGuide',
        'guideUpdated' => '$refresh'
    ];

    public function loadGuide($guideId)
    {
        $this->guideId = $guideId;
        $this->guide = \App\Models\Guide::find($guideId);
    }

    public function deleteGuide()
    {
        if ($this->guide) {
            // Soft delete - files are preserved
            $this->guide->delete();
            $this->guide = null;
            $this->guideId = null;

            $this->dispatch('guideUpdated'); // Refresh list
        }
    }

    public function render()
    {
        return view('livewire.admin.guide-detail');
    }
}
