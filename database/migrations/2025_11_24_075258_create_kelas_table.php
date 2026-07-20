<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $table) {
            $table->id('idkelas');
             // Relasi ke tabel kategoris
            $table->unsignedBigInteger('kategori_id');
            $table->foreign('kategori_id')
                  ->references('id')
                  ->on('kategoris')
                  ->onDelete('cascade');

            // Program & biaya akan otomatis terisi dari kategori
            $table->string('program'); 
            $table->integer('biaya')->nullable();

            $table->integer('biaya_pendaftaran')->default(200000);

            // Mapel bisa JSON: ["English", "Science"]
            $table->json('mapel')->nullable();

            $table->integer('jumlah_pertemuan')->default(10);
            $table->string('durasi', 20)->default('1 jam');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};
