<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('repair_order_parts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('repair_order_id')->constrained('repair_orders')->cascadeOnDelete();
            $table->foreignId('part_id')->constrained('parts')->cascadeOnDelete();
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('unit_price', 12, 2)->default(0);
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->timestamps();
        });

        DB::statement('ALTER TABLE repair_order_parts ADD CONSTRAINT chk_ro_parts_qty CHECK (quantity > 0)');
        DB::statement('ALTER TABLE repair_order_parts ADD CONSTRAINT chk_ro_parts_unit_price CHECK (unit_price >= 0)');
        DB::statement('ALTER TABLE repair_order_parts ADD CONSTRAINT chk_ro_parts_subtotal CHECK (subtotal >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('repair_order_parts');
    }
};
