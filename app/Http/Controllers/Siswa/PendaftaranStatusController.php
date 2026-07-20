<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\Auth;

class PendaftaranStatusController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Ambil pendaftaran terakhir milik user
        $pendaftaran = Pendaftaran::where('user_id', $userId)
            ->latest()
            ->first();

        // Default: pembayaran null
        $pembayaran = null;

        if ($pendaftaran) {
            // 1. Coba pakai relasi pendafataran->pembayaran (kalau sudah kamu buat)
            if (method_exists($pendaftaran, 'pembayaran')) {
                $pendaftaran->load('pembayaran');
                $pembayaran = $pendaftaran->pembayaran;
            }

            // 2. Kalau masih null, cari manual berdasarkan pendaftaran_id
            if (!$pembayaran) {
                $pembayaran = Pembayaran::where('pendaftaran_id', $pendaftaran->id)
                    ->latest()
                    ->first();
            }
        }

        // 3. Cadangan terakhir: cari berdasarkan user_id
        if (!$pembayaran) {
            $pembayaran = Pembayaran::where('user_id', $userId)
                ->latest()
                ->first();
        }

        return view('status', [
            'pendaftaran' => $pendaftaran,
            'pembayaran'  => $pembayaran,
        ]);
    }
}
