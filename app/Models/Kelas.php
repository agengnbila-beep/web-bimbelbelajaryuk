<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Kategori;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Pembayaran;

class Kelas extends Model
{
    protected $table = 'kelas';
    protected $primaryKey = 'idkelas';
    public $incrementing = true;
    protected $keyType = 'int';

    // Bisa pakai fillable seperti ini (sudah benar):
    protected $fillable = [
        'kode_kelas',
        'kategori_id',
        'program',
        'nama_kelas',
        'mapel',
        'jumlah_pertemuan',
        'durasi',
        'hari_bimbel',
        'jam_mulai',
    ];

    // atau kalau mau paling longgar:
    // protected $guarded = [];

    protected $casts = [
        'mapel' => 'array',   // pastikan kolom mapel tipe JSON/TEXT
    ];

    /**
     * Relasi ke kategori.
     * FK di tabel `kelas` = kategori_id
     * PK di tabel `kategoris` = id
     */
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id', 'id');
    }

    /**
     * Relasi ke pembayaran.
     * FK di tabel `pembayarans` = kelas_id
     * PK di tabel `kelas` = idkelas
     */
    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class, 'kelas_id', 'idkelas');
    }

    /**
     * Relasi ke siswa.
     * FK di tabel `siswas` = kelas_id
     * PK di tabel `kelas` = idkelas
     */
    public function siswas()
    {
        return $this->hasMany(Siswa::class, 'kelas_id', 'idkelas');
    }
}
