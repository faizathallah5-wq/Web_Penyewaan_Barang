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
    Schema::create('return_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
        $table->date('return_date');
        $table->string('tenant_photo_proof'); // Foto bukti dari penyewa
        $table->text('admin_notes')->nullable(); // Catatan admin jika ada kerusakan
        $table->decimal('fine_amount', 10, 2)->default(0); // Jumlah denda
        $table->enum('status', ['pending_inspection', 'inspected', 'resolved'])->default('pending_inspection');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('return_logs');
    }
};
