<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Pendaftaran;
use App\Models\Pembayaran;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // --- STATISTIK UTAMA ---
        $totalSiswaAktif = Siswa::where('status_siswa', 'aktif')->count();
        $totalKelas      = Kelas::count();
        $pendaftaranPending = Pendaftaran::whereIn('status', ['Pending', 'menunggu'])->count();
        $pembayaranPending  = Pembayaran::where('status', 'Pending')->count();   // sesuaikan juga

        // Pendapatan bulan ini (optional)
        $start = Carbon::now()->startOfMonth();
        $end   = Carbon::now()->endOfMonth();
        $pendapatanBulanIni = Pembayaran::where('status', 'diterima')
            ->whereBetween('created_at', [$start, $end])
            ->sum('jumlah_bayar');

        // --- DATA LIST TERBARU ---
        $pendaftaranTerbaru = Pendaftaran::with(['user'])
            ->latest()
            ->take(5)
            ->get();

        $pembayaranTerakhir = Pembayaran::with(['pendaftaran.siswa'])
            ->latest()
            ->take(5)
            ->get();

        // --- JADWAL HARI INI ---
        $hariIni = strtolower(Carbon::now()->isoFormat('dddd')); // senin, selasa, dst

        $kelasHariIni = Kelas::where('hari_bimbel', $hariIni)
            ->orderBy('jam_mulai')
            ->take(10)
            ->get();

        return view('dashboard', compact(
            'totalSiswaAktif',
            'totalKelas',
            'pendaftaranPending',
            'pembayaranPending',
            'pendapatanBulanIni',
            'pendaftaranTerbaru',
            'pembayaranTerakhir',
            'kelasHariIni',
            'hariIni'
        ));
    }
}
