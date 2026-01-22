<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TourPackage extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'location',
        'type',
        'description',
        'price',
        'duration',
        'max_group_size',
        'status',
        'cover_image',
        'facilities',
        'promotional_label',
        'itinerary',
    ];

    protected $casts = [
        'facilities' => 'array',
        'itinerary' => 'array',
        'price' => 'decimal:2',
    ];

    // Helper to get formatted price
    public function getFormattedPriceAttribute()
    {
        return 'IDR ' . number_format((float) $this->price, 0);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
