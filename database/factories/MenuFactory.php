<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MenuFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        // Daftar lauk pauk Nasi Padang
        $daftarMenu = [
            'Rendang Daging', 'Ayam Pop', 'Ayam Bakar', 'Dendeng Batokok', 
            'Gulai Tunjang', 'Gulai Cincang', 'Ayam Gulai', 'Ikan Bakar', 
            'Telur Dadar', 'Sayur Nangka', 'Daun Singkong', 'Sambal Ijo',
            'Es Teh Manis', 'Es Jeruk', 'Kopi Hitam'
        ];

        // Ambil satu nama menu secara acak
        $namaMenu = $this->faker->unique()->randomElement($daftarMenu);

        // Menentukan kategori secara otomatis berdasarkan nama menu
        $kategori = 'lauk';
        if (in_array($namaMenu, ['Sayur Nangka', 'Daun Singkong', 'Sambal Ijo'])) {
            $kategori = 'sayur';
        } elseif (in_array($namaMenu, ['Es Teh Manis', 'Es Jeruk', 'Kopi Hitam'])) {
            $kategori = 'minuman';
        }

        return [
            'nama_menu' => $namaMenu,
            'deskripsi' => $this->faker->sentence(5), // Bikin deskripsi dummy 5 kata
            'kategori' => $kategori,
            'harga' => $this->faker->numberBetween(5, 30) * 1000, // Harga acak kelipatan ribuan (5.000 - 30.000)
            'is_available' => true,
        ];
    }
}
