<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class NotFoundTest extends TestCase
{
    // Pas de RefreshDatabase : la migration header_onglets (date() sans colonne) casse la base de test.

    /** @dataProvider missing */
    public function test_un_identifiant_inexistant_donne_une_404(string $method, string $uri, string $table)
    {
        // Certains contrôleurs lisent aussi pictures ou users avant de chercher l'élément.
        foreach (array_unique([$table, 'pictures', 'users']) as $name) {
            Schema::create($name, function ($t) {
                $t->id();
                $t->timestamps();
            });
        }

        $this->actingAs((new User())->forceFill(['role' => 'superAdmin']))
            ->call($method, '/bo-groupe-mo/' . $uri)
            ->assertNotFound();
    }

    public function missing(): array
    {
        return [
            'suppression d\'un article (exemple de l\'analyse)' => ['DELETE', 'posts/delete/999', 'posts'],
            'édition d\'une marque'                            => ['GET', 'brand/edit/999', 'brands'],
            'mise à jour d\'un produit'                        => ['PUT', 'product/update/999', 'products'],
            'réglage de la page d\'accueil'                    => ['GET', 'home-page/edit/999', 'limits'],
            'fiche d\'un contact archivé'                      => ['GET', 'contactsaved/show/999', 'contact_saves'],
            'suppression d\'un salarié'                        => ['DELETE', 'employee/delete/999', 'employees'],
        ];
    }
}
