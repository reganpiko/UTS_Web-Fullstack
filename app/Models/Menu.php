<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    // Menentukan kolom mana saja yang BOLEH diisi (Mass Assignment)
    protected $fillable = [
        'nama_menu', 
        'deskripsi', 
        'kategori', 
        'harga', 
        'is_available'
    ];

    // Relasi: Satu menu bisa ada di banyak pesanan (order_items)
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}