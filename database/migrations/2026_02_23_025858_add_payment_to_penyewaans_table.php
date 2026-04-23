<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penyewaans', function (Blueprint $table) {

            // metode bayar
            $table->string('payment_method')->nullable();

            // status pembayaran
            $table->string('payment_status')
                  ->default('belum_bayar');

            // bukti pembayaran (foto)
            $table->string('payment_proof')->nullable();

            // tanggal bayar
            $table->timestamp('paid_at')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('penyewaans', function (Blueprint $table) {

            $table->dropColumn([
                'payment_method',
                'payment_status',
                'payment_proof',
                'paid_at'
            ]);

        });
    }
};