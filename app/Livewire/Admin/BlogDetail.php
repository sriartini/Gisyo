<?php

namespace App\Livewire\Admin;

use Livewire\Component;

class BlogDetail extends Component
{
    public $blog = null;

    protected $listeners = ['blogSelected'];

    public function blogSelected($blogId)
    {
        $this->blog = \App\Models\Blog::with('author')->withTrashed()->find($blogId);
    }

    public function deleteBlog()
    {
        if ($this->blog) {
            $this->blog->delete();
            $this->blog = \App\Models\Blog::with('author')->withTrashed()->find($this->blog->id); // Refresh to show trashed state
            $this->dispatch('blogUpdated');
        }
    }

    public function restoreBlog()
    {
        if ($this->blog && $this->blog->trashed()) {
            $this->blog->restore();
            $this->blog = \App\Models\Blog::with('author')->withTrashed()->find($this->blog->id);
            $this->dispatch('blogUpdated');
        }
    }

    public function forceDeleteBlog()
    {
        if ($this->blog && $this->blog->trashed()) {
            $this->blog->forceDelete();
            $this->blog = null;
            $this->dispatch('blogUpdated');
        }
    }

    public function render()
    {
        return view('livewire.admin.blog-detail');
    }
}
