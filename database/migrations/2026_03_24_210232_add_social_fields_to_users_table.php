<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('provider')->nullable()->after('password'); // google/facebook
            $table->string('provider_id')->nullable()->after('provider'); // ID dari provider
            $table->string('avatar')->nullable()->after('provider_id'); // Foto profil
            $table->string('password')->nullable()->change(); // Password nullable buat social login
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['provider', 'provider_id', 'avatar']);
        });
    }
};