<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function user() { return $this->belongsTo(User::class); }
    public function item() { return $this->belongsTo(Item::class); }
    public function returnLog() { return $this->hasOne(ReturnLog::class); }
    public function payments() { return $this->hasMany(Payment::class); }
    public function payment() { return $this->hasOne(Payment::class); }
}