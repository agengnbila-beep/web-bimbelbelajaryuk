<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Kategori;

class KategoriKelasController extends Controller
{
    public function index()
    {
        // ambil semua kategori dari tabel kategoris
        $kategoris = Kategori::orderBy('harga', 'asc')->get();

        return view('kategori_siswa', [
            'kategoris' => $kategoris,
        ]);
    }
}
