<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penyewaans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_penyewaan')->unique();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('alat_id')->constrained('alats');
            $table->date('tanggal_sewa');
            $table->date('tanggal_kembali_rencana');
            $table->integer('durasi_hari');
            $table->integer('total_biaya');
            $table->enum('status', ['pending', 'disetujui', 'ditolak', 'berlangsung', 'selesai'])->default('pending');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penyewaans');
    }
};