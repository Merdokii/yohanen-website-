<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = ['name', 'role', 'rating', 'quote', 'is_featured'];

    protected $casts = [
        'rating' => 'integer',
        'is_featured' => 'boolean',
    ];
}
