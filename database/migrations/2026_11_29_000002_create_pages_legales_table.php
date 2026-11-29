<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Refonte-BO (B3) : CGU et CGV en base, modifiables dans le BO. Pré-remplies avec le texte des anciens composants Vue
// (database/data/pages-legales.json, extrait une fois de ConditionsGenerales*.vue).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pages_legales', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 100)->unique();
            $table->string('titre');
            $table->string('en_vigueur', 60);
            $table->string('pdf')->nullable();
            $table->longText('contenu');
            $table->timestamps();
        });

        $pages = json_decode(file_get_contents(database_path('data/pages-legales.json')), true);
        foreach ($pages as $page) {
            DB::table('pages_legales')->insert($page + ['created_at' => now(), 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pages_legales');
    }
};
