<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_products', function (Blueprint $table) {

            $table->id('userProductId');

            $table->date('purchaseDate')->nullable();
            $table->boolean('isPurchase')->default(false);

            $table->foreignId('userId')
                ->constrained('users', 'userId')
                ->cascadeOnDelete();

            $table->foreignId('productId')
                ->nullable()
                ->constrained('products', 'productId')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_products');
    }
};
