<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'user_id',
        'name',
        'phone',
        'address',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class);
    }

    public function repairOrders(): HasMany
    {
        return $this->hasMany(RepairOrder::class);
    }

    public function aiConsultations(): HasMany
    {
        return $this->hasMany(AiConsultation::class);
    }

    public function oldVehicleHistories(): HasMany
    {
        return $this->hasMany(VehicleOwnerHistory::class, 'old_customer_id');
    }

    public function newVehicleHistories(): HasMany
    {
        return $this->hasMany(VehicleOwnerHistory::class, 'new_customer_id');
    }
}
