<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Guide extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'name',
        'email',
        'phone',
        'specialization',
        'bio',
        'photo',
        'languages',
        'experience_years',
        'rating',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'languages' => 'array',
            'experience_years' => 'integer',
            'rating' => 'decimal:2',
        ];
    }
}
