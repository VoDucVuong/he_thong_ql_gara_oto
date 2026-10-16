<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'customer_id',
        'license_plate',
        'brand',
        'model',
        'year',
        'color',
        'mileage',
        'vin',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'mileage' => 'integer',
        ];
    }

    /**
     * Chuẩn hóa biển số xe: viết hoa, chỉ giữ lại chữ cái và chữ số
     * Ví dụ: 59A-123.45 -> 59A12345
     */
    public static function normalizePlate(string $plate): string
    {
        $upper = strtoupper(trim($plate));
        if (preg_match('/^CHUABIEN-?(\d+)$/i', $upper, $matches)) {
            return sprintf('CHUABIEN-%03d', (int) $matches[1]);
        }

        return strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', $plate));
    }

    /**
     * Mutator chuẩn hóa license_plate khi gán giá trị
     */
    protected function licensePlate(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value) => $value ? self::normalizePlate($value) : null,
        );
    }

    /**
     * Tìm xe theo biển số đã chuẩn hóa
     */
    public static function findByPlate(string $plate): ?self
    {
        return static::where('license_plate', self::normalizePlate($plate))->first();
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function ownerHistories(): HasMany
    {
        return $this->hasMany(VehicleOwnerHistory::class);
    }

    public function repairOrders(): HasMany
    {
        return $this->hasMany(RepairOrder::class);
    }

    public function aiConsultations(): HasMany
    {
        return $this->hasMany(AiConsultation::class);
    }
}
