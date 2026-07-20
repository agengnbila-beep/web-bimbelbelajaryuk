<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ResetBimbelData extends Command
{
    /**
     * Nama command yang dipakai di terminal.
     *
     * php artisan bimbel:reset
     */
    protected $signature = 'bimbel:reset';

    /**
     * Deskripsi command.
     */
    protected $description = 'Hapus data bimbel (siswas, kelas, pendaftarans, pembayarans) tanpa mengubah struktur tabel';

    /**
     * Jalankan command.
     */
    public function handle()
    {
        if (! $this->confirm('Yakin ingin menghapus data? TINDAKAN INI TIDAK BISA DIUNDO!', true)) {
            $this->info('Dibatalkan.');
            return Command::SUCCESS;
        }

        // matikan cek foreign key dulu
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // urutan penting: dari anak → induk
        $tables = [
            'pembayarans',
            'siswas',
            'pendaftarans',
            'kelas',
            // tambahin tabel lain kalau perlu
            // 'users',
        ];

        foreach ($tables as $table) {
            if (DB::getSchemaBuilder()->hasTable($table)) {
                DB::table($table)->truncate();
                $this->info("Tabel {$table} sudah dikosongkan.");
            } else {
                $this->warn("Tabel {$table} tidak ditemukan, dilewati.");
            }
        }

        // nyalakan lagi cek foreign key
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->info('✅ Semua data bimbel berhasil di-reset.');

        return Command::SUCCESS;
    }
}
