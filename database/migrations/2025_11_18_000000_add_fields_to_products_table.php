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
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                if (!Schema::hasColumn('products', 'name')) {
                    $table->string('name')->after('id');
                }
                if (!Schema::hasColumn('products', 'stock')) {
                    $table->integer('stock')->default(0)->after('name');
                }
                if (!Schema::hasColumn('products', 'price')) {
                    $table->decimal('price', 15, 2)->default(0)->after('stock');
                }
            });
        } else {
            Schema::create('products', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->integer('stock')->default(0);
                $table->decimal('price', 15, 2)->default(0);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                if (Schema::hasColumn('products', 'price')) {
                    $table->dropColumn('price');
                }
                if (Schema::hasColumn('products', 'stock')) {
                    $table->dropColumn('stock');
                }
                if (Schema::hasColumn('products', 'name')) {
                    $table->dropColumn('name');
                }
            });
        }
    }
};
