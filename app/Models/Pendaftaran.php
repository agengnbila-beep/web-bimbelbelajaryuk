<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Siswa;
use App\Models\Kategori;
use App\Models\Pembayaran;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kelas_id',
        'nama_lengkap',
        'ttl',
        'alamat',
        'jenjang',
        'kelas',
        'asal_sekolah',
        'no_hp',
        'kategori_id',
        'mata_pelajaran',
        'nama_ayah',
        'nama_ibu',
        'nama_wali',
        'hari_bimbel',
        'jam_mulai',
        'jumlah_pertemuan',
        'jumlah_siswa',
        'nama_anggota',
        'status',
        'pekerjaan_ayah',
        'pekerjaan_ibu',
        'pekerjaan_wali',
    ];

    
    protected $casts = [
        'nama_anggota' => 'array',   // biar otomatis di-cast ke array
        'mata_pelajaran' => 'array',
    ];

    public function kategori()
    {
        // Asumsi model Kategori = App\Models\Kategori, tabel = kategoris
        return $this->belongsTo(Kategori::class);
    }

    public function siswa()
    {
        return $this->hasOne(Siswa::class, 'pendaftaran_id', 'id');
    }

     public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function pembayaran()
    {
        return $this->hasOne(\App\Models\Pembayaran::class);
    }

     public function siswas()
    {
        return $this->hasMany(Siswa::class, 'pendaftaran_id', 'id');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id', 'idkelas');
    }



}
