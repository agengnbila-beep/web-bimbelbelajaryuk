<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            $table->unsignedBigInteger('kelas_id')->nullable()->after('id');

            // jika tabel kelas memiliki PK = idkelas:
            $table->foreign('kelas_id')
                  ->references('idkelas')->on('kelas')
                  ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            $table->dropForeign(['kelas_id']);
            $table->dropColumn('kelas_id');
        });
    }
};
