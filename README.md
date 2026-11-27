# Sistem Informasi Laporan Penjualan & Kas Berbasis Web (Laravel)

Aplikasi web pelaporan keuangan dan rekapitulasi penjualan harian berbasis framework **Laravel** dengan dukungan database **MySQL**, filter kategori dinamis, export **PDF (DomPDF)**, export **Excel (CSV UTF-8 BOM)**, dan cetak langsung (`@media print`).

## Identitas Pengembang
- **Nama:** Dimas Febrian
- **NIM:** 231011400818
- **Kelas:** 07TPLP019
- **Program Studi:** S1 Teknik Informatika - Universitas Pamulang

## Fitur Utama
1. Filter transaksi berdasarkan kategori secara dinamis.
2. Pratinjau (`stream`) dan unduh (`download`) laporan PDF resmi berkop surat.
3. Export data tabular ke format CSV ramah Microsoft Excel (UTF-8 BOM).
4. Halaman informasi kontak resmi (`/kontak`).

## Cara Menjalankan Proyek
1. Clone repositori ini: `git clone <url-repositori-github>`
2. Masuk ke folder proyek: `cd pertemuan_17`
3. Instal dependensi Composer: `composer install`
4. Salin `.env.example` menjadi `.env`, atur koneksi MySQL, lalu jalankan `php artisan key:generate`
5. Jalankan migrasi database: `php artisan migrate`
6. Nyalakan server lokal: `php artisan serve`