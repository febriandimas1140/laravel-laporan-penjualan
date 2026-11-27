<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kontak & Informasi Toko</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 40px; }
        .card { max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); border-top: 5px solid #16a085; }
        h2 { margin-top: 0; color: #2c3e50; }
        p { line-height: 1.7; color: #444; }
        .btn { display: inline-block; margin-top: 15px; padding: 8px 16px; background: #2c3e50; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Informasi & Kontak Resmi</h2>
        <p><b>Nama Instansi / Usaha:</b> Toko Naman Makmur</p>
        <p><b>Alamat:</b> Kelurahan Cipete, Kecamatan Pinang, Kota Tangerang, Banten</p>
        <p><b>Telepon / WhatsApp:</b> 0812-3456-7890</p>
        <p><b>Email Layanan:</b> admin@tokonamanmakmur.local</p>
        <a href="{{ url('/laporan-toko') }}" class="btn">&laquo; Kembali ke Laporan Toko</a>
    </div>
</body>
</html>