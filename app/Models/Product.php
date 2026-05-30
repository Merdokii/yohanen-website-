<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'product_category_id',
        'name',
        'slug',
        'description',
        'base_price',
        'pricing_rules',
        'print_options',
        'image_path',
        'supports_online_design',
        'is_active',
    ];

    protected $casts = [
        'base_price' => 'decimal:2',
        'pricing_rules' => 'array',
        'print_options' => 'array',
        'supports_online_design' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function savedDesigns(): HasMany
    {
        return $this->hasMany(SavedDesign::class);
    }
}
