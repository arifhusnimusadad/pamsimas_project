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
       Schema::create('metode_pembayaran', function (Blueprint $table) {
        $table->id();
        $table->enum('jenis', ['transfer_bank', 'e_wallet', 'virtual_account']);
        $table->string('nama'); // Nama bank atau e-wallet
        $table->string('atas_nama');
        $table->string('nomor_rekening');
        $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('metode_pembayaran');
    }
};
