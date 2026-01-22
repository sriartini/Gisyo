<?php

namespace App\Livewire\Admin;

use Livewire\Component;

class DestinationList extends Component
{
    public $search = '';
    public $selectedDestinationId = null;

    protected $listeners = [
        'destinationUpdated' => '$refresh',
        'searchUpdated' => 'updateSearch'
    ];

    public function updateSearch($search)
    {
        $this->search = $search;
    }

    public function selectDestination($destinationId)
    {
        $this->selectedDestinationId = $destinationId;
        $this->dispatch('destinationSelected', destinationId: $destinationId);
    }

    public function render()
    {
        $destinations = \App\Models\Destination::query()
            ->with('category')
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('country', 'like', '%' . $this->search . '%')
                    ->orWhere('region', 'like', '%' . $this->search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livewire.admin.destination-list', [
            'destinations' => $destinations,
            'totalCount' => $destinations->count(),
        ]);
    }
}
