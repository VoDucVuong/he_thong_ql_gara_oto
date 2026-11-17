<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. repair_orders: thêm odometer_in, fuel_level, condition_notes, cancel_reason, cancelled_at; thêm 'cancelled' vào enum status
        Schema::table('repair_orders', function (Blueprint $table) {
            $table->unsignedInteger('odometer_in')->nullable()->after('delivered_by_phone');
            $table->enum('fuel_level', ['E', '1/4', '1/2', '3/4', 'F'])->nullable()->after('odometer_in');
            $table->text('condition_notes')->nullable()->after('fuel_level');
            $table->text('cancel_reason')->nullable()->after('notes');
            $table->timestamp('cancelled_at')->nullable()->after('delivered_at');
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE repair_orders MODIFY COLUMN status ENUM('received', 'in_progress', 'waiting_parts', 'completed', 'delivered', 'cancelled') NOT NULL DEFAULT 'received'");
        } else {
            Schema::table('repair_orders', function (Blueprint $table) {
                $table->enum('status', ['received', 'in_progress', 'waiting_parts', 'completed', 'delivered', 'cancelled'])->default('received')->change();
            });
        }

        // 2. invoices: thêm tax_rate decimal(5,2) default 0
        Schema::table('invoices', function (Blueprint $table) {
            $table->decimal('tax_rate', 5, 2)->default(0)->after('discount');
        });

        // 3. inventory_transactions: thay CHECK quantity>0 bằng quantity<>0 (import/export dương, adjustment có dấu)
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE inventory_transactions DROP CHECK chk_inv_qty');
            DB::statement('ALTER TABLE inventory_transactions ADD CONSTRAINT chk_inv_qty CHECK (quantity <> 0)');
        }

        // 4. ai_consultations: feedback đổi thành enum helpful|not_helpful nullable; cột rating giữ nguyên nhưng không dùng
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE ai_consultations MODIFY COLUMN feedback ENUM('helpful', 'not_helpful') NULL DEFAULT NULL");
        } else {
            Schema::table('ai_consultations', function (Blueprint $table) {
                $table->enum('feedback', ['helpful', 'not_helpful'])->nullable()->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 4. ai_consultations: revert feedback
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE ai_consultations MODIFY COLUMN feedback VARCHAR(255) NULL DEFAULT NULL");
        } else {
            Schema::table('ai_consultations', function (Blueprint $table) {
                $table->string('feedback')->nullable()->change();
            });
        }

        // 3. inventory_transactions: revert check constraint
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE inventory_transactions DROP CHECK chk_inv_qty');
            DB::statement('ALTER TABLE inventory_transactions ADD CONSTRAINT chk_inv_qty CHECK (quantity > 0)');
        }

        // 2. invoices: drop tax_rate
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn('tax_rate');
        });

        // 1. repair_orders: revert status enum and drop added columns
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE repair_orders MODIFY COLUMN status ENUM('received', 'in_progress', 'waiting_parts', 'completed', 'delivered') NOT NULL DEFAULT 'received'");
        } else {
            Schema::table('repair_orders', function (Blueprint $table) {
                $table->enum('status', ['received', 'in_progress', 'waiting_parts', 'completed', 'delivered'])->default('received')->change();
            });
        }

        Schema::table('repair_orders', function (Blueprint $table) {
            $table->dropColumn([
                'odometer_in',
                'fuel_level',
                'condition_notes',
                'cancel_reason',
                'cancelled_at',
            ]);
        });
    }
};
