<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    // Nama tabel di database (lihat migration: 'kategoris')
    // Sebenarnya ini optional, tapi kita tulis saja biar jelas
    protected $table = 'kategoris';

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
        'harga',
    ];

    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class);
    }

    public function kelas()
    {
        return $this->hasMany(Kelas::class, 'kategori_id', 'id');
    }
}
