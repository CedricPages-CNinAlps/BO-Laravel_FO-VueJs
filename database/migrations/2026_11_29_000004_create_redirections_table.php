<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Refonte-BO (B5) : redirections 301 gérées dans le BO. Pré-remplies avec les 241 « RedirectPermanent » du .htaccess
// de production (database/data/redirections.json, extrait une fois de structure-robots/.htaccess).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('redirections', function (Blueprint $table) {
            $table->id();
            $table->string('source', 500)->unique();
            $table->string('cible', 500);
            $table->unsignedInteger('utilisations')->default(0);
            $table->timestamp('derniere_utilisation')->nullable();
            $table->timestamps();
        });

        $regles = json_decode(file_get_contents(database_path('data/redirections.json')), true);
        foreach (array_chunk($regles, 100) as $lot) {
            DB::table('redirections')->insert(array_map(fn ($r) => $r + ['created_at' => now(), 'updated_at' => now()], $lot));
        }

        // adresses des articles, marques et produits supprimés : notées dans deleted_urls, mais jamais appliquées jusqu'ici
        if (Schema::hasTable('deleted_urls')) {
            foreach (DB::table('deleted_urls')->whereNotNull('urlDeleted')->whereNotNull('urlRedirect')->get() as $d) {
                if (str_ends_with($d->urlDeleted, '/') || $d->urlDeleted === $d->urlRedirect) {
                    continue; // élément sans adresse : la règle par préfixe redirigerait toute la rubrique
                }
                DB::table('redirections')->insertOrIgnore(['source' => $d->urlDeleted, 'cible' => $d->urlRedirect, 'created_at' => now(), 'updated_at' => now()]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('redirections');
    }
};
