<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Kelas;
use App\Models\Pendaftaran;

class Siswa extends Model
{
    use HasFactory;

    // kalau nama tabel di DB "siswas", sebenarnya boleh tidak ditulis
    protected $table = 'siswas';
    protected $primaryKey = 'id';

    protected $fillable = [
        'pendaftaran_id',
        'user_id',
        'nama_lengkap',
        'jenjang',
        'kelas',             // nama kelas (text) untuk fallback
        'kategori_program',  // kalau kamu simpan string kategori di sini
        'hari_bimbel',
        'jam_mulai',
        'status_siswa',
        'kelas_id',

        // 'idkelas'  <-- tambahkan di sini kalau nanti kamu benar-benar punya kolom ini di tabel
    ];

    /** Relasi ke pendaftaran */
    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    /** Relasi ke tabel kelas (jika tabel siswas punya kolom idkelas) */
   
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id', 'idkelas');
    }

    


    /*
     * RELASI KATEGORI TIDAK DIBUAT DI SINI
     * karena Siswa tidak punya kolom kategori_id.
     * Akses kategori lewat:
     * $siswa->kelas->kategori
     */
}
