<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Barang & Form Sewa') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col md:flex-row gap-8">
                
                <div class="w-full md:w-1/2">
                    @if($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-full h-80 object-cover rounded-lg shadow-md mb-4">
                    @else
                        <div class="w-full h-80 bg-gray-200 flex items-center justify-center rounded-lg shadow-md mb-4 text-gray-500">Tidak ada gambar</div>
                    @endif
                    
                    <span class="text-xs font-bold uppercase tracking-wider text-blue-600">{{ $item->category }}</span>
                    <h3 class="text-3xl font-bold mb-2 mt-1">{{ $item->name }}</h3>
                    <p class="text-gray-600 mb-6">{{ $item->description }}</p>
                    
                    <div class="bg-blue-50 p-5 rounded-lg border border-blue-100">
                        <p class="text-sm text-gray-500">Harga Sewa</p>
                        <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($item->rental_price_per_day, 0, ',', '.') }} <span class="text-sm font-normal text-gray-500">/ hari</span></p>
                        <hr class="my-3 border-blue-200">
                        <p class="text-sm text-gray-500">Uang Jaminan (Deposit)</p>
                        <p class="text-lg font-semibold text-gray-800">Rp {{ number_format($item->deposit_amount, 0, ',', '.') }}</p>
                    </div>
                </div>

                <div class="w-full md:w-1/2">
                    <h4 class="text-xl font-bold mb-6 border-b pb-2">Tentukan Tanggal Sewa</h4>
                    
                    @if ($errors->any())
                        <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6">
                            <ul class="list-disc ml-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('item.book', $item->id) }}" method="POST" class="space-y-5">
                        @csrf
                        <div>
                            <label for="start_date" class="block font-semibold text-gray-700 mb-1">Tanggal Mulai Peminjaman</label>
                            <input type="date" name="start_date" id="start_date" class="block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm" required>
                        </div>
                        
                        <div>
                            <label for="end_date" class="block font-semibold text-gray-700 mb-1">Tanggal Pengembalian</label>
                            <input type="date" name="end_date" id="end_date" class="block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm" required>
                        </div>
                        
                        <div class="pt-6">
                            <button type="submit" class="w-full bg-gray-900 hover:bg-gray-800 text-white font-bold py-3 px-4 rounded-lg transition text-lg shadow-md">
                                Ajukan Sewa Sekarang
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>