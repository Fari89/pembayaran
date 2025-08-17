@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-6 sm:mb-8 text-center">Manajemen Menu</h2>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline text-center">{{ session('success') }}</span>
        </div>
    @endif

    <div class="flex flex-col sm:flex-row items-center justify-between mb-4">
        <h3 class="text-xl font-semibold text-gray-700 mb-2 sm:mb-0">Daftar Menu</h3>
        <a href="{{ route('menu.create') }}" class="w-full sm:w-auto text-center bg-blue-600 text-white font-bold py-2 px-4 rounded-xl transition-colors duration-200 hover:bg-blue-700">
            Tambah Menu Baru
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gambar</th>
                    <th class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                    <th class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden md:table-cell">Deskripsi</th>
                    <th class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                    <th class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($menu as $menu)
                    <tr>
                        <td class="px-3 sm:px-6 py-4 whitespace-nowrap">
                            <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->nama }}" class="h-10 w-10 rounded-full object-cover">
                        </td>
                        <td class="px-3 sm:px-6 py-4 font-medium text-gray-900 break-words">
                            {{ $menu->nama }}
                        </td>
                        <td class="px-3 sm:px-6 py-4 text-gray-500 hidden md:table-cell max-w-xs break-words">
                            {{ Str::limit($menu->deskripsi, 50) }}
                        </td>
                        <td class="px-3 sm:px-6 py-4 whitespace-nowrap text-gray-900">Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                        <td class="px-3 sm:px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('menu.edit', $menu->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-1 sm:mr-2">Edit</a>
                            <form action="{{ route('menu.destroy', $menu->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Apakah Anda yakin ingin menghapus menu ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection