<div class="bg-white rounded-xl shadow-lg overflow-hidden transition-transform duration-300 hover:scale-105 transform hover:shadow-xl">
    <div class="relative w-full h-48">
        <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->nama }}" class="w-full h-full object-cover">
        <div class="absolute bottom-0 left-0 bg-black bg-opacity-60 text-white px-4 py-2 rounded-tr-lg">
            <span class="text-sm font-semibold">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
        </div>
    </div>
    <div class="p-4">
        <h3 class="text-lg font-bold text-gray-800 truncate">{{ $menu->nama }}</h3>
        <p class="text-sm text-gray-500 mb-4 h-12 overflow-hidden">{{ $menu->deskripsi }}</p>
        <button
            class="tambah-menu w-full bg-amber-900 text-white font-semibold py-2 rounded-lg transition-colors duration-200 hover:bg-amber-700 focus:outline-none focus:ring-2 focus:ring-amber-500"
            data-menu-id="{{ $menu->id }}"
            data-menu-nama="{{ $menu->nama }}"
            data-menu-harga="{{ $menu->harga }}">
            Tambah Pesanan
        </button>
    </div>
</div>