<?php

namespace App\Http\Controllers;

use App\Models\PenjualanToko;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanTokoController extends Controller
{
    private function ambilDataPenjualan($kategori = 'Semua')
    {
        $query = PenjualanToko::orderBy('id', 'asc');

        if ($kategori !== 'Semua') {
            $query->where('kategori', $kategori);
        }

        return $query->get()->toArray();
    }

    private function hitungTotal($penjualan)
    {
        $total_qty = 0;
        $total_omzet = 0;

        foreach ($penjualan as $item) {
            $total_qty += $item['qty'];
            $total_omzet += $item['subtotal'];
        }

        return [
            'total_qty'   => $total_qty,
            'total_omzet' => $total_omzet
        ];
    }

    public function index(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');
        $penjualan = $this->ambilDataPenjualan($kategori);
        $rekap = $this->hitungTotal($penjualan);

        return view('laporan_toko_index', [
            'penjualan'      => $penjualan,
            'kategori_aktif' => $kategori,
            'rekap'          => $rekap
        ]);
    }

    public function exportPdf(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');
        $mode = $request->query('mode', 'download');
        $penjualan = $this->ambilDataPenjualan($kategori);
        $rekap = $this->hitungTotal($penjualan);

        $pdf = Pdf::loadView('laporan_toko_pdf', [
            'penjualan'      => $penjualan,
            'kategori_aktif' => $kategori,
            'rekap'          => $rekap,
            'tanggal_cetak'  => date('d F Y')
        ])->setPaper('a4', 'portrait');

        $nama_file = 'Laporan-Penjualan-' . $kategori . '-' . date('Ymd') . '.pdf';

        if ($mode === 'stream') {
            return $pdf->stream($nama_file);
        }

        return $pdf->download($nama_file);
    }

    public function exportExcel(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');
        $penjualan = $this->ambilDataPenjualan($kategori);
        $rekap = $this->hitungTotal($penjualan);

        $nama_file = 'Laporan-Penjualan-' . $kategori . '-' . date('Ymd') . '.csv';
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$nama_file\"",
        ];

        return response()->streamDownload(function () use ($penjualan, $rekap) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['No', 'Kode Nota', 'Tanggal', 'Nama Barang', 'Kategori', 'Qty', 'Harga Satuan (Rp)', 'Subtotal (Rp)'], ';');

            $no = 1;
            foreach ($penjualan as $row) {
                fputcsv($handle, [
                    $no++,
                    $row['kode_nota'],
                    $row['tanggal'],
                    $row['nama_barang'],
                    $row['kategori'],
                    $row['qty'],
                    $row['harga'],
                    $row['subtotal']
                ], ';');
            }

            fputcsv($handle, [], ';');
            fputcsv($handle, ['', '', '', '', 'TOTAL BARANG TERJUAL', $rekap['total_qty']], ';');
            fputcsv($handle, ['', '', '', '', 'TOTAL OMZET PENJUALAN (Rp)', '', '', $rekap['total_omzet']], ';');

            fclose($handle);
        }, $nama_file, $headers);
    }
}