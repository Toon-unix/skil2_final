<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {

            $table->id('productId');

            $table->float('price');
            $table->string('description')->nullable();

            $table->dateTime('dateBoughtIn')->nullable();
            $table->date('expiryDate')->nullable();

            $table->foreignId('productTypeId')
                ->constrained('product_types', 'productTypeId')
                ->restrictOnDelete();

            $table->foreignId('wareHouseId')
                ->constrained('warehouses', 'wareHouseId')
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
