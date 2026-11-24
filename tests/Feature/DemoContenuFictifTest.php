<?php

namespace Tests\Feature;

use App\Console\Commands\DemoContenuFictif as D;
use Tests\TestCase;

// Branche Demo-Contenu-Fictif : dictionnaire des noms réels et vérification finale.
// Ce fichier cite volontairement les noms réels : il est exclu du remplacement appliqué au code.
class DemoContenuFictifTest extends TestCase
{
    public function test_les_noms_reels_sont_remplaces_sans_casser_les_identifiants()
    {
        $this->assertSame(
            "Le Groupe Démo, agences AMN (Villenord) et AMS (Montsud) : https://boutique.groupe-demo.example, l'équipe Démo, Démo-Shop",
            D::rename("Le Groupe MO, agences CMO (Grenoble) et DMO (Chambéry) : https://shop.groupe-mo.fr, l'équipe MO, MO-Shop")
        );
        // identifiants techniques et mots ordinaires intacts
        $this->assertSame('/bo-groupe-mo/brand colorCMO misère emoji', D::rename('/bo-groupe-mo/brand colorCMO misère emoji'));
        $this->assertSame('valest-ville et saint-exemple', D::rename('Bourgoin-Jallieu et saint-egrève'));
    }

    public function test_la_verification_trouve_les_restes_et_ignore_les_faux_positifs()
    {
        $this->assertSame(['Grenoble', 'CMO', 'MO-Shop'], D::realNames('Grenoble, CMO, MO-Shop'));
        $this->assertSame([], D::realNames('DÉMO-SHOP, misère, emoji, colorCMO, Groupe Démo'));
    }
}
