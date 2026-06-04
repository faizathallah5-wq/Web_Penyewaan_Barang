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
    Schema::create('payments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
        $table->decimal('amount', 10, 2);
        // Tipe pembayaran: dp+deposit, pelunasan, denda_tambahan, refund
        $table->enum('payment_type', ['dp_deposit', 'full_payment', 'extra_fine', 'refund']);
        $table->string('payment_proof')->nullable(); // Foto bukti transfer
        $table->enum('status', ['pending', 'verified', 'failed'])->default('pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
