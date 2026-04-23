<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alats', function (Blueprint $table) {
            $table->id();
            $table->string('kode_alat')->unique();
            $table->string('nama_alat');
            $table->string('merk')->nullable();
            $table->enum('kategori', ['traktor', 'pompa', 'sprayer', 'cultivator', 'mesin_panen', 'lainnya']);
            $table->text('spesifikasi')->nullable();
            $table->string('foto')->nullable();
            $table->enum('status', ['tersedia', 'disewa', 'rusak', 'servis'])->default('tersedia');
            $table->integer('harga_sewa_per_hari');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alats');
    }
};