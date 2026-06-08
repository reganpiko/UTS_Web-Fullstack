<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu; // Jangan lupa memanggil Model Menu di sini

class MenuController extends Controller
{
    // Fungsi untuk menampilkan semua daftar menu
    public function index()
    {
        // Manajer (Controller) menyuruh Pelayan (Model Menu) mengambil semua data
        $menus = Menu::all();

        // Karena kamu sedang fokus di backend, kita kembalikan datanya dalam bentuk JSON (biasa dipakai untuk API)
        return response()->json([
            'pesan' => 'Berhasil mengambil daftar menu Nasi Padang',
            'data' => $menus
        ]);
    }

    // Fungsi untuk melihat detail satu menu spesifik
    public function show($id)
    {
        // Mencari menu berdasarkan ID
        $menu = Menu::find($id);

        if (!$menu) {
            return response()->json(['pesan' => 'Menu tidak ditemukan!'], 404);
        }

        return response()->json([
            'pesan' => 'Detail menu berhasil diambil',
            'data' => $menu
        ]);
    }
}