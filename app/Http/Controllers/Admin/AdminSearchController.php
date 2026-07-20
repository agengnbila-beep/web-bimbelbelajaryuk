<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class AdminSearchController extends Controller
{
    public function index(Request $request)
    {
        $q = trim($request->get('q', ''));

        $siswas = collect();
        $kelas  = collect();
        $pendaftarans = collect();

        if ($q !== '') {
            $siswas = Siswa::where('nama_lengkap', 'like', "%{$q}%")
                ->orWhere('kelas', 'like', "%{$q}%")
                ->limit(10)
                ->get();

            $kelas = Kelas::where('nama_kelas', 'like', "%{$q}%")
                ->orWhere('kode_kelas', 'like', "%{$q}%")
                ->limit(10)
                ->get();

            $pendaftarans = Pendaftaran::where('nama_lengkap', 'like', "%{$q}%")
                ->limit(10)
                ->get();

        }

       return view('search_results', compact('q', 'siswas', 'kelas', 'pendaftarans'));
    }
}
