<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $booking->id }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8" onload="window.print()">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-sm border border-gray-200">
        
        <div class="flex justify-between items-start border-b pb-6 mb-6">
            <div>
                <h1 class="text-3xl font-extrabold text-blue-600">SewaElektronik</h1>
                <p class="text-gray-500 mt-1">Bukti Transaksi Penyewaan</p>
            </div>
            <div class="text-right">
                <p class="font-bold text-gray-800">INVOICE #{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</p>
                <p class="text-gray-500 text-sm">Tanggal: {{ \Carbon\Carbon::parse($booking->created_at)->format('d M Y') }}</p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-8 mb-8">
            <div>
                <h3 class="font-bold text-gray-700 border-b pb-2 mb-2">Detail Pelanggan</h3>
                <p class="text-gray-800 font-semibold">{{ $booking->user->name }}</p>
                <p class="text-gray-500 text-sm">{{ $booking->user->email }}</p>
            </div>
            <div>
                <h3 class="font-bold text-gray-700 border-b pb-2 mb-2">Periode Sewa</h3>
                <p class="text-gray-800">Mulai: <span class="font-semibold">{{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }}</span></p>
                <p class="text-gray-800">Selesai: <span class="font-semibold">{{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}</span></p>
            </div>
        </div>

        <table class="w-full text-left mb-8">
            <thead>
                <tr class="bg-gray-100 text-gray-700">
                    <th class="p-3 font-bold">Barang Disewa</th>
                    <th class="p-3 font-bold text-right">Uang Jaminan</th>
                    <th class="p-3 font-bold text-right">Total Biaya Sewa</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b">
                    <td class="p-3">{{ $booking->item->name }}</td>
                    <td class="p-3 text-right">Rp {{ number_format($booking->deposit_amount, 0, ',', '.') }}</td>
                    <td class="p-3 text-right font-bold">Rp {{ number_format($booking->total_rent_price, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <div class="text-center text-sm text-gray-500 mt-12">
            <p>Terima kasih telah mempercayakan kebutuhan elektronik Anda kepada kami.</p>
            <p>Harap simpan bukti ini sebagai referensi pengambilan dan pengembalian barang.</p>
        </div>
    </div>
</body>
</html>