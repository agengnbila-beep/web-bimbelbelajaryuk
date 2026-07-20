<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayarans = Pembayaran::with(['user', 'pendaftaran.kategori'])
            ->latest()
            ->paginate(10);

        return view('pembayaran_index', compact('pembayarans'));
    }

    public function show(Pembayaran $pembayaran)
    {
        $pembayaran->load(['user', 'pendaftaran.kategori']);

        return view('pembayaran_show', compact('pembayaran'));
    }

    public function approve(Pembayaran $pembayaran)
    {
        $pembayaran->update(['status' => 'diterima']);

        return redirect()
        ->route('admin.pembayaran.index')
        ->with('success', 'Pembayaran diterima dan masuk ke data pembayaran.');
    }

    public function reject(Pembayaran $pembayaran)
    {
        $pembayaran->update(['status' => 'ditolak']);

        return back()->with('success', 'Pembayaran ditolak dan status siswa diperbarui.');
    }
}
