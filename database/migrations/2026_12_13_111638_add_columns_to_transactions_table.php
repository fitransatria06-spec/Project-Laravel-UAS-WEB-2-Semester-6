<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('transactions', 'product_id')) {
                $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            }
            if (!Schema::hasColumn('transactions', 'quantity')) {
                $table->unsignedInteger('quantity');
            }
            if (!Schema::hasColumn('transactions', 'total_price')) {
                $table->unsignedBigInteger('total_price');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (Schema::hasColumn('transactions', 'product_id')) {
                $table->dropConstrainedForeignId('product_id');
            }
            if (Schema::hasColumn('transactions', 'quantity')) {
                $table->dropColumn('quantity');
            }
            if (Schema::hasColumn('transactions', 'total_price')) {
                $table->dropColumn('total_price');
            }
        });
    }
};