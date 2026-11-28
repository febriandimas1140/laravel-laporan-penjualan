<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenjualanToko extends Model
{
    protected $fillable = ['kode_nota', 'tanggal', 'nama_barang', 'kategori', 'qty', 'harga', 'subtotal'];
}