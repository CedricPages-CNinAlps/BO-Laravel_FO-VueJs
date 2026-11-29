<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Refonte-BO (B2) : textes des pages modifiés dans le BO. Table vide = textes d'origine (config/textes.php).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('textes', function (Blueprint $table) {
            $table->id();
            $table->string('cle', 100)->unique();
            $table->text('valeur');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('textes');
    }
};
