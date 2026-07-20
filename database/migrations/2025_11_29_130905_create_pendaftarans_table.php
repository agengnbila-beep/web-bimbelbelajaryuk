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
        Schema::create('pendaftarans', function (Blueprint $table) {
        $table->id();

        $table->string('nama_lengkap');
        $table->string('ttl');
        $table->text('alamat');
        $table->string('kelas');
        $table->string('asal_sekolah');
        $table->string('no_hp');

        $table->unsignedBigInteger('kategori_id');
        $table->foreign('kategori_id')->references('id')->on('kategoris')->onDelete('cascade');

        $table->string('nama_ayah')->nullable();
        $table->string('nama_ibu')->nullable();
        $table->string('nama_wali')->nullable();

        $table->string('status')->default('pending');

        $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};
