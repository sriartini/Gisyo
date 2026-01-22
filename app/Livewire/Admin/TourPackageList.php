<?php

namespace App\Livewire\Admin;

use App\Models\TourPackage;
use Livewire\Component;
use Livewire\WithPagination;

class TourPackageList extends Component
{
    use WithPagination;

    public $search = '';

    // Listen for events to refresh the list
    protected $listeners = ['tourPackageUpdated' => '$refresh'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function delete($id)
    {
        $package = TourPackage::find($id);
        if ($package) {
            $package->delete();
            session()->flash('success', 'Tour Package deleted successfully.');
        }
    }

    public function render()
    {
        $packages = TourPackage::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('location', 'like', '%' . $this->search . '%')
                    ->orWhere('type', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(12);

        return view('livewire.admin.tour-package-list', [
            'packages' => $packages
        ]);
    }
}
