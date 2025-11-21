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
        Schema::table('stock_outs', function (Blueprint $table) {
            if (!Schema::hasColumn('stock_outs', 'product_id')) {
                $table->foreignId('product_id')->nullable()->after('id')->constrained()->onDelete('cascade');
            }
            if (!Schema::hasColumn('stock_outs', 'quantity')) {
                $table->integer('quantity')->default(0)->after('product_id');
            }
            if (!Schema::hasColumn('stock_outs', 'destination')) {
                $table->string('destination')->nullable()->after('quantity');
            }
            if (!Schema::hasColumn('stock_outs', 'notes')) {
                $table->text('notes')->nullable()->after('destination');
            }
            if (!Schema::hasColumn('stock_outs', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('notes')->constrained()->onDelete('cascade');
            }
            if (!Schema::hasColumn('stock_outs', 'date')) {
                $table->date('date')->nullable()->after('user_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_outs', function (Blueprint $table) {
            if (Schema::hasColumn('stock_outs', 'date')) {
                $table->dropColumn('date');
            }
            if (Schema::hasColumn('stock_outs', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
            if (Schema::hasColumn('stock_outs', 'notes')) {
                $table->dropColumn('notes');
            }
            if (Schema::hasColumn('stock_outs', 'destination')) {
                $table->dropColumn('destination');
            }
            if (Schema::hasColumn('stock_outs', 'quantity')) {
                $table->dropColumn('quantity');
            }
            if (Schema::hasColumn('stock_outs', 'product_id')) {
                $table->dropForeign(['product_id']);
                $table->dropColumn('product_id');
            }
        });
    }
};
