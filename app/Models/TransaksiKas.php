<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiKas extends Model
{
    protected $table = 'transaksi_kas';
    protected $fillable = ['kode', 'tanggal', 'keterangan', 'kategori', 'nominal'];
}