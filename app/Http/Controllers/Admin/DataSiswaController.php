<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;

class DataSiswaController extends Controller
{
    public function index(Request $request)
{
    $q = trim((string) $request->query('q', ''));

    $siswas = Siswa::query()
        ->with('kelas')
        ->when($q !== '', function ($query) use ($q) {
            $qLike = '%' . mb_strtolower($q) . '%';

            $query->where(function ($sub) use ($qLike) {
                // Kolom yang pasti ada di view kamu
                $sub->whereRaw('LOWER(nama_lengkap) LIKE ?', [$qLike])
                    ->orWhereRaw('LOWER(kategori_program) LIKE ?', [$qLike])
                    ->orWhereRaw('LOWER(hari_bimbel) LIKE ?', [$qLike])
                    ->orWhereRaw('LOWER(status_siswa) LIKE ?', [$qLike]);

                // Search lewat relasi kelas (GANTI nama_kelas sesuai kolom di tabel kelas kamu)
                $sub->orWhereHas('kelas', function ($k) use ($qLike) {
                    $k->whereRaw('LOWER(nama_kelas) LIKE ?', [$qLike]);
                });
            });
        })
        ->orderBy('nama_lengkap')
        ->paginate(10)
        ->appends($request->only('q'));

    return view('data_siswa_index', compact('siswas'));
}

    public function show(Siswa $siswa)
    {
        // semua siswa dari pendaftaran yang sama (kelas yang sama)
        $temanKelas = Siswa::where('pendaftaran_id', $siswa->pendaftaran_id)
            ->orderBy('nama_lengkap')
            ->get();

        return view('data_siswa_show', [
            'siswa'      => $siswa,
            'temanKelas' => $temanKelas,
        ]);
    }


    public function updateStatus(Request $request, Siswa $siswa)
    {
        $request->validate([
            'status_siswa' => 'required|in:aktif,nonaktif',
        ]);

        $siswa->update([
            'status_siswa' => $request->status_siswa,
        ]);

        return back()->with('success', 'Status siswa berhasil diperbarui.');
    }


}
