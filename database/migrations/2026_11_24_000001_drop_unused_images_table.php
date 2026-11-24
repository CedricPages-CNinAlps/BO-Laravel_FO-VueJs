<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// N12 : table de l'ancien module `Image` (aucune route, modèle supprimé). Les images du site sont dans `pictures`.
// Supprimée seulement si elle est vide : si des lignes y restent, on ne détruit rien et on le signale.
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('images')) {
            return;
        }
        if (DB::table('images')->exists()) {
            fwrite(STDERR, "N12 : la table `images` n'est pas vide, elle est conservée. À vérifier puis supprimer à la main.\n");

            return;
        }
        Schema::drop('images');
    }

    public function down(): void
    {
        if (! Schema::hasTable('images')) {
            Schema::create('images', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->mediumText('path');
                $table->timestamps();
            });
        }
    }
};
