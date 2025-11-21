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
        Schema::table('stock_ins', function (Blueprint $table) {
            if (!Schema::hasColumn('stock_ins', 'product_id')) {
                $table->foreignId('product_id')->nullable()->after('id')->constrained()->onDelete('cascade');
            }
            if (!Schema::hasColumn('stock_ins', 'quantity')) {
                $table->integer('quantity')->default(0)->after('product_id');
            }
            if (!Schema::hasColumn('stock_ins', 'supplier')) {
                $table->string('supplier')->nullable()->after('quantity');
            }
            if (!Schema::hasColumn('stock_ins', 'notes')) {
                $table->text('notes')->nullable()->after('supplier');
            }
            if (!Schema::hasColumn('stock_ins', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('notes')->constrained()->onDelete('cascade');
            }
            if (!Schema::hasColumn('stock_ins', 'date')) {
                $table->date('date')->nullable()->after('user_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_ins', function (Blueprint $table) {
            if (Schema::hasColumn('stock_ins', 'date')) {
                $table->dropColumn('date');
            }
            if (Schema::hasColumn('stock_ins', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
            if (Schema::hasColumn('stock_ins', 'notes')) {
                $table->dropColumn('notes');
            }
            if (Schema::hasColumn('stock_ins', 'supplier')) {
                $table->dropColumn('supplier');
            }
            if (Schema::hasColumn('stock_ins', 'quantity')) {
                $table->dropColumn('quantity');
            }
            if (Schema::hasColumn('stock_ins', 'product_id')) {
                $table->dropForeign(['product_id']);
                $table->dropColumn('product_id');
            }
        });
    }
};
