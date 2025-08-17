@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Daftar Menu -->
        <div class="lg:col-span-2">
            <h2 class="text-3xl font-extrabold mb-6 text-gray-800">🍴 Daftar Menu</h2>
            <div id="daftar-menu" 
                class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-4 gap-6">
                @foreach ($menu as $menu)
                    @include('komponen.cart', ['menu' => $menu])
                @endforeach
            </div>
        </div>

        <!-- Keranjang -->
        <div class="lg:col-span-1">
            <div id="keranjang" class="bg-white p-6 rounded-2xl shadow-lg sticky top-8 border border-gray-100">
                <h2 class="text-2xl font-bold mb-6 text-gray-800 flex items-center gap-2">
                    Keranjang Belanja 🛒
                </h2>

                <div id="item-keranjang" class="space-y-4 max-h-[400px] overflow-y-auto pr-2">
                    <p id="keranjang-kosong" class="text-gray-500 text-center">Keranjang masih kosong.</p>
                </div>

                <!-- Total -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <div class="flex justify-between items-center font-bold text-xl text-gray-900">
                        <span>Total:</span>
                        <span id="total-harga">Rp 0</span>
                    </div>
                </div>

                <!-- Tombol bayar -->
                <button id="tombol-bayar" 
                    class="w-full mt-6 bg-white-600 text-white font-extrabold py-3 rounded-xl 
                           transition-all duration-200 hover:bg-white-700 hover:scale-[1.02] 
                           focus:outline-none focus:ring-2 focus:ring-white-500 disabled:opacity-50 disabled:cursor-not-allowed">
                    
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    let keranjang = {};
    const totalHargaEl = document.getElementById('total-harga');
    const itemKeranjangEl = document.getElementById('item-keranjang');
    const tombolBayar = document.getElementById('tombol-bayar');
    const keranjangKosongMsg = document.getElementById('keranjang-kosong');

    function updateTotal() {
        let total = 0;
        for (const menuId in keranjang) {
            total += keranjang[menuId].harga * keranjang[menuId].jumlah;
        }
        totalHargaEl.textContent = `Rp ${total.toLocaleString('id-ID')}`;
    }

    function renderKeranjang() {
        itemKeranjangEl.innerHTML = '';
        if (Object.keys(keranjang).length === 0) {
            keranjangKosongMsg.style.display = 'block';
            tombolBayar.disabled = true;
        } else {
            keranjangKosongMsg.style.display = 'none';
            tombolBayar.disabled = false;

            for (const menuId in keranjang) {
                const item = keranjang[menuId];
                const itemDiv = document.createElement('div');
                itemDiv.classList.add(
                    'flex','justify-between','items-center','text-sm',
                    'bg-gray-50','rounded-lg','px-3','py-2','shadow-sm'
                );
                itemDiv.innerHTML = `
                    <div class="flex-1">
                        <p class="font-semibold text-gray-700">${item.nama}</p>
                        <p class="text-gray-500">Rp ${item.harga.toLocaleString('id-ID')}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button class="kurang-item text-red-600 font-bold" data-id="${item.id}">−</button>
                        <span class="font-bold text-gray-900">${item.jumlah}x</span>
                        <button class="tambah-item text-green-600 font-bold" data-id="${item.id}">+</button>
                    </div>
                `;
                itemKeranjangEl.appendChild(itemDiv);
            }
        }
    }

    // Tambah menu dari daftar
    document.getElementById('daftar-menu').addEventListener('click', function (event) {
        const button = event.target.closest('.tambah-menu');
        if (button) {
            const menuId = button.dataset.menuId;
            const menuNama = button.dataset.menuNama;
            const menuHarga = parseFloat(button.dataset.menuHarga);

            if (keranjang[menuId]) {
                keranjang[menuId].jumlah++;
            } else {
                keranjang[menuId] = {
                    id: menuId,
                    nama: menuNama,
                    harga: menuHarga,
                    jumlah: 1
                };
            }
            renderKeranjang();
            updateTotal();
        }
    });

    // Tambah/Kurang dari keranjang
    itemKeranjangEl.addEventListener('click', function (event) {
        if (event.target.classList.contains('tambah-item')) {
            const id = event.target.dataset.id;
            keranjang[id].jumlah++;
            renderKeranjang();
            updateTotal();
        }
        if (event.target.classList.contains('kurang-item')) {
            const id = event.target.dataset.id;
            if (keranjang[id].jumlah > 1) {
                keranjang[id].jumlah--;
            } else {
                delete keranjang[id];
            }
            renderKeranjang();
            updateTotal();
        }
    });

    // Proses pembayaran
    tombolBayar.addEventListener('click', async function () {
        if (Object.keys(keranjang).length === 0) {
            alert('Keranjang belanja kosong!');
            return;
        }

        const items = Object.values(keranjang).map(item => ({
            id: item.id,
            jumlah: item.jumlah
        }));

        const totalHarga = Object.values(keranjang).reduce((sum, item) => sum + (item.harga * item.jumlah), 0);
        
        try {
            const response = await fetch('{{ route('api.pembayaran') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    items: items,
                    total_harga: totalHarga
                })
            });

            const result = await response.json();

            if (response.ok) {
                alert(result.message);
                window.location.href = result.redirect_url;
            } else {
                alert('Gagal: ' + result.message);
            }
        } catch (error) {
            alert('Terjadi kesalahan saat memproses pembayaran. Silakan coba lagi.');
        }
    });

    renderKeranjang();
});
</script>
@endpush
