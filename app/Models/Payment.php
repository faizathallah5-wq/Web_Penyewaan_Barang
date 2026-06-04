<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    // Membuka semua kolom agar bisa diisi data
    protected $guarded = [];

    // Relasi balik ke tabel Booking
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}