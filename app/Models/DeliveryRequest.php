<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryRequest extends Model
{
    protected $fillable = [
        'printing_company_id',
        'assigned_manager_id',
        'order_id',
        'request_number',
        'status',
        'pickup_address',
        'delivery_address',
        'requested_date',
        'materials',
        'notes',
        'approved_at',
        'completed_at',
    ];

    protected $casts = [
        'materials' => 'array',
        'requested_date' => 'date',
        'approved_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function printingCompany(): BelongsTo
    {
        return $this->belongsTo(User::class, 'printing_company_id');
    }

    public function assignedManager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_manager_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    protected static function booted(): void
    {
        static::creating(function (DeliveryRequest $request): void {
            if (! $request->request_number) {
                $request->request_number = 'DR-' . strtoupper(uniqid());
            }
        });
    }
}
