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
       Schema::table('keluhans', function (Blueprint $table) {
            $table->text('catatan_petugas')->nullable()->after('status'); // Catatan dari petugas
            $table->unsignedBigInteger('petugas_id')->nullable()->after('catatan_petugas'); // ID petugas yang menangani

            // Foreign Key (Opsional, jika petugas berasal dari tabel users atau tabel khusus petugas)
            $table->foreign('petugas_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::table('keluhans', function (Blueprint $table) {
            $table->dropColumn('catatan_petugas');

            // Kalau ada foreign key, harus di-drop dulu
            $table->dropForeign(['petugas_id']);
            $table->dropColumn('petugas_id');
        });
    }
};
