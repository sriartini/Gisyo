<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\TourPackage;
use Illuminate\Support\Facades\Storage;

class TourPackageTrash extends Component
{
    public function restore($packageId)
    {
        $package = TourPackage::onlyTrashed()->findOrFail($packageId);
        $package->restore();

        session()->flash('message', 'Tour Package restored successfully.');
    }

    public function forceDelete($packageId)
    {
        $package = TourPackage::onlyTrashed()->findOrFail($packageId);

        // Delete associated cover image
        if ($package->cover_image) {
            Storage::disk('public')->delete($package->cover_image);
        }

        $package->forceDelete();

        session()->flash('message', 'Tour Package permanently deleted.');
    }

    public function emptyTrash()
    {
        $packages = TourPackage::onlyTrashed()->get();

        foreach ($packages as $package) {
            // Delete associated cover image
            if ($package->cover_image) {
                Storage::disk('public')->delete($package->cover_image);
            }

            $package->forceDelete();
        }

        session()->flash('message', 'Trash emptied successfully.');
    }

    public function render()
    {
        $trashedPackages = TourPackage::onlyTrashed()
            ->orderBy('deleted_at', 'desc')
            ->get();

        return view('livewire.admin.tour-package-trash', [
            'trashedPackages' => $trashedPackages,
            'count' => $trashedPackages->count(),
        ]);
    }
}
