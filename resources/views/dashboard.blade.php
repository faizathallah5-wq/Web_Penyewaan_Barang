<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard & Pesanan Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
                    <p class="font-bold">Berhasil!</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif
            <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                @endif

            <div class="mb-8">
                @foreach($bookings as $booking)
                    @if($booking->status == 'pending')
                        <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-4 rounded shadow-sm">
                            <p class="text-yellow-800 font-bold">Perhatian: Pesanan {{ $booking->item->name }} Menunggu Pembayaran!</p>
                            <p class="text-yellow-700 text-sm">Silakan lakukan transfer agar barang segera diproses oleh Admin.</p>
                        </div>
                    @elseif($booking->status == 'active')
                        <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-4 rounded shadow-sm">
                            <p class="text-green-800 font-bold">Hore! Pesanan {{ $booking->item->name }} Sudah Aktif.</p>
                            <p class="text-green-700 text-sm">Barang siap diambil atau dalam proses pengiriman.</p>
                        </div>
                    @endif
                @endforeach
            </div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                ...

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-extrabold mb-4 border-b pb-2">Riwayat Sewa Barang</h3>

                    @if($bookings->isEmpty())
                        <p class="text-gray-500 italic">Kamu belum pernah menyewa barang apa pun. Yuk lihat katalog!</p>
                        <a href="{{ url('/') }}" class="mt-4 inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition">Lihat Katalog</a>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-100 text-gray-600 text-sm uppercase tracking-wider border-b">
                                        <th class="px-4 py-3">Nama Barang</th>
                                        <th class="px-4 py-3">Tanggal Sewa</th>
                                        <th class="px-4 py-3">Total Harga</th>
                                        <th class="px-4 py-3">Status</th>
                                        <th class="px-4 py-3 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="text-gray-700 text-sm">
                                    @foreach($bookings as $booking)
                                        <tr class="border-b hover:bg-gray-50">
                                            <td class="px-4 py-3 font-semibold">{{ $booking->item->name }}</td>
                                            <td class="px-4 py-3">
                                                {{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }} s/d 
                                                {{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}
                                            </td>
                                            <td class="px-4 py-3 font-bold text-blue-600">
                                                Rp {{ number_format($booking->total_rent_price, 0, ',', '.') }}
                                            </td>
                                            <td class="px-4 py-3">
                                                <span class="px-3 py-1 rounded-full text-xs font-bold 
                                                    {{ $booking->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                    {{ $booking->status == 'active' ? 'bg-green-100 text-green-800' : '' }}
                                                    {{ $booking->status == 'returned' ? 'bg-blue-100 text-blue-800' : '' }}
                                                    {{ $booking->status == 'completed' ? 'bg-gray-100 text-gray-600' : '' }}
                                                ">
                                                    {{ strtoupper($booking->status) }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                @if($booking->status == 'pending')
                                                    <a href="{{ route('payment.create', $booking->id) }}" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-1.5 px-3 rounded transition shadow-sm inline-block">
                                                        Bayar Sekarang
                                                    </a>
                                                @else
                                                    <span class="text-gray-400 text-xs italic">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>