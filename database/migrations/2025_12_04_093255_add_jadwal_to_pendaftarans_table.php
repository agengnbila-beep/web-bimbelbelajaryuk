<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            $table->string('hari_bimbel')->after('kategori_id');
            $table->time('jam_mulai')->after('hari_bimbel');
            $table->time('jam_selesai')->nullable()->after('jam_mulai');
            $table->unsignedTinyInteger('jumlah_pertemuan')
                ->default(10)
                ->after('jam_selesai');
        });
    }

    public function down()
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            $table->dropColumn([
                'hari_bimbel',
                'jam_mulai',
                'jam_selesai',
                'jumlah_pertemuan'
            ]);
        });
    }
};
