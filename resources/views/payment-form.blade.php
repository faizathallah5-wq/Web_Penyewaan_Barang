<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Konfirmasi Pembayaran') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <h3 class="text-xl font-bold mb-4 text-gray-900 border-b pb-2">Informasi Transfer</h3>
                
                <div class="bg-blue-50 border border-blue-200 p-4 rounded-lg mb-6 text-sm text-gray-700">
                    <p class="mb-2 font-semibold text-blue-800">Silakan lakukan transfer ke rekening berikut:</p>
                    <ul class="list-disc ml-5 space-y-1 font-mono">
                        <li>Bank: BCA</li>
                        <li>Nomor Rekening: 1234567890</li>
                        <li>Atas Nama: PT Sewa Elektronik Indonesia</li>
                    </ul>
                    <hr class="my-3 border-blue-200">
                    <p class="font-semibold text-gray-900">Total yang harus dibayar (DP 50% + Deposit):</p>
                    <p class="text-2xl font-extrabold text-blue-600 mt-1">Rp {{ number_format($totalBill, 0, ',', '.') }}</p>
                </div>

                <form action="{{ route('payment.store', $booking->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    <div>
                        <label for="payment_proof" class="block font-semibold text-gray-700 mb-1">Unggah Bukti Transfer</label>
                        <input type="file" name="payment_proof" id="payment_proof" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" required>
                        <p class="text-xs text-gray-500 mt-1">Format: JPG, JPEG, PNG. Maksimal 2MB.</p>
                        
                        @error('payment_proof')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t">
                        <a href="{{ url('/dashboard') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2 px-4 rounded-lg transition">Batal</a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-5 rounded-lg transition shadow-md">
                            Kirim Bukti Pembayaran
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>