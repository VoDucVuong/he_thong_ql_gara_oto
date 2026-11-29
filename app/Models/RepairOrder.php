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
        'odometer_in',
        'fuel_level',
        'condition_notes',
        'symptom_description',
        'diagnosis',
        'notes',
        'cancel_reason',
        'status',
        'received_at',
        'started_at',
        'completed_at',
        'delivered_at',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'odometer_in' => 'integer',
            'received_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'delivered_at' => 'datetime',
            'cancelled_at' => 'datetime',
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

    /**
     * Kiểm tra phiếu đã ở trạng thái cuối (khóa hoàn toàn)
     */
    public function isTerminal(): bool
    {
        return in_array($this->status, ['delivered', 'cancelled'], true);
    }

    /**
     * Kiểm tra có thể chỉnh sửa nội dung/ghi chú không
     */
    public function canBeEdited(): bool
    {
        return ! $this->isTerminal();
    }

    /**
     * Đã có đầy đủ 3 trường tiếp nhận (odo, xăng, tình trạng xe)
     */
    public function hasCompleteIntake(): bool
    {
        return $this->odometer_in !== null
            && ! empty($this->fuel_level)
            && ! empty($this->condition_notes);
    }

    /**
     * Nhãn tiếng Việt cho một mã trạng thái bất kỳ
     */
    public static function labelForStatus(?string $status): string
    {
        return match ($status) {
            'received' => 'Đã tiếp nhận',
            'in_progress' => 'Đang sửa chữa',
            'waiting_parts' => 'Chờ phụ tùng',
            'completed' => 'Đã sửa xong',
            'delivered' => 'Đã bàn giao xe',
            'cancelled' => 'Đã hủy',
            default => (string) $status,
        };
    }

    /**
     * Nhãn tiếng Việt cho trạng thái
     */
    public function statusLabel(): string
    {
        return self::labelForStatus($this->status);
    }

    /**
     * Bootstrap badge class theo trạng thái
     */
    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'received' => 'bg-info text-dark',
            'in_progress' => 'bg-primary',
            'waiting_parts' => 'bg-warning text-dark',
            'completed' => 'bg-success',
            'delivered' => 'bg-secondary',
            'cancelled' => 'bg-danger',
            default => 'bg-light text-dark',
        };
    }

    /**
     * Nhãn mức nhiên liệu
     */
    public function fuelLevelLabel(): string
    {
        return match ($this->fuel_level) {
            'E' => 'Cạn (E)',
            '1/4' => '1/4 bình',
            '1/2' => '1/2 bình',
            '3/4' => '3/4 bình',
            'F' => 'Đầy bình (F)',
            default => $this->fuel_level ?? '—',
        };
    }

    /**
     * Scope: Hàng chờ tiếp nhận (status = received hoặc chưa có KTV)
     */
    public function scopeReceivedQueue($query)
    {
        return $query->where('status', 'received')
            ->orderBy('received_at', 'asc');
    }

    /**
     * Scope: Phiếu được gán cho KTV cụ thể
     */
    public function scopeForTechnician($query, int $technicianId)
    {
        return $query->where('technician_id', $technicianId);
    }

    /**
     * Kiểm tra phiếu đã có ít nhất 1 dịch vụ hoặc 1 phụ tùng
     */
    public function hasServicesOrParts(): bool
    {
        return $this->orderServices()->exists() || $this->orderParts()->exists();
    }

    /**
     * Tổng tiền công dịch vụ tạm tính
     */
    public function totalServicesPrice(): float
    {
        return (float) $this->orderServices()->sum('subtotal');
    }

    /**
     * Tổng tiền phụ tùng tạm tính
     */
    public function totalPartsPrice(): float
    {
        return (float) $this->orderParts()->sum('subtotal');
    }

    /**
     * Tổng chi phí dự kiến (dịch vụ + phụ tùng)
     */
    public function estimatedTotal(): float
    {
        return $this->totalServicesPrice() + $this->totalPartsPrice();
    }
}
