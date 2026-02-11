<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClearTablesSeeder extends Seeder
{
    public function run(): void
    {
        // Nonaktifkan foreign key agar tidak error saat truncate
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Kosongkan semua tabel
        DB::table('keluhans')->truncate();
        DB::table('pemutusan_sambungans')->truncate();
        DB::table('pembayaran_logs')->truncate();
        DB::table('tagihans')->truncate();
        DB::table('meterans')->truncate();
        DB::table('pelanggans')->truncate();
        DB::table('users')->truncate();

        // Aktifkan kembali foreign key
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
