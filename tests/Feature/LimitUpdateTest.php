<?php

namespace Tests\Feature;

use App\Models\Limit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// N10 : une seule méthode pour les 5 formulaires « nombre d'éléments affichés » ; chacun revient sur sa page.
class LimitUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_chaque_formulaire_enregistre_et_revient_sur_sa_page()
    {
        $this->actingAs((new User())->forceFill(['id' => 1, 'role' => 'superAdmin']));
        $limit = Limit::forceCreate(['name' => 'l', 'limitvalue' => 3]);

        foreach ([
            'posts/post-update' => 'posts-manage',
            'product/product-update' => 'products-manage',
            'brand/brand-update' => 'brands-manage',
            'home-page/product-update' => 'homepage-manage',
            'home-page/brand-update' => 'homepage-manage',
            'home-page/post-update' => 'homepage-manage',
        ] as $uri => $back) {
            $value = random_int(4, 99);
            $this->put("/bo-groupe-mo/$uri/{$limit->id}", ['limitvalue' => $value])->assertRedirect(route($back));
            $this->assertEquals($value, $limit->fresh()->limitvalue, $uri);
        }

        $this->put("/bo-groupe-mo/posts/post-update/{$limit->id}", ['limitvalue' => -1])->assertSessionHasErrors('limitvalue');
    }
}
