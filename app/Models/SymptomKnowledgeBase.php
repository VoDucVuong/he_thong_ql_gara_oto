<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SymptomKnowledgeBase extends Model
{
    use HasFactory;

    protected $table = 'symptom_knowledge_base';

    protected $fillable = [
        'symptom',
        'possible_cause',
        'recommended_service',
        'category',
        'severity',
        'keywords',
        'notes',
        'status',
    ];

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(
            Service::class,
            'symptom_services',
            'symptom_knowledge_base_id',
            'service_id'
        )->withTimestamps();
    }

    public function symptomServices(): HasMany
    {
        return $this->hasMany(SymptomService::class);
    }
}
