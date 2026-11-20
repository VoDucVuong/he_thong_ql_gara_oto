<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'amount',
        'payment_method',
        'transaction_code',
        'payer_name',
        'received_by',
        'paid_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function paymentMethodLabel(): string
    {
        return match ($this->payment_method) {
            'cash'          => 'Tiền mặt',
            'bank_transfer' => 'Chuyển khoản',
            default         => $this->payment_method,
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'success' => 'Thành công',
            'pending' => 'Chờ xử lý',
            'failed'  => 'Thất bại',
            default   => $this->status,
        };
    }
}
