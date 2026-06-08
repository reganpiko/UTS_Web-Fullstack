<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 
        'menu_id', 
        'jumlah', 
        'subtotal'
    ];

    // Relasi: Detail item ini milik 1 Nota (Order) tertentu
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Relasi: Detail item ini merujuk ke 1 Lauk (Menu) tertentu
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}