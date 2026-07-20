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
        Schema::create('konfirmasis', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('pendaftaran_id');
            $table->unsignedBigInteger('admin_id'); // admin yang konfirmasi

            $table->enum('status', ['approved', 'rejected']);
            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->foreign('pendaftaran_id')->references('id')->on('pendaftarans')->onDelete('cascade');
            $table->foreign('admin_id')->references('id')->on('users')->onDelete('cascade');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('konfirmasis');
    }
};
