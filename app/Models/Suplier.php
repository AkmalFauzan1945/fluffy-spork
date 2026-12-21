<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Suplier extends Model
{
    use HasFactory;

    protected $table = 'supliers';
    protected $fillable = ['kode_suplier', 'nama', 'alamat', 'no_telp'];
}