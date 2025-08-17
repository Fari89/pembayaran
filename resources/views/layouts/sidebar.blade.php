<div>
    <!-- Overlay mobile -->
    <div x-show="open" class="fixed inset-0 bg-black bg-opacity-40 z-30 lg:hidden"
         @click="open = false"></div>

    <!-- Sidebar -->
    <div :class="open ? 'translate-x-0' : '-translate-x-full'"
         class="fixed lg:static z-40 w-64 bg-gray-100 text-white min-h-screen p-6 flex flex-col shadow-lg
                transform transition-transform duration-300 ease-in-out lg:translate-x-0">

        <!-- Logo -->
        <div class="flex items-center mb-10">
            <svg class="h-8 w-8  text-amber-900" xmlns="http://www.w3.org/2000/svg" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.182 1.765.707 1.765H17m0-.979a3 3 0 110 5.958A3 3 0 0117 18zm0-5a3 3 0 100 6A3 3 0 0017 13z"/>
            </svg>
            <h1 class="ml-3 text-2xl   text-amber-900 font-bold ">Coto Gowata</h1>
        </div>

        <!-- Nav links -->
        <nav class="flex-1 space-y-2">
            {{-- <a href="{{ route('dashboard') }}"
               class="flex items-center py-3 px-4 rounded-lg transition-all duration-200 
                      hover:bg-gray-700 hover:text-indigo-400 
                      @if(request()->routeIs('dashboard')) bg-gray-700 text-indigo-400 @endif">
                <svg class="h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M16 8l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2M5 11a7 7 0 0114 0v1a7 7 0 01-14 0v-1z"/>
                </svg>
                Dashboard
            </a> --}}

            <a href="{{ route('pembayaran') }}"
               class="flex items-center py-3 px-4 rounded-lg transition-all duration-200 
                      hover:bg-gray-200 hover: text-amber-900 
                      @if(request()->routeIs('pembayaran')) bg-gray-100  text-amber-900 @endif">
                <svg class="h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 8c1.657 0 3 .895 3 2s-1.343 2-3 2-3-.895-3-2 1.343-2 3-2zM9 13v1m0 3v1m0-4.5c0-.825.291-1.579.778-2.146M15 13v1m0 3v1m0-4.5c0-.825-.291-1.579-.778-2.146M12 11c1.657 0 3 .895 3 2s-1.343 2-3 2-3-.895-3-2 1.343-2 3-2z"/>
                </svg>
                Pembayaran
            </a>

            <a href="{{ route('menu.index') }}"
               class="flex items-center py-3 px-4 rounded-lg transition-all duration-200 
                      hover:bg-gray-200 hover: text-amber-900 
                      @if(request()->routeIs('menu.*')) bg-gray-100  text-amber-900 @endif">
                <svg class="h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                Manajemen Menu
            </a>
        </nav>
        
    </div>
</div>
