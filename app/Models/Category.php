<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'type',
        'order',
    ];

    /**
     * Get destinations using this category
     */
    public function destinations()
    {
        return $this->hasMany(Destination::class);
    }
}
