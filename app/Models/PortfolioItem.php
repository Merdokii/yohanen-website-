<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioItem extends Model
{
    protected $fillable = ['title', 'category', 'description', 'image_path', 'is_featured'];

    protected $casts = ['is_featured' => 'boolean'];
}
