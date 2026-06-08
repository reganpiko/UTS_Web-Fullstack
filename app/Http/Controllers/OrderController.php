<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Menu;
use Illuminate\Support\Facades\DB;


class OrderController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi input yang dikirim oleh client/frontend
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'tipe_pesanan' => 'required|string', // Contoh: Bungkus / Makan di tempat
            'items' => 'required|array', // Harus berupa daftar lauk yang dibeli
            'items.*.menu_id' => 'required|exists:menus,id', // ID menu harus ada di database
            'items.*.jumlah' => 'required|integer|min:1', // Minimal beli 1 porsi
        ]);

        // 2. Gunakan Database Transaction agar aman
        // Jika salah satu proses input gagal, seluruh data otomatis dibatalkan (tidak setengah masuk)
        DB::beginTransaction();

        try {
            // Buat nota utama terlebih dahulu
            $order = Order::create([
                'nama_pelanggan' => $request->nama_pelanggan,
                'tipe_pesanan' => $request->tipe_pesanan,
                'total_harga' => 0, // Kita set 0 dulu, dihitung di bawah
                'status_pesanan' => 'menunggu',
            ]);

            $totalHarga = 0;

            // 3. Looping untuk memasukkan lauk pauk yang dipesan ke tabel detail (order_items)
            foreach ($request->items as $item) {
                // Ambil data menu berdasarkan ID untuk mendapatkan harga aslinya
                $menu = Menu::find($item['menu_id']);
                
                // Hitung subtotal (harga lauk x jumlah porsi)
                $subtotal = $menu->harga * $item['jumlah'];
                $totalHarga += $subtotal;

                // Simpan detail item pesanan
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menu->id,
                    'jumlah' => $item['jumlah'],
                    'subtotal' => $subtotal,
                ]);
            }

            // 4. Update total harga asli yang sudah dihitung ke nota utama
            $order->update([
                'total_harga' => $totalHarga
            ]);

            // Simpan semua perubahan ke database jika tidak ada error
            DB::commit();

            return response()->json([
                'pesan' => 'Pesanan Nasi Padang berhasil dibuat!',
                'data' => $order->load('orderItems.menu') // Menampilkan hasil nota beserta detail lauknya
            ], 201);

        } catch (\Exception $e) {
            // Jika ada error di tengah jalan, batalkan semua proses
            DB::rollback();

            return response()->json([
                'pesan' => 'Gagal membuat pesanan, silahkan coba lagi.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // 1. Fungsi untuk melihat semua daftar pesanan masuk (Kasir/Admin View)
    public function index()
    {
        // Mengambil semua data order beserta detail item lauk dan info menunya
        $orders = Order::with('orderItems.menu')->latest()->get();

        return response()->json([
            'pesan' => 'Berhasil mengambil semua riwayat pesanan Nasi Padang',
            'data' => $orders
        ], 200);
    }

    // 2. Fungsi untuk mengubah status pesanan (Contoh: Menunggu -> Diproses -> Selesai)
    public function updateStatus(Request $request, $id)
    {
        // Validasi input status harus sesuai pilihan enum di migration
        $request->validate([
            'status_pesanan' => 'required|in:menunggu,diproses,selesai',
        ]);

        // Cari pesanan berdasarkan ID
        $order = Order::find($id);

        if (!$order) {
            return response()->json([
                'pesan' => 'Data pesanan tidak ditemukan!'
            ], 404);
        }

        // Update statusnya
        $order->update([
            'status_pesanan' => $request->status_pesanan
        ]);

        return response()->json([
            'pesan' => 'Status pesanan berhasil diperbarui menjadi ' . $request->status_pesanan,
            'data' => $order
        ], 200);
    }
    
    // Fungsi Edit Pesanan (Nama & Tipe)
    public function update(Request $request, $id)
    {
        $order = Order::find($id);
        $order->update([
            'nama_pelanggan' => $request->nama_pelanggan,
            'tipe_pesanan' => $request->tipe_pesanan
        ]);

        // Tambahan untuk update lauk
        if($request->menu_id && $request->jumlah) {
            $item = OrderItem::where('order_id', $id)->first();
            $menu = \App\Models\Menu::find($request->menu_id);
            
            if($item && $menu) {
                $item->update([
                    'menu_id' => $menu->id, 
                    'jumlah' => $request->jumlah, 
                    'subtotal' => $menu->harga * $request->jumlah
                ]);
                $order->update(['total_harga' => $item->subtotal]);
            }
        }

        return response()->json(['pesan' => 'Pesanan dan lauk berhasil diedit!']);
    }

    // Fungsi Hapus Pesanan
    public function destroy($id)
    {
        $order = Order::find($id);
        if (!$order) {
            return response()->json(['pesan' => 'Pesanan tidak ditemukan!'], 404);
        }

        // Hapus detail lauk dulu, baru nota utamanya
        OrderItem::where('order_id', $id)->delete();
        $order->delete();

        return response()->json(['pesan' => 'Pesanan berhasil dihapus!']);
    }
}
