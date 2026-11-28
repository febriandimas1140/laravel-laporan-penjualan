<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjualan_tokos', function (Blueprint $table) {
            $table->id();
            $table->string('kode_nota', 20)->unique();
            $table->date('tanggal');
            $table->string('nama_barang', 120);
            $table->string('kategori', 50);
            $table->integer('qty');
            $table->integer('harga');
            $table->integer('subtotal');
            $table->timestamps();
        });

        DB::table('penjualan_tokos')->insert([
            [
                'kode_nota'   => 'INV-101',
                'tanggal'     => '2026-11-20',
                'nama_barang' => 'Beras Pandan Wangi 5kg',
                'kategori'    => 'Sembako',
                'qty'         => 4,
                'harga'       => 75000,
                'subtotal'    => 300000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'kode_nota'   => 'INV-102',
                'tanggal'     => '2026-11-20',
                'nama_barang' => 'Minyak Goreng Bimoli 2L',
                'kategori'    => 'Sembako',
                'qty'         => 6,
                'harga'       => 36000,
                'subtotal'    => 216000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'kode_nota'   => 'INV-103',
                'tanggal'     => '2026-11-21',
                'nama_barang' => 'Teh Kotak Melati 300ml (Dus)',
                'kategori'    => 'Minuman',
                'qty'         => 3,
                'harga'       => 65000,
                'subtotal'    => 195000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'kode_nota'   => 'INV-104',
                'tanggal'     => '2026-11-22',
                'nama_barang' => 'Deterjen Bubuk 800gr',
                'kategori'    => 'Kebersihan',
                'qty'         => 5,
                'harga'       => 22000,
                'subtotal'    => 110000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'kode_nota'   => 'INV-105',
                'tanggal'     => '2026-11-23',
                'nama_barang' => 'Air Mineral Galon 19L',
                'kategori'    => 'Minuman',
                'qty'         => 8,
                'harga'       => 20000,
                'subtotal'    => 160000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualan_tokos');
    }
};