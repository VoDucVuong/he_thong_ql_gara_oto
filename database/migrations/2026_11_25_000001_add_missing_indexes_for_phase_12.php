<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('repair_orders', function (Blueprint $table) {
            $table->index('status');
            $table->index('created_at');
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->index('status');
            $table->index('created_at');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->index('status');
            $table->index('created_at');
        });

        Schema::table('services', function (Blueprint $table) {
            $table->index('status');
        });

        Schema::table('parts', function (Blueprint $table) {
            $table->index('status');
        });

        Schema::table('inventory_transactions', function (Blueprint $table) {
            $table->index('created_at');
        });

        Schema::table('ai_consultations', function (Blueprint $table) {
            $table->index('created_at');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::table('repair_orders', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('services', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });

        Schema::table('parts', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });

        Schema::table('inventory_transactions', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });

        Schema::table('ai_consultations', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });
    }
};
