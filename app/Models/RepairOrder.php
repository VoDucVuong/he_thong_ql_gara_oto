<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class RepairOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'vehicle_id',
        'customer_id',
        'technician_id',
        'delivered_by_name',
        'delivered_by_phone',
        'symptom_description',
        'diagnosis',
        'notes',
        'status',
        'received_at',
        'started_at',
        'completed_at',
        'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'received_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function orderServices(): HasMany
    {
        return $this->hasMany(RepairOrderService::class);
    }

    public function orderParts(): HasMany
    {
        return $this->hasMany(RepairOrderPart::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(RepairOrderStatusHistory::class);
    }

    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class);
    }
}
