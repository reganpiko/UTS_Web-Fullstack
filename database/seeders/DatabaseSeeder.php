<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Menyuruh MenuFactory mencetak 10 lauk secara acak dan memasukkannya ke database
        Menu::factory(10)->create();
    }
}
