<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    protected $fillable = ['user_id', 'product_id', 'saved_design_id', 'quantity', 'options', 'unit_price'];

    protected $casts = [
        'quantity' => 'integer',
        'options' => 'array',
        'unit_price' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function savedDesign(): BelongsTo
    {
        return $this->belongsTo(SavedDesign::class);
    }
}
