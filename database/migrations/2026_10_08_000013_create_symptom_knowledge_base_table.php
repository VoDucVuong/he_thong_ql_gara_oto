<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('symptom_knowledge_base', function (Blueprint $table) {
            $table->id();
            $table->text('symptom');
            $table->text('possible_cause');
            $table->text('recommended_service');
            $table->enum('category', [
                'engine',
                'brake',
                'electrical',
                'suspension',
                'air_conditioning',
                'transmission',
            ]);
            $table->enum('severity', ['low', 'medium', 'high'])->default('medium');
            $table->text('keywords')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('symptom_knowledge_base');
    }
};
