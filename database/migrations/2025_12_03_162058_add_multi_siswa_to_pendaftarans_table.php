<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {

            // jumlah siswa dalam satu kategori kelas (private/semi/group)
            $table->unsignedTinyInteger('jumlah_siswa')
                  ->default(1)
                  ->after('kategori_id');

            // nama siswa (dalam bentuk json array)
            $table->json('nama_anggota')
                  ->nullable()
                  ->after('jumlah_siswa');
        });
    }

    public function down(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            $table->dropColumn(['jumlah_siswa', 'nama_anggota']);
        });
    }
};
