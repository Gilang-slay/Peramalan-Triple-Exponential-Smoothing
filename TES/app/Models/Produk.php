<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';
    public $timestamps = true;
    protected $guarded = ['id'];

    protected $fillable = [
        'nama_produk',
        'warna',
        'deskripsi',
        'harga',
        'stok',
        'satuan',
    ];
}
