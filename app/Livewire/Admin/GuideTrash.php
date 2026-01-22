<?php

namespace App\Livewire\Admin;

use Livewire\Component;

class GuideTrash extends Component
{
    public function restore($guideId)
    {
        $guide = \App\Models\Guide::onlyTrashed()->findOrFail($guideId);
        $guide->restore();

        session()->flash('message', 'Guide restored successfully.');
    }

    public function forceDelete($guideId)
    {
        $guide = \App\Models\Guide::onlyTrashed()->findOrFail($guideId);

        // Delete associated photo
        if ($guide->photo) {
            \Storage::disk('public')->delete($guide->photo);
        }

        $guide->forceDelete();

        session()->flash('message', 'Guide permanently deleted.');
    }

    public function emptyTrash()
    {
        $guides = \App\Models\Guide::onlyTrashed()->get();

        foreach ($guides as $guide) {
            // Delete associated photo
            if ($guide->photo) {
                \Storage::disk('public')->delete($guide->photo);
            }

            $guide->forceDelete();
        }

        session()->flash('message', 'Trash emptied successfully.');
    }

    public function render()
    {
        $trashedGuides = \App\Models\Guide::onlyTrashed()
            ->orderBy('deleted_at', 'desc')
            ->get();

        return view('livewire.admin.guide-trash', [
            'trashedGuides' => $trashedGuides,
            'count' => $trashedGuides->count(),
        ]);
    }
}
