<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Refonte-BO (B7) : compte désactivable sans le supprimer, double authentification (S10).
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('actif')->default(true);
            $table->text('totp_secret')->nullable();          // chiffré (cast « encrypted » du modèle)
            $table->timestamp('totp_active_le')->nullable();  // null = double authentification pas encore activée
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['actif', 'totp_secret', 'totp_active_le']);
        });
    }
};
