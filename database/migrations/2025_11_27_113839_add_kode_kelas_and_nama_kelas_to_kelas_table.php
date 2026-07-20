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
        Schema::table('kelas', function (Blueprint $table) {
            if (!Schema::hasColumn('kelas', 'kode_kelas')) {
                $table->string('kode_kelas')->nullable()->after('idkelas');
            }

            if (!Schema::hasColumn('kelas', 'nama_kelas')) {
                $table->string('nama_kelas')->nullable()->after('kode_kelas');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kelas', function (Blueprint $table) {
            $table->dropColumn(['kode_kelas', 'nama_kelas']);
        });
    }
};
