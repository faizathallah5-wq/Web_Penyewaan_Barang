<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Booking;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    // 1. Menampilkan detail barang dan form sewa
    public function show(string $id)
    {
        $item = Item::findOrFail($id);
        return view('item-detail', compact('item'));
    }

    // 2. Memproses pengajuan sewa dengan validasi jadwal
    public function store(Request $request,string $id)
    {
        // Validasi input tanggal dari user
        $request->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
        ], [
            'start_date.after_or_equal' => 'Tanggal sewa tidak boleh di masa lalu.',
            'end_date.after_or_equal' => 'Tanggal pengembalian harus setelah atau sama dengan tanggal mulai.',
        ]);

        $item = Item::findOrFail($id);

        // --- LOGIKA VALIDASI STOK (Mencegah Double Booking) ---
        $isBooked = Booking::where('item_id', $id)
            ->whereIn('status', ['pending', 'active']) // Hanya cek barang yang belum dikembalikan
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_date', [$request->start_date, $request->end_date])
                      ->orWhereBetween('end_date', [$request->start_date, $request->end_date])
                      ->orWhere(function ($q) use ($request) {
                          $q->where('start_date', '<=', $request->start_date)
                            ->where('end_date', '>=', $request->end_date);
                      });
            })->exists();

        // Jika jadwal bertabrakan, kembalikan pesan error ke form
        if ($isBooked) {
            return back()
                ->withErrors(['start_date' => 'Maaf, barang ini sudah dipesan orang lain pada rentang tanggal tersebut. Silakan pilih tanggal lain.'])
                ->withInput();
        }
        // ------------------------------------------------------

        // Hitung durasi sewa
        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);
        $days = $start->diffInDays($end);
        
        // Jika dipinjam dan dikembalikan di hari yang sama, dihitung 1 hari
        if ($days == 0) {
            $days = 1;
        }

        // Hitung total harga dan DP (50%)
        $totalRent = $days * $item->rental_price_per_day;
        $dpAmount = $totalRent * 0.5;

        // Simpan data pesanan ke database
        Booking::create([
            'user_id' => auth()->id(),
            'item_id' => $item->id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'total_rent_price' => $totalRent,
            'dp_amount' => $dpAmount,
            'deposit_amount' => $item->deposit_amount,
            'status' => 'pending',
        ]);

        return redirect('/dashboard')->with('success', 'Pesanan berhasil dibuat! Silakan unggah bukti transfer pembayaran.');
    }
    // 3. Menampilkan dan mencetak Invoice
    public function invoice(string $id)
    {
        $booking = Booking::with(['user', 'item'])->findOrFail($id);
        
        return view('invoice', compact('booking'));
    }
}