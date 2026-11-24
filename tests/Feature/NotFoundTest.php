<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class NotFoundTest extends TestCase
{
    // Chaque test crée seulement les tables dont il a besoin (SQLite en mémoire, vidée entre deux tests).

    #[DataProvider('missing')]
    public function test_un_identifiant_inexistant_donne_une_404(string $method, string $uri, string $table, array $data = [])
    {
        // Certains contrôleurs lisent aussi pictures ou users avant de chercher l'élément.
        foreach (array_unique([$table, 'pictures', 'users']) as $name) {
            Schema::create($name, function ($t) {
                $t->id();
                $t->timestamps();
            });
        }

        $this->actingAs((new User())->forceFill(['role' => 'superAdmin']))
            ->call($method, '/bo-groupe-mo/' . $uri, $data)
            ->assertNotFound();
    }

    public static function missing(): array
    {
        return [
            'suppression d\'un article (exemple de l\'analyse)' => ['DELETE', 'posts/delete/999', 'posts'],
            'édition d\'une marque'                            => ['GET', 'brand/edit/999', 'brands'],
            // Formulaire valide : depuis B4, un formulaire invalide est refusé avant la recherche.
            'mise à jour d\'un produit'                        => ['PUT', 'product/update/999', 'products',
                ['name' => 'P', 'brand' => 'B', 'description' => 'D', 'src' => 's.jpg', 'alt' => 'a']],
            'réglage de la page d\'accueil'                    => ['GET', 'home-page/edit/999', 'limits'],
            'fiche d\'un contact archivé'                      => ['GET', 'contactsaved/show/999', 'contact_saves'],
            'suppression d\'un salarié'                        => ['DELETE', 'employee/delete/999', 'employees'],
        ];
    }
}
