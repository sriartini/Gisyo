<?php

namespace App\Livewire\Admin;

use Livewire\Component;

class BlogList extends Component
{
    public $search = '';
    public $selectedBlogId = null;

    protected $listeners = [
        'blogUpdated' => '$refresh',
        'searchUpdated' => 'updateSearch'
    ];

    public function mount($filter = 'active')
    {
        $this->filter = $filter;
    }

    public function updateSearch($search)
    {
        $this->search = $search;
    }

    public function selectBlog($blogId)
    {
        $this->selectedBlogId = $blogId;
        $this->dispatch('blogSelected', blogId: $blogId);
    }

    public $filter = 'active';

    public function setFilter($filter)
    {
        $this->filter = $filter;
        $this->selectedBlogId = null;
    }

    public function render()
    {
        $query = \App\Models\Blog::query()
            ->with('author')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('title', 'like', '%' . $this->search . '%')
                        ->orWhere('content', 'like', '%' . $this->search . '%');
                });
            });

        if ($this->filter === 'trash') {
            $query->onlyTrashed();
        }

        $blogs = $query->orderBy('created_at', 'desc')->get();

        return view('livewire.admin.blog-list', [
            'blogs' => $blogs,
            'totalCount' => $blogs->count(),
        ]);
    }
}
