<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'repair_order_id',
        'invoice_number',
        'subtotal',
        'discount',
        'tax_rate',
        'tax',
        'total',
        'status',
        'issued_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'tax_rate' => 'decimal:2',
            'tax' => 'decimal:2',
            'total' => 'decimal:2',
            'issued_at' => 'datetime',
        ];
    }

    public function repairOrder(): BelongsTo
    {
        return $this->belongsTo(RepairOrder::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function isUnpaid(): bool
    {
        return $this->status === 'unpaid';
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'unpaid'         => 'Chưa thanh toán',
            'partially_paid' => 'Thanh toán một phần',
            'paid'           => 'Đã thanh toán',
            'cancelled'      => 'Đã hủy',
            default          => $this->status,
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'unpaid'         => 'bg-warning-subtle text-warning-emphasis border border-warning',
            'partially_paid' => 'bg-info-subtle text-info border border-info',
            'paid'           => 'bg-success-subtle text-success border border-success',
            'cancelled'      => 'bg-secondary-subtle text-secondary border border-secondary',
            default          => 'bg-light text-dark',
        };
    }
}
