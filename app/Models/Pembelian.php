<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembelian extends Model
{
    use HasFactory;

    protected $table = 'pembelian';

    protected $fillable = [
        'no_bukti_pembelian',
        'tanggal_pembelian',
        'supplier_id',
        'total_bayar',
    ];

    public function supplier()
    {
        return $this->belongsTo(Suplier::class, 'supplier_id');
    }
}
