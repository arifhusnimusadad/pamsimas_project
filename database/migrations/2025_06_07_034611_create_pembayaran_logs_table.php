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
        Schema::create('pembayaran_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tagihan_id')->constrained()->onDelete('cascade');
            $table->enum('metode', ['transfer_bank', 'e_wallet']);
            $table->string('bukti_transfer')->nullable();
            $table->date('tanggal_bayar');
            $table->enum('status_verifikasi', ['pending', 'terverifikasi', 'ditolak'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran_logs');
    }
};
