<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'category',
        'description',
        'price',
        'estimated_minutes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'estimated_minutes' => 'integer',
        ];
    }

    public function repairOrderServices(): HasMany
    {
        return $this->hasMany(RepairOrderService::class);
    }

    public function symptomKnowledgeBases(): BelongsToMany
    {
        return $this->belongsToMany(
            SymptomKnowledgeBase::class,
            'symptom_services',
            'service_id',
            'symptom_knowledge_base_id'
        )->withTimestamps();
    }

    /**
     * Scope: Lọc dịch vụ đang hoạt động
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Tên hạng mục cha (cấp 1)
     */
    public function getParentCategoryAttribute(): string
    {
        $cat = $this->category ?? 'Bảo dưỡng chung';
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
