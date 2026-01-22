<?php

namespace App\Livewire\Admin;

use Livewire\Component;

class DestinationTrash extends Component
{
    public function restore($destinationId)
    {
        $destination = \App\Models\Destination::onlyTrashed()->findOrFail($destinationId);
        $destination->restore();

        session()->flash('message', 'Destination restored successfully.');
    }

    public function forceDelete($destinationId)
    {
        $destination = \App\Models\Destination::onlyTrashed()->findOrFail($destinationId);

        // Delete associated files
        if ($destination->cover_image) {
            \Storage::disk('public')->delete($destination->cover_image);
        }
        if ($destination->gallery_images) {
            foreach ($destination->gallery_images as $image) {
                \Storage::disk('public')->delete($image);
            }
        }

        $destination->forceDelete();

        session()->flash('message', 'Destination permanently deleted.');
    }

    public function emptyTrash()
    {
        $destinations = \App\Models\Destination::onlyTrashed()->get();

        foreach ($destinations as $destination) {
            // Delete associated files
            if ($destination->cover_image) {
                \Storage::disk('public')->delete($destination->cover_image);
            }
            if ($destination->gallery_images) {
                foreach ($destination->gallery_images as $image) {
                    \Storage::disk('public')->delete($image);
                }
            }

            $destination->forceDelete();
        }

        session()->flash('message', 'Trash emptied successfully.');
    }

    public function render()
    {
        $trashedDestinations = \App\Models\Destination::onlyTrashed()
            ->with('category')
            ->orderBy('deleted_at', 'desc')
            ->get();

        return view('livewire.admin.destination-trash', [
            'trashedDestinations' => $trashedDestinations,
            'count' => $trashedDestinations->count(),
        ]);
    }
}
