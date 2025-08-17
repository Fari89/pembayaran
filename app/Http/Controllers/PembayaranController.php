<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\ItemPesanan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    /**
     * Menampilkan halaman pembayaran dengan daftar menu.
     */
    public function index()
    {
        $menu = Menu::all();
        return view('pembayaran.index', compact('menu'));
    }

    /**
     * Memproses data pembayaran dari frontend dan menyimpannya ke database.
     */
    public function proses(Request $request)
    {
        // Validasi data yang dikirim dari frontend
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:menu,id',
            'items.*.jumlah' => 'required|integer|min:1',
            'total_harga' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {
            // 1. Buat pesanan baru
            $pesanan = Pesanan::create([
                'total_harga' => $request->total_harga,
                'status_pembayaran' => 'berhasil',
            ]);

            // 2. Tambahkan setiap item ke pesanan
            foreach ($request->items as $item) {
                $menu = Menu::find($item['id']);

                ItemPesanan::create([
                    'pesanan_id' => $pesanan->id,
                    'menu_id' => $menu->id,
                    'jumlah' => $item['jumlah'],
                    'sub_total' => $menu->harga * $item['jumlah'],
                ]);
            }

            // 3. Buat entri pembayaran
            Pembayaran::create([
                'pesanan_id' => $pesanan->id,
                'jumlah' => $pesanan->total_harga,
                'metode_pembayaran' => 'Cash',
                'status' => 'berhasil',
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Pembayaran berhasil!',
                'redirect_url' => route('dashboard')
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Pembayaran gagal. Terjadi kesalahan.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}