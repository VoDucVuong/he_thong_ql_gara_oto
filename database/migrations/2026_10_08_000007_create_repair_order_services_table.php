<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('repair_order_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('repair_order_id')->constrained('repair_orders')->cascadeOnDelete();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('unit_price', 12, 2)->default(0);
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        DB::statement('ALTER TABLE repair_order_services ADD CONSTRAINT chk_ro_services_qty CHECK (quantity > 0)');
        DB::statement('ALTER TABLE repair_order_services ADD CONSTRAINT chk_ro_services_unit_price CHECK (unit_price >= 0)');
        DB::statement('ALTER TABLE repair_order_services ADD CONSTRAINT chk_ro_services_subtotal CHECK (subtotal >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('repair_order_services');
    }
};
