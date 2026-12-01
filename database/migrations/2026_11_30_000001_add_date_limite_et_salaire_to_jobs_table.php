<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// R11 : date limite et salaire chiffré des offres, pour Google pour l'emploi (JobPosting validThrough, baseSalary).
// Le champ texte « salary » reste celui affiché aux candidats.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            $table->date('date_limite')->nullable();               // dernier jour de candidature ; passée, l'offre quitte le site
            $table->unsignedInteger('salaire_min')->nullable();    // euros bruts
            $table->unsignedInteger('salaire_max')->nullable();
            $table->string('salaire_periode', 5)->nullable();      // HOUR, MONTH ou YEAR (valeurs schema.org)
        });
    }

    public function down(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            $table->dropColumn(['date_limite', 'salaire_min', 'salaire_max', 'salaire_periode']);
        });
    }
};
