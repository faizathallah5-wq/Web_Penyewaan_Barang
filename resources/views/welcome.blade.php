<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sewa Elektronik</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">

    <nav class="bg-white shadow-sm px-6 py-4 flex justify-between items-center">
        <h1 class="text-2xl font-extrabold text-blue-600">SewaElektronik</h1>
        <div>
            @auth
                <a href="{{ url('/dashboard') }}" class="text-gray-600 hover:text-blue-600 font-semibold">Dashboard Saya</a>
            @else
                <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600 font-semibold mr-4">Log in</a>
                <a href="{{ route('register') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg transition">Register</a>
            @endauth
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-12">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Katalog Barang Sewaan</h2>
            <p class="text-gray-600">Pilih gadget atau alat elektronik yang ingin kamu sewa hari ini.</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm mb-8 border border-gray-100">
            <form action="{{ url('/') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                <input type="text" name="search" placeholder="Cari nama barang..." class="w-full md:w-1/3 border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" value="{{ request('search') }}">
                
                <select name="category" class="w-full md:w-1/4 border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Kategori</option>
                    <option value="Laptop" {{ request('category') == 'Laptop' ? 'selected' : '' }}>Laptop</option>
                    <option value="Smartphone" {{ request('category') == 'Smartphone' ? 'selected' : '' }}>Smartphone</option>
                    <option value="Console" {{ request('category') == 'Console' ? 'selected' : '' }}>Console</option>
                </select>
                
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-blue-700 transition">Cari</button>
                <a href="{{ url('/') }}" class="text-gray-500 py-2 px-4 hover:text-gray-800 text-center flex items-center justify-center">Reset</a>
            </form>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @forelse ($items as $item)
                <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100 hover:shadow-lg transition">
                    @if($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-400">Tidak ada gambar</div>
                    @endif
                    
                    <div class="p-5">
                        <span class="text-xs font-bold uppercase tracking-wider text-blue-600">{{ $item->category }}</span>
                        <h3 class="font-bold text-xl mb-2 mt-1 text-gray-900">{{ $item->name }}</h3>
                        
                        <div class="mt-4 flex justify-between items-end">
                            <div>
                                <p class="text-sm text-gray-500">Harga sewa</p>
                                <p class="text-lg font-bold text-blue-600">Rp {{ number_format($item->rental_price_per_day, 0, ',', '.') }}<span class="text-sm text-gray-500 font-normal">/hari</span></p>
                            </div>
                            <a href="{{ route('item.detail', $item->id) }}" class="bg-gray-900 hover:bg-gray-800 text-white px-4 py-2 rounded-lg text-sm font-semibold transition text-center">Sewa</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <p class="text-gray-500 text-lg">Belum ada barang yang disewakan saat ini.</p>
                </div>
            @endforelse
        </div>
    </main>

</body>
</html>