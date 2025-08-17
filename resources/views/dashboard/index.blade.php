@extends('layouts.app')

@section('content')
<h2 class="text-3xl font-bold text-gray-800 mb-8">Dashboard</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div class="bg-gradient-to-br from-green-400 to-green-600 rounded-2xl shadow-lg p-6 text-white transform hover:scale-105 transition-transform duration-300">
        <div class="flex items-center">
            <svg class="h-10 w-10 opacity-75" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2-1.343-2-3-2zM9 13v1m0 3v1m0-4.5c0-.825.291-1.579.778-2.146M15 13v1m0 3v1m0-4.5c0-.825-.291-1.579-.778-2.146M12 11c1.657 0 3 .895 3 2s-1.343 2-3 2-3-.895-3-2 1.343-2 3-2z"/></svg>
            <h3 class="ml-4 text-xl font-semibold">Total Pendapatan</h3>
        </div>
        <p class="mt-4 text-4xl font-extrabold">
            Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
        </p>
        <p class="text-sm mt-2 opacity-80">Hari Ini</p>
    </div>
</div>
@endsection