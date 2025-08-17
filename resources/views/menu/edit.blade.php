@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Judul -->
    <h2 class="text-3xl font-extrabold text-gray-800 mb-8 text-center">
         Edit Menu: <span class="text-blue-600">{{ $menu->nama }}</span>
    </h2>

    <!-- Card Form -->
    <div class="bg-white p-6 sm:p-8 rounded-2xl shadow-lg border border-gray-100">
        <form action="{{ route('menu.update', $menu->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Nama Menu -->
            <div>
                <label for="nama" class="block text-gray-700 font-semibold mb-2">Nama Menu</label>
                <input type="text" name="nama" id="nama" value="{{ $menu->nama }}"
                       class="w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 px-4 py-2 text-gray-700"
                       required>
            </div>

            <!-- Deskripsi -->
            <div>
                <label for="deskripsi" class="block text-gray-700 font-semibold mb-2">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="3"
                          class="w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 px-4 py-2 text-gray-700">{{ $menu->deskripsi }}</textarea>
            </div>

            <!-- Harga -->
            <div>
                <label for="harga" class="block text-gray-700 font-semibold mb-2">Harga</label>
                <input type="number" name="harga" id="harga" value="{{ $menu->harga }}" step="0.01"
                       class="w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 px-4 py-2 text-gray-700"
                       required>
            </div>

            <!-- Gambar -->
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Gambar Saat Ini</label>
                <div class="flex items-center gap-4 mb-3">
                    <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->nama }}"
                         class="h-24 w-24 object-cover rounded-lg shadow border border-gray-200">
                </div>

                <label for="gambar_baru" class="block text-gray-700 font-semibold mb-2">Pilih Gambar Baru (Opsional)</label>
                <input type="file" name="gambar" id="gambar_baru"
                       class="w-full text-gray-700 file:mr-4 file:py-2 file:px-4 
                              file:rounded-xl file:border-0 
                              file:text-sm file:font-semibold
                              file:bg-blue-50 file:text-blue-600
                              hover:file:bg-blue-100 cursor-pointer">
            </div>

            <!-- Tombol -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-4">
                <button type="submit"
                        class="w-full sm:w-auto bg-blue-600 text-white font-bold py-2 px-6 rounded-xl 
                               transition-all duration-200 hover:bg-blue-700 hover:scale-[1.02] 
                               focus:outline-none focus:ring-2 focus:ring-blue-400">
                     Perbarui Menu
                </button>
                <a href="{{ route('menu.index') }}"
                   class="w-full sm:w-auto text-center font-semibold py-2 px-6 rounded-xl border border-gray-300 
                          text-gray-600 hover:text-gray-800 hover:border-gray-400 transition-colors duration-200">
                    ❌ Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
