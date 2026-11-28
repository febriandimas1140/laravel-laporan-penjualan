<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan Toko Naman Makmur</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 30px; color: #333; }
        .container { max-width: 980px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; color: #1a252f; border-bottom: 3px solid #16a085; padding-bottom: 10px; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 20px; background: #f8f9fa; padding: 15px; border-radius: 8px; border: 1px solid #e9ecef; }
        select { padding: 8px 12px; border-radius: 5px; border: 1px solid #ccc; }
        .btn { padding: 8px 14px; border-radius: 5px; text-decoration: none; color: white; font-size: 13px; font-weight: bold; border: none; cursor: pointer; display: inline-block; }
        .btn-filter { background: #34495e; }
        .btn-preview { background: #e67e22; }
        .btn-pdf { background: #e74c3c; }
        .btn-excel { background: #27ae60; }
        .btn-print { background: #3498db; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 11px 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #1a252f; color: white; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .badge { padding: 4px 10px; border-radius: 10px; background: #16a085; color: white; font-size: 12px; font-weight: bold; }
        .summary-box { margin-top: 20px; padding: 15px; background: #e8f8f5; border-left: 5px solid #16a085; border-radius: 5px; line-height: 1.8; }

        @media print {
            .no-print { display: none !important; }
            body { background: white; padding: 0; }
            .container { box-shadow: none; max-width: 100%; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Laporan Penjualan Harian Toko Naman Makmur (Kategori: {{ $kategori_aktif }})</h2>

        <div class="toolbar no-print">
            <form method="GET" action="{{ url('/laporan-toko') }}">
                <label><b>Filter Kategori Produk:</b></label>
                <select name="kategori">
                    <option value="Semua" {{ $kategori_aktif == 'Semua' ? 'selected' : '' }}>Semua Kategori</option>
                    <option value="Sembako" {{ $kategori_aktif == 'Sembako' ? 'selected' : '' }}>Sembako</option>
                    <option value="Minuman" {{ $kategori_aktif == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                    <option value="Kebersihan" {{ $kategori_aktif == 'Kebersihan' ? 'selected' : '' }}>Kebersihan</option>
                </select>
                <button type="submit" class="btn btn-filter">Terapkan Filter</button>
            </form>

            <div>
                <a href="{{ url('/laporan-toko/pdf?kategori=' . $kategori_aktif . '&mode=stream') }}" target="_blank" class="btn btn-preview">Preview PDF</a>
                <a href="{{ url('/laporan-toko/pdf?kategori=' . $kategori_aktif . '&mode=download') }}" class="btn btn-pdf">Download PDF</a>
                <a href="{{ url('/laporan-toko/excel?kategori=' . $kategori_aktif) }}" class="btn btn-excel">Export Excel (CSV)</a>
                <button onclick="window.print()" class="btn btn-print">Cetak Langsung</button>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Nota</th>
                    <th>Tanggal</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th class="text-center">Qty</th>
                    <th class="text-right">Harga Satuan</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($penjualan as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><b>{{ $item['kode_nota'] }}</b></td>
                    <td>{{ $item['tanggal'] }}</td>
                    <td>{{ $item['nama_barang'] }}</td>
                    <td><span class="badge">{{ $item['kategori'] }}</span></td>
                    <td class="text-center">{{ $item['qty'] }}</td>
                    <td class="text-right">Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="summary-box">
            <b>Total Unit Terjual:</b> {{ $rekap['total_qty'] }} Unit <br>
            <b>Total Omzet Penjualan:</b> <span style="font-size: 16px; color: #16a085;"><b>Rp {{ number_format($rekap['total_omzet'], 0, ',', '.') }}</b></span>
        </div>
    </div>
</body>
</html>