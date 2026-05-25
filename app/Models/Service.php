<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\Reservation;
use App\Models\Review;

class Service extends Model
{
    protected $fillable = [
        'name',
        'category_id',
        'price',
        'description',
        'image' // 🔥 WAJIB
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}