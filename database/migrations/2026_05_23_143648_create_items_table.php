<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('category', ['iphone', 'ps', 'kamera']);
            $table->text('description');
            $table->decimal('rental_price_per_day', 10, 2);
            $table->decimal('deposit_amount', 10, 2);
            $table->string('image')->nullable();
            $table->integer('stock')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};