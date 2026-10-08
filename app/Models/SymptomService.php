<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SymptomService extends Model
{
    use HasFactory;

    protected $table = 'symptom_services';

    protected $fillable = [
        'symptom_knowledge_base_id',
        'service_id',
    ];

    public function symptomKnowledgeBase(): BelongsTo
    {
        return $this->belongsTo(SymptomKnowledgeBase::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
