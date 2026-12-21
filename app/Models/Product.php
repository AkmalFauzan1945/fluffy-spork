<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'produk'; 
    protected $fillable = ['kode_produk', 'nama_produk', 'harga', 'stok', 'id_kategori'];
    public $timestamps = false; 
    
    public function kategori()
{
    return $this->belongsTo(Kategori::class, 'id_kategori', 'id');
}

}