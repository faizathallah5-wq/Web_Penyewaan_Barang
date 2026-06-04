<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->date('return_date')->nullable()->after('end_date');
            $table->integer('late_fee')->default(0)->after('return_date');
            $table->boolean('is_deposit_returned')->default(false)->after('late_fee');
            $table->text('condition_notes')->nullable()->after('is_deposit_returned');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['return_date', 'late_fee', 'is_deposit_returned', 'condition_notes']);
        });
    }
};