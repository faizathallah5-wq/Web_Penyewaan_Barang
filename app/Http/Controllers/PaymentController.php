<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // Menampilkan halaman upload bukti transfer
    public function create(string $id)
    {
        $booking = Booking::findOrFail($id);

        // Pastikan hanya pemilik pesanan yang bisa akses dan statusnya masih pending
        if ($booking->user_id !== auth()->id() || $booking->status !== 'pending') {
            abort(403, 'Akses tidak diizinkan.');
        }

        // Hitung total yang harus dibayar saat ini (DP + Uang Jaminan)
        $totalBill = $booking->dp_amount + $booking->deposit_amount;

        return view('payment-form', compact('booking', 'totalBill'));
    }

    // Memproses foto bukti transfer yang diunggah
    public function store(Request $request, string $id)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'payment_proof.required' => 'Mohon unggah foto bukti transfer.',
            'payment_proof.image' => 'File harus berupa gambar.',
            'payment_proof.max' => 'Ukuran foto maksimal 2MB.',
        ]);

        $booking = Booking::findOrFail($id);

        // Simpan foto ke folder storage/app/public/payments
        $imagePath = $request->file('payment_proof')->store('payments', 'public');

        // Rekam ke tabel payments
        Payment::create([
            'booking_id' => $booking->id,
            'amount' => $booking->dp_amount + $booking->deposit_amount,
            'payment_type' => 'dp_deposit',
            'payment_proof' => $imagePath,
            'status' => 'pending', // Menunggu divalidasi oleh admin
        ]);

        return redirect('/dashboard')->with('success', 'Bukti pembayaran berhasil diunggah! Mohon tunggu verifikasi dari Admin.');
    }
}