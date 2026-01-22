<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Destination extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'name',
        'tagline',
        'country',
        'region',
        'description',
        'duration_days',
        'max_group_size',
        'category_id',
        'is_featured',
        'cover_image',
        'gallery_images',
        'facilities',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'gallery_images' => 'array',
            'facilities' => 'array',
        ];
    }

    protected $appends = [];

    /**
     * Get the category/status
     */

    /**
     * Get the category/status
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
