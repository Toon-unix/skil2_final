<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->foreign('productTypeId')
                ->references('productTypeId')
                ->on('product_types')
                ->restrictOnDelete();

            $table->foreign('wareHouseId')
                ->references('wareHouseId')
                ->on('warehouses')
                ->cascadeOnDelete();
        });

        Schema::table('user_products', function (Blueprint $table) {
            $table->foreign('productId')
                ->references('productId')
                ->on('products')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('user_products', function (Blueprint $table) {
            $table->dropForeign(['productId']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['productTypeId']);
            $table->dropForeign(['wareHouseId']);
        });
    }
};
