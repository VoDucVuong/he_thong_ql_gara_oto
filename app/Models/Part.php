<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Part extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'category',
        'supplier',
        'price',
        'stock_quantity',
        'minimum_stock',
        'unit',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock_quantity' => 'integer',
            'minimum_stock' => 'integer',
        ];
    }

    public function repairOrderParts(): HasMany
    {
        return $this->hasMany(RepairOrderPart::class);
    }

    public function inventoryTransactions(): HasMany
    {
        return $this->hasMany(InventoryTransaction::class);
    }

    /**
     * Kiểm tra tồn kho có ở mức thấp (cần nhập thêm)
     */
    public function isLowStock(): bool
    {
        return $this->stock_quantity <= $this->minimum_stock;
    }

    /**
     * Scope: Lọc phụ tùng đang hoạt động
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope: Lọc phụ tùng có tồn kho thấp
     */
    public function scopeLowStock($query)
    {
        return $query->whereColumn('stock_quantity', '<=', 'minimum_stock');
    }

    /**
     * Tên hạng mục cha (cấp 1)
     */
    public function getParentCategoryAttribute(): string
    {
        $cat = $this->category ?? 'Khác';
        if (str_contains($cat, '>')) {
            return trim(explode('>', $cat)[0]);
        }
        if (str_contains($cat, '/')) {
            return trim(explode('/', $cat)[0]);
        }

        return $cat;
    }

    /**
     * Tên hạng mục con (cấp 2) nếu có
     */
    public function getSubCategoryAttribute(): string
    {
        $cat = $this->category ?? '';
        if (str_contains($cat, '>')) {
            return trim(explode('>', $cat)[1] ?? '');
        }
        if (str_contains($cat, '/')) {
            return trim(explode('/', $cat)[1] ?? '');
        }

        return '';
    }
}
