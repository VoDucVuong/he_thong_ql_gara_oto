<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('symptom_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('symptom_knowledge_base_id')->constrained('symptom_knowledge_base')->cascadeOnDelete();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['symptom_knowledge_base_id', 'service_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('symptom_services');
    }
};
