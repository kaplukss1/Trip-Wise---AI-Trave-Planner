<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Trip extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'destination', 'days', 'budget', 
        'travel_style', 'itinerary', 'slug', 'is_public'
    ];

    // Beri tahu Laravel kalau kolom itinerary adalah JSON (array)
    protected $casts = [
        'itinerary' => 'array',
        'is_public' => 'boolean',
    ];

    // Otomatis buat slug saat trip baru dibuat
    protected static function booted(): void
    {
        static::creating(function ($trip) {
            $trip->slug = Str::slug($trip->destination) . '-' . uniqid();
        });
    }

    // Relasi: Trip milik seorang User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}