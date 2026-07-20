<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    /**
     * Tampilkan form pembayaran.
     */
    public function create()
    {
        $userId = auth()->id();

        // Ambil pendaftaran terbaru milik user (kalau ada)
        $pendaftaran = Pendaftaran::with('kategori')
            ->where('user_id', $userId)
            ->latest()
            ->first();   // boleh first() saja, supaya kalau blm ada kita handle di bawah

        // Kalau belum pernah daftar, arahkan ke form pendaftaran
        if (! $pendaftaran) {
            return redirect()
                ->route('siswa.pendaftaran.create')
                ->with('error', 'Anda belum melakukan pendaftaran. Silakan isi form pendaftaran terlebih dahulu.');
        }

        return view('pembayaran_create', [
            'pendaftaran' => $pendaftaran,
        ]);
    }

    /**
     * Simpan data pembayaran.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'pendaftaran_id'    => 'required|exists:pendaftarans,id',
            'metode_pembayaran' => 'required|string|max:100',
            'jumlah_bayar'      => 'required|numeric|min:0',
            'bukti_pembayaran'  => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $userId = auth()->id();

        // Pastikan pendaftaran ini milik user yang login
        $pendaftaran = Pendaftaran::where('id', $request->pendaftaran_id)
            ->where('user_id', $userId)
            ->first();

        if (! $pendaftaran) {
            return redirect()
                ->route('siswa.pendaftaran.create')
                ->with('error', 'Data pendaftaran tidak valid.');
        }

        // Simpan bukti pembayaran ke storage/app/public/bukti_pembayaran
        $path = $request->file('bukti_pembayaran')
            ->store('bukti_pembayaran', 'public');

        // Buat record pembayaran tanpa mass-assignment
        $pembayaran = new Pembayaran();
        $pembayaran->user_id           = $userId;
        $pembayaran->pendaftaran_id    = $pendaftaran->id;
        $pembayaran->metode_pembayaran = $request->metode_pembayaran;
        $pembayaran->jumlah_bayar      = $request->jumlah_bayar;
        $pembayaran->bukti_pembayaran  = $path;
        $pembayaran->status            = 'pending'; // menunggu konfirmasi admin
        $pembayaran->save();

        return redirect()
            ->route('siswa.status')
            ->with('success', 'Pembayaran berhasil dikirim. Silakan menunggu konfirmasi admin.');
    }
}
