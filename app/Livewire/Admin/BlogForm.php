<?php

namespace App\Livewire\Admin;

use Livewire\Component;

class BlogForm extends Component
{
    use \Livewire\WithFileUploads;

    public $blogId;
    public $title;
    public $slug;
    public $category = 'Stories';
    public $content;
    public $excerpt;
    public $is_published = false;

    // Images
    public $cover_image;
    public $new_cover_image;

    protected $rules = [
        'title' => 'required|min:3',
        'slug' => 'required|min:3|unique:blogs,slug',
        'content' => 'required',
        'new_cover_image' => 'nullable|image|max:2048', // 2MB Max
    ];

    public function mount($blogId = null)
    {
        if ($blogId) {
            $blog = \App\Models\Blog::findOrFail($blogId);
            $this->blogId = $blog->id;
            $this->title = $blog->title;
            $this->slug = $blog->slug;
            $this->category = $blog->category;
            $this->content = $blog->content;
            $this->excerpt = $blog->excerpt;
            $this->is_published = $blog->is_published;
            $this->cover_image = $blog->cover_image;
        }
    }

    public function updatedTitle($value)
    {
        if (!$this->blogId) {
            $this->slug = \Illuminate\Support\Str::slug($value);
        }
    }

    public function save()
    {
        $this->rules['slug'] = 'required|min:3|unique:blogs,slug,' . $this->blogId;
        $this->validate();

        // Handle Image Uploads
        $coverImagePath = $this->cover_image;
        if ($this->new_cover_image) {
            $coverImagePath = $this->new_cover_image->store('blogs/covers', 'public');
        }

        $data = [
            'title' => $this->title,
            'slug' => $this->slug,
            'category' => $this->category,
            'content' => $this->content,
            'excerpt' => $this->excerpt,
            'is_published' => $this->is_published,
            'cover_image' => $coverImagePath,
            'author_id' => auth()->id(),
            'published_at' => $this->is_published ? now() : null,
        ];

        if ($this->blogId) {
            $blog = \App\Models\Blog::find($this->blogId);
            $blog->update($data);
            $message = 'Article updated successfully.';
        } else {
            \App\Models\Blog::create($data);
            $message = 'Article created successfully.';
        }

        session()->flash('message', $message);
        return redirect()->route('admin.blogs');
    }

    public function render()
    {
        return view('livewire.admin.blog-form');
    }
}
