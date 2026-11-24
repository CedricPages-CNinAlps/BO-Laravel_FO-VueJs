<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class BackOfficeValidationTest extends TestCase
{
    // Chaque test crée seulement les tables dont il a besoin (SQLite en mémoire, vidée entre deux tests).

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs((new User())->forceFill(['id' => 1, 'role' => 'superAdmin']));
    }

    public function test_un_champ_obligatoire_vide_est_refuse_avec_un_message_en_francais()
    {
        $this->from('/bo-groupe-mo/team/edit/1')
            ->put('/bo-groupe-mo/team/update/1', ['name' => '', 'img' => 'x.jpg', 'alt' => 'x'])
            ->assertRedirect('/bo-groupe-mo/team/edit/1')
            ->assertSessionHasErrors(['name' => 'Le champ nom est obligatoire.']);
    }

    public function test_les_longueurs_et_les_types_sont_controles()
    {
        Schema::create('teams', function ($t) {
            $t->id();
            $t->timestamps();
        });

        $this->put('/bo-groupe-mo/employee/update/1', [
            'teams_id' => 1, 'first_name' => str_repeat('a', 46), 'last_name' => 'B',
            'img' => 'x.jpg', 'alt' => 'x',
        ])->assertSessionHasErrors(['first_name', 'teams_id']); // trop long ; équipe inexistante

        $this->put('/bo-groupe-mo/product/update/1', ['name' => 'P', 'brand' => 'B', 'description' => 'D',
            'src' => 's', 'alt' => 'a', 'price' => 'gratuit', 'rating' => 12])
            ->assertSessionHasErrors(['price', 'rating']);
    }

    public function test_le_dossier_d_import_doit_etre_un_dossier_reel_de_public_images_import()
    {
        $this->post('/bo-groupe-mo/pictures', ['name' => 'x', 'folder' => 'brands'])
            ->assertSessionDoesntHaveErrors('folder');

        foreach (['../../', 'inexistant', 'brands/../..'] as $folder) {
            $this->post('/bo-groupe-mo/pictures', ['name' => 'x', 'folder' => $folder])
                ->assertSessionHasErrors('folder');
        }
    }

    public function test_la_visibilite_n_accepte_que_on_ou_null()
    {
        $this->put('/bo-groupe-mo/brand/manage-update/1', ['visibility' => 'peut-etre'])
            ->assertSessionHasErrors('visibility');

        // Les images n'avaient aucune validation avant la bascule commune (D2).
        $this->put('/bo-groupe-mo/pictures/manage-update/1', ['visibility' => 'peut-etre'])
            ->assertSessionHasErrors('visibility');
    }

    public function test_la_bascule_publie_puis_depublie_et_revient_a_la_liste()
    {
        Schema::create('brands', function ($t) {
            $t->id();
            $t->string('visibility')->nullable();
            $t->timestamps();
        });
        $id = DB::table('brands')->insertGetId(['visibility' => 'null']);

        $this->put('/bo-groupe-mo/brand/manage-update/' . $id, ['visibility' => 'on'])
            ->assertRedirect(route('brands-manage'));
        $this->assertSame('on', DB::table('brands')->find($id)->visibility);

        $this->put('/bo-groupe-mo/brand/manage-update/' . $id, ['visibility' => 'null']);
        $this->assertSame('null', DB::table('brands')->find($id)->visibility);
    }

    public function test_une_agence_sans_adresse_ni_horaires_reste_modifiable()
    {
        // Cas réel : « Démo Shop », la boutique en ligne.
        Schema::create('agences', function ($t) {
            $t->id();
            foreach (['name', 'localisation', 'logo', 'alt', 'address', 'city', 'country', 'hours_week',
                         'hours_end_week', 'hours_weekend', 'phone', 'mail'] as $c) {
                $t->string($c); // NOT NULL, comme en base
            }
            $t->double('latitude');
            $t->double('longitude');
            $t->integer('postal_code');
            $t->timestamps();
        });
        $id = DB::table('agences')->insertGetId(array_fill_keys(['name', 'localisation', 'logo', 'alt', 'address',
            'city', 'country', 'hours_week', 'hours_end_week', 'hours_weekend', 'phone', 'mail'], 'x')
            + ['latitude' => 45, 'longitude' => 5, 'postal_code' => 38000]);

        $this->put('/bo-groupe-mo/agence/update/' . $id, [
            'name' => 'Démo Shop', 'localisation' => 'En ligne', 'latitude' => 45.1, 'longitude' => 5.7,
            'logo' => 'shop.png', 'alt' => 'Démo Shop', 'postal_code' => 38000,
        ])->assertSessionHasNoErrors()->assertOk(); // la page « agence modifiée » s'affiche

        $this->assertSame('', DB::table('agences')->find($id)->address);
    }
}
