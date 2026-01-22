<?php

namespace App\Livewire\Admin;

use Livewire\Component;

class DestinationDetail extends Component
{
    public $destinationId = null;
    public $destination = null;

    protected $listeners = [
        'destinationSelected' => 'loadDestination',
        'destinationUpdated' => '$refresh'
    ];

    public function loadDestination($destinationId)
    {
        $this->destinationId = $destinationId;
        $this->destination = \App\Models\Destination::with('category')->find($destinationId);
    }

    public function deleteDestination()
    {
        if ($this->destination) {
            // Soft delete - files are preserved
            $this->destination->delete();
            $this->destination = null;
            $this->destinationId = null;

            $this->dispatch('destinationUpdated'); // Refresh list
        }
    }

    public function render()
    {
        return view('livewire.admin.destination-detail');
    }
}
