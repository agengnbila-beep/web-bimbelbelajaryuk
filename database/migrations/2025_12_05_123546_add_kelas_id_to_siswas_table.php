<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('siswas', function (Blueprint $table) {
            // kolom relasi ke tabel kelas
            $table->unsignedBigInteger('kelas_id')
                ->nullable()
                ->after('pendaftaran_id');

            // foreign key ke kelas.idkelas
            $table->foreign('kelas_id')
                ->references('idkelas')
                ->on('kelas')
                ->onDelete('set null'); // kalau kelas dihapus, kelas_id jadi NULL
        });
    }

    public function down(): void
    {
        Schema::table('siswas', function (Blueprint $table) {
            // hapus dulu foreign key-nya
            $table->dropForeign(['kelas_id']);

            // lalu hapus kolomnya
            $table->dropColumn('kelas_id');
        });
    }
};
