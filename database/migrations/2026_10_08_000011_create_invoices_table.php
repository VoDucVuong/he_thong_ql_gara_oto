<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('repair_order_id')->unique()->constrained('repair_orders')->cascadeOnDelete();
            $table->string('invoice_number')->unique();
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('tax', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);
            $table->enum('status', ['unpaid', 'partially_paid', 'paid', 'cancelled'])->default('unpaid');
            $table->timestamp('issued_at')->nullable();
            $table->timestamps();
        });

        DB::statement('ALTER TABLE invoices ADD CONSTRAINT chk_invoices_subtotal CHECK (subtotal >= 0)');
        DB::statement('ALTER TABLE invoices ADD CONSTRAINT chk_invoices_discount CHECK (discount >= 0)');
        DB::statement('ALTER TABLE invoices ADD CONSTRAINT chk_invoices_tax CHECK (tax >= 0)');
        DB::statement('ALTER TABLE invoices ADD CONSTRAINT chk_invoices_total CHECK (total >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
