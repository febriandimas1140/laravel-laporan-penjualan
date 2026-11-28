<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Resmi Penjualan Toko</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #222; }
        .kop-surat { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        .kop-surat h2 { margin: 0; font-size: 18px; text-transform: uppercase; }
        .kop-surat h4 { margin: 4px 0; font-size: 13px; font-weight: normal; }
        .kop-surat p { margin: 2px 0; font-size: 10px; color: #555; }
        .meta-info { width: 100%; margin-bottom: 15px; }
        .meta-info td { padding: 3px 0; border: none; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .data-table th, .data-table td { border: 1px solid #333; padding: 7px; }
        .data-table th { background-color: #1a252f; color: #ffffff; text-align: center; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .total-row { background-color: #f2f2f2; font-weight: bold; }
        .ttd-table { width: 100%; margin-top: 40px; }
        .ttd-table td { border: none; text-align: center; width: 50%; vertical-align: top; }
        .ruang-ttd { height: 65px; }
    </style>
</head>
<body>
    <div class="kop-surat">
        <h2>Toko Naman Makmur</h2>
        <h4>Laporan Rekapitulasi Penjualan Harian & Inventaris Barang</h4>
        <p>Jl. HR. Rasuna Said, Kel. Cipete, Kec. Pinang, Kota Tangerang, Banten</p>
    </div>

    <table class="meta-info">
        <tr>
            <td style="width: 22%;"><b>Kategori Produk</b></td>
            <td style="width: 28%;">: {{ $kategori_aktif }}</td>
            <td style="width: 22%;"><b>Tanggal Cetak</b></td>
            <td style="width: 28%;">: {{ $tanggal_cetak }}</td>
        </tr>
        <tr>
            <td><b>Jumlah Transaksi</b></td>
            <td>: {{ count($penjualan) }} Nota</td>
            <td><b>Dicetak Oleh</b></td>
            <td>: Bagian Kasir / Admin</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 12%;">Nota</th>
                <th style="width: 13%;">Tanggal</th>
                <th style="width: 28%;">Nama Barang</th>
                <th style="width: 12%;">Kategori</th>
                <th style="width: 7%;">Qty</th>
                <th style="width: 11%;">Harga</th>
                <th style="width: 12%;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($penjualan as $item)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">{{ $item['kode_nota'] }}</td>
                <td class="text-center">{{ $item['tanggal'] }}</td>
                <td>{{ $item['nama_barang'] }}</td>
                <td class="text-center">{{ $item['kategori'] }}</td>
                <td class="text-center">{{ $item['qty'] }}</td>
                <td class="text-right">{{ number_format($item['harga'], 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($item['subtotal'], 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="5" class="text-right">TOTAL UNIT TERJUAL</td>
                <td class="text-center">{{ $rekap['total_qty'] }}</td>
                <td colspan="2"></td>
            </tr>
            <tr class="total-row" style="background-color: #d1f2eb;">
                <td colspan="7" class="text-right">TOTAL OMZET PENJUALAN</td>
                <td class="text-right">Rp {{ number_format($rekap['total_omzet'], 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <table class="ttd-table">
        <tr>
            <td>
                Mengetahui,<br>
                <b>Pemilik Toko</b>
                <div class="ruang-ttd"></div>
                <u><b>( Bapak Naman )</b></u>
            </td>
            <td>
                Tangerang, {{ $tanggal_cetak }}<br>
                <b>Petugas Kasir</b>
                <div class="ruang-ttd"></div>
                <u><b>( Dimas Febrian )</b></u>
            </td>
        </tr>
    </table>
</body>
</html>