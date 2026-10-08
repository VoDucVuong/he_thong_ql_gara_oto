<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parts', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('category');
            $table->string('supplier')->nullable();
            $table->decimal('price', 12, 2)->default(0);
            $table->integer('stock_quantity')->default(0);
            $table->integer('minimum_stock')->default(0);
            $table->string('unit');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->softDeletes();
            $table->timestamps();
        });

        DB::statement('ALTER TABLE parts ADD CONSTRAINT chk_parts_price CHECK (price >= 0)');
        DB::statement('ALTER TABLE parts ADD CONSTRAINT chk_parts_stock_quantity CHECK (stock_quantity >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('parts');
    }
};
