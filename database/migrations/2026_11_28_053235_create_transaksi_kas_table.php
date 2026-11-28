<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi_kas', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();
            $table->date('tanggal');
            $table->string('keterangan', 150);
            $table->enum('kategori', ['Pemasukan', 'Pengeluaran']);
            $table->integer('nominal');
            $table->timestamps();
        });

        DB::table('transaksi_kas')->insert([
            [
                'kode'       => 'TRX-001',
                'tanggal'    => '2026-11-01',
                'keterangan' => 'Iuran Kas Anggota Bulan November',
                'kategori'   => 'Pemasukan',
                'nominal'    => 1500000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode'       => 'TRX-002',
                'tanggal'    => '2026-11-05',
                'keterangan' => 'Pembelian Spanduk & ATK Workshop Laravel',
                'kategori'   => 'Pengeluaran',
                'nominal'    => 450000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode'       => 'TRX-003',
                'tanggal'    => '2026-11-10',
                'keterangan' => 'Dana Sponsorship Seminar Nasional IT',
                'kategori'   => 'Pemasukan',
                'nominal'    => 3000000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode'       => 'TRX-004',
                'tanggal'    => '2026-11-14',
                'keterangan' => 'Konsumsi Pemateri dan Panitia Workshop',
                'kategori'   => 'Pengeluaran',
                'nominal'    => 850000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode'       => 'TRX-005',
                'tanggal'    => '2026-11-18',
                'keterangan' => 'Sewa Peralatan Sound System & Dokumentasi',
                'kategori'   => 'Pengeluaran',
                'nominal'    => 600000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_kas');
    }
};