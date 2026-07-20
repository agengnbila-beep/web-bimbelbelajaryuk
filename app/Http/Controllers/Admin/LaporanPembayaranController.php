<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanPembayaranController extends Controller
{
    private function buildQuery(Request $request)
    {
        $status       = $request->status;          // Diterima / Pending / Ditolak
        $bulan        = $request->bulan;           // 1–12
        $tahun        = $request->tahun;           // 2024, 2025, dst
        $tanggalAwal  = $request->tanggal_awal;    // YYYY-MM-DD
        $tanggalAkhir = $request->tanggal_akhir;   // YYYY-MM-DD

        // ✅ validasi supaya input tanggal aman
        $request->validate([
            'tanggal_awal'  => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_awal',
        ]);

        // Inisialisasi query builder
        $query = Pembayaran::query();

        if ($status) {
            $query->where('status', $status);
        }

        // filter per bulan & tahun (opsional)
        if ($bulan) {
            $query->whereMonth('created_at', $bulan);
        }
        if ($tahun) {
            $query->whereYear('created_at', $tahun);
        }

        // ✅ filter rentang tanggal (BENAR rentang)
        if ($tanggalAwal && $tanggalAkhir) {
            $query->whereBetween('created_at', [
                $tanggalAwal . ' 00:00:00',
                $tanggalAkhir . ' 23:59:59',
            ]);
        } elseif ($tanggalAwal) {
            $query->where('created_at', '>=', $tanggalAwal . ' 00:00:00');
        } elseif ($tanggalAkhir) {
            $query->where('created_at', '<=', $tanggalAkhir . ' 23:59:59');
        }

        // kembalikan query builder, belum dipanggil paginate/get
        return $query->orderBy('created_at', 'desc');
    }

    public function index(Request $request)
    {
        // ✅ eager load yang dibutuhkan view
        $query = $this->buildQuery($request)->with(['pendaftaran.siswa', 'pendaftaran.user', 'pendaftaran.kategori']);

        $pembayarans = $query->paginate(20)->withQueryString();

        return view('laporan_pembayaran_index', [
            'pembayarans'  => $pembayarans,
            'status'       => $request->status,
            'bulan'        => $request->bulan,
            'tahun'        => $request->tahun,
            'tanggalAwal'  => $request->tanggal_awal,
            'tanggalAkhir' => $request->tanggal_akhir,
        ]);
    }

    public function pdf(Request $request)
    {
        // ✅ pakai buildQuery yang sama biar filter konsisten
        $query = $this->buildQuery($request)->with(['pendaftaran.siswa', 'pendaftaran.user', 'pendaftaran.kategori']);

        // untuk PDF ambil semua
        $pembayarans = $query->orderBy('created_at', 'asc')->get();

        $pdf = Pdf::loadView('laporan_pembayaran_pdf', compact('pembayarans'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-pembayaran-' . now()->format('Ymd_His') . '.pdf');
    }
}
