<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Booking;

// Rute Halaman Depan (Katalog Barang dengan Pencarian & Filter)
Route::get('/', function (Request $request) {
    $query = Item::query();

    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    if ($request->filled('category')) {
        $query->where('category', $request->category);
    }

    $items = $query->latest()->get();
    return view('welcome', compact('items'));
});

// Rute Dashboard Pelanggan (Riwayat Pesanan)
Route::get('/dashboard', function () {
    $bookings = Booking::with('item')->where('user_id', auth()->id())->latest()->get();
    return view('dashboard', compact('bookings'));
})->middleware(['auth', 'verified'])->name('dashboard');

// Kumpulan Rute yang wajib Login dulu
Route::middleware('auth')->group(function () {
    
    // Rute untuk melihat detail barang & memproses sewa
    Route::get('/item/{id}', [BookingController::class, 'show'])->name('item.detail');
    Route::post('/item/{id}/book', [BookingController::class, 'store'])->name('item.book');

    // Rute Pembayaran
    Route::get('/payment/{id}', [PaymentController::class, 'create'])->name('payment.create');
    Route::post('/payment/{id}', [PaymentController::class, 'store'])->name('payment.store');

    // Rute Cetak Invoice (Struk)
    Route::get('/invoice/{id}', [BookingController::class, 'invoice'])->name('invoice.print');

    // Rute Profile bawaan Laravel Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';