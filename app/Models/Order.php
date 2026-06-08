<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_pelanggan', 
        'total_harga', 
        'status_pesanan', 
        'tipe_pesanan'
    ];

    // Relasi: Satu Nota Pesanan (Order) punya BANYAK detail item pesanan
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}