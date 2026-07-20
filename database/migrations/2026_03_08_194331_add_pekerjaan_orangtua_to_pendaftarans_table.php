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
        Schema::table('pendaftarans', function (Blueprint $table) {
        $table->string('pekerjaan_ayah')->nullable();
        $table->string('pekerjaan_ibu')->nullable();
        $table->string('pekerjaan_wali')->nullable();
         });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
        $table->dropColumn(['pekerjaan_ayah','pekerjaan_ibu','pekerjaan_wali']);
        });
    }
};
