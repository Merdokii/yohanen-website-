<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrintingCompanyProfile extends Model
{
    protected $fillable = ['user_id', 'company_name', 'phone', 'address', 'service_area', 'capabilities', 'approval_status'];

    protected $casts = ['capabilities' => 'array'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
