<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Pembayaran Makanan')</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 font-sans antialiased flex min-h-full">

    <div x-data="{ open: false }" class="flex w-full">
        <!-- Sidebar -->
        @include('layouts.sidebar')

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Topbar (mobile only) -->
            <header class="bg-white shadow px-6 py-4 flex items-center justify-between lg:hidden">
                <h2 class="text-lg font-bold text-gray-800">Kasir Coto Gowata</h2>
                <button @click="open = !open"
                        class="p-2 rounded-md text-gray-700 hover:bg-gray-200 focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-6 lg:p-8">
                @yield('content')
            </main>
        </div>
    </div>

    @vite('resources/js/app.js')
    @stack('scripts')
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</body>
</html>
