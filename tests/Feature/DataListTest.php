<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DataListTest extends TestCase
{
    // Chaque test crée seulement les tables dont il a besoin (SQLite en mémoire, vidée entre deux tests).

    protected function setUp(): void
    {
        parent::setUp();
        // En local et en preprod, tout le site est derrière une connexion (en prod, /data est public).
        $this->actingAs((new User())->forceFill(['role' => 'superAdmin']));
    }

    #[DataProvider('lists')]
    public function test_une_liste_publique_ne_renvoie_que_les_elements_en_ligne(string $uri, string $table)
    {
        Schema::create($table, function ($t) {
            $t->id();
            $t->string('visibility')->nullable();
            $t->date('date_limite')->nullable(); // offres d'emploi : celles qui ont expiré ne sont pas publiques (R11)
            $t->timestamps();
        });
        DB::table($table)->insert([['visibility' => 'on'], ['visibility' => 'null'], ['visibility' => null]]);

        $this->getJson('/data/' . $uri)->assertOk()->assertJsonCount(1)->assertJsonPath('0.visibility', 'on');
    }

    public static function lists(): array
    {
        return [
            ['ongletsList', 'header_onglets'], ['activitiesList', 'activities'], ['teamsList', 'teams'],
            ['employeesList', 'employees'], ['articlesList', 'posts'], ['contentsList', 'contents'],
            ['productsList', 'products'], ['brandsList', 'brands'], ['pillarsList', 'pillars'],
            ['jobsOfferList', 'jobs'],
        ];
    }

    public function test_les_reglages_de_la_page_d_accueil_restent_tous_renvoyes()
    {
        // Les limites products, brands et posts ont visibility = NULL mais leur limitvalue sert au front.
        Schema::create('limits', function ($t) {
            $t->id();
            $t->string('visibility')->nullable();
            $t->timestamps();
        });
        DB::table('limits')->insert([['visibility' => 'on'], ['visibility' => null]]);

        $this->getJson('/data/limitsList')->assertOk()->assertJsonCount(2);
    }
}
