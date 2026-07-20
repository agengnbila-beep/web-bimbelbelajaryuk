<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pembayaran; 

class DataPembayaranController extends Controller
{
    public function index()
    {
        // hanya pembayaran yang SUDAH DISETUJUI
        $pembayarans = Pembayaran::with(['pendaftaran', 'user'])
            ->where('status', 'diterima')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('data_pembayaran_index', [
            'pembayarans' => $pembayarans,
        ]);
    }

    
    // ➕ DETAIL PEMBAYARAN
    public function show(Pembayaran $pembayaran)
    {
        $pembayaran->load(['pendaftaran.kategori', 'user']);

        return view('data_pembayaran_show', [
            'pembayaran' => $pembayaran,
        ]);
    }
}
