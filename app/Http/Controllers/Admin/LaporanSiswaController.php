<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Kategori;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanSiswaController extends Controller
{
    public function index(Request $request)
    {
        // ambil filter dari query string
        $status     = $request->get('status');       // aktif / nonaktif
        $jenjang    = $request->get('jenjang');      // SD / SMP / SMA / dst (kalau dipakai)
        $kategoriId = $request->get('kategori_id');  // id kategori dari dropdown
        $tglMulai   = $request->get('tgl_mulai');    // YYYY-MM-DD
        $tglSelesai = $request->get('tgl_selesai');  // YYYY-MM-DD

        // validasi tanggal (biar aman)
        $request->validate([
            'tgl_mulai'   => 'nullable|date',
            'tgl_selesai' => 'nullable|date|after_or_equal:tgl_mulai',
        ]);

        // ✅ pakai with() karena view butuh pendaftaran (no_hp + tanggal mendaftar)
        $query = Siswa::query()->with('pendaftaran');

        // filter status
        if (!empty($status)) {
            $query->where('status_siswa', $status);
        }

        // filter jenjang (kalau ada)
        if (!empty($jenjang)) {
            $query->where('jenjang', $jenjang);
        }

        // filter kategori -> samakan dengan kolom yang dipakai di view: kategori_program
        if (!empty($kategoriId)) {
            $kategori = Kategori::find($kategoriId);
            if ($kategori) {
                $namaKategori =
                    $kategori->nama
                    ?? $kategori->nama_kategori
                    ?? $kategori->kategori_program;

                // filter pakai kolom kategori_program di tabel siswas
                if (!empty($namaKategori)) {
                    $query->where('kategori_program', $namaKategori);
                }
            }
        }

        // ✅ FILTER TANGGAL MENDAFTAR (berdasarkan pendaftaran.created_at)
        if (!empty($tglMulai) || !empty($tglSelesai)) {
            $start = $tglMulai   ? $tglMulai . ' 00:00:00'   : null;
            $end   = $tglSelesai ? $tglSelesai . ' 23:59:59' : null;

            $query->whereHas('pendaftaran', function ($q) use ($start, $end) {
                if ($start && $end) {
                    $q->whereBetween('created_at', [$start, $end]);
                } elseif ($start) {
                    $q->where('created_at', '>=', $start);
                } elseif ($end) {
                    $q->where('created_at', '<=', $end);
                }
            });
        }

        // urutkan + paginate (bawa query filter supaya pagination tidak reset)
        $siswas    = $query->orderBy('nama_lengkap')->paginate(20)->withQueryString();
        $kategoris = Kategori::all();

        return view('laporan_siswa_index', [
            'siswas'     => $siswas,
            'kategoris'  => $kategoris,
            'status'     => $status,
            'jenjang'    => $jenjang,
            'kategoriId' => $kategoriId,
            'tglMulai'   => $tglMulai,
            'tglSelesai' => $tglSelesai,
        ]);
    }

    public function pdf(Request $request)
    {
        $status     = $request->get('status');
        $jenjang    = $request->get('jenjang');
        $kategoriId = $request->get('kategori_id');
        $tglMulai   = $request->get('tgl_mulai');
        $tglSelesai = $request->get('tgl_selesai');

        $request->validate([
            'tgl_mulai'   => 'nullable|date',
            'tgl_selesai' => 'nullable|date|after_or_equal:tgl_mulai',
        ]);

        // ✅ dengan pendaftaran juga, biar tanggal mendaftar & no_hp bisa dipakai di PDF
        $query = Siswa::query()->with('pendaftaran')->orderBy('nama_lengkap');

        if (!empty($status)) {
            $query->where('status_siswa', $status);
        }

        if (!empty($jenjang)) {
            $query->where('jenjang', $jenjang);
        }

        if (!empty($kategoriId)) {
            $kategori = Kategori::find($kategoriId);
            if ($kategori) {
                $namaKategori =
                    $kategori->nama
                    ?? $kategori->nama_kategori
                    ?? $kategori->kategori_program;

                if (!empty($namaKategori)) {
                    $query->where('kategori_program', $namaKategori);
                }
            }
        }

        // ✅ FILTER TANGGAL MENDAFTAR (pendaftaran.created_at)
        if (!empty($tglMulai) || !empty($tglSelesai)) {
            $start = $tglMulai   ? $tglMulai . ' 00:00:00'   : null;
            $end   = $tglSelesai ? $tglSelesai . ' 23:59:59' : null;

            $query->whereHas('pendaftaran', function ($q) use ($start, $end) {
                if ($start && $end) {
                    $q->whereBetween('created_at', [$start, $end]);
                } elseif ($start) {
                    $q->where('created_at', '>=', $start);
                } elseif ($end) {
                    $q->where('created_at', '<=', $end);
                }
            });
        }

        $siswas = $query->get();

        $pdf = Pdf::loadView('laporan_siswa_pdf', compact('siswas'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-data-siswa-' . now()->format('Ymd_His') . '.pdf');
    }
}
