<?php

namespace Tests\Feature;

use App\Models\DesignSetting;
use App\Models\User;
use App\Support\Design;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Onglet « Charte graphique » : réservé au super admin et à l'admin, valeurs validées avant d'atteindre le CSS du site.
class DesignSettingsTest extends TestCase
{
    use RefreshDatabase;

    private function en(string $role): void
    {
        $this->actingAs((new User())->forceFill(['id' => 1, 'name' => 'x', 'email' => 'x@x.fr', 'role' => $role]));
    }

    private function formulaire(array $changes = []): array
    {
        $valeurs = array_map(fn ($v) => is_bool($v) ? (int) $v : $v, Design::valeurs());

        return array_merge($valeurs, $changes);
    }

    public function test_seuls_super_admin_et_admin_ont_acces()
    {
        foreach (['editor', 'reader', 'commerce', 'rh'] as $role) {
            $this->en($role);
            $this->get('/bo-groupe-mo/design')->assertForbidden();
            $this->put('/bo-groupe-mo/design', $this->formulaire())->assertForbidden();
        }
        $this->en('admin');
        $this->get('/bo-groupe-mo/design')->assertOk()->assertSee('reglages-design', false)->assertSee('Revenir à la charte graphique');
    }

    public function test_par_defaut_la_charte_graphique()
    {
        $css = Design::css();
        $this->assertStringContainsString('--titre:#079e39', $css);
        $this->assertStringContainsString("--police:'Fira Sans'", $css);
        $this->assertStringContainsString('--t-h1:clamp(53px, calc(34px + 3.2vw), 96px)', $css);
        $this->assertStringContainsString('--casse-h2:uppercase', $css);
        $this->assertStringContainsString('fonts/Fira/fira-sans-latin-700-normal.woff2', $css);
    }

    public function test_enregistrement_mis_en_ligne_et_retour_a_la_charte()
    {
        $this->en('superAdmin');
        Design::css(); // remplit le cache : l'enregistrement doit le vider
        $this->put('/bo-groupe-mo/design', $this->formulaire(['couleur_titres' => '#123ABC', 'police_texte' => 'jakarta', 'police_titres' => 'jakarta', 'h2_majuscules' => null]))
            ->assertRedirect(route('design-edit'));

        $css = Design::css();
        $this->assertStringContainsString('--titre:#123abc', $css);
        $this->assertStringContainsString('--casse-h2:none', $css); // case décochée = non envoyée
        $this->assertStringNotContainsString('Fira Sans', $css);     // police non utilisée : pas téléchargée

        $this->delete('/bo-groupe-mo/design')->assertRedirect(route('design-edit'));
        $this->assertSame(0, DesignSetting::count());
        $this->assertStringContainsString('--titre:#079e39', Design::css());
    }

    public function test_aucune_saisie_libre_n_atteint_le_css()
    {
        $this->en('admin');
        $this->put('/bo-groupe-mo/design', $this->formulaire([
            'couleur_titres' => 'red;}</style><script>alert(1)</script>',
            'taille_h1' => 500,
            'police_texte' => "x;}body{display:none",
        ]))->assertSessionHasErrors(['couleur_titres', 'taille_h1', 'police_texte']);
        $this->assertSame(0, DesignSetting::count());

        // Valeur modifiée à la main en base : ignorée, la charte reprend.
        DesignSetting::create(['cle' => 'couleur_texte', 'valeur' => '#fff;}</style>']);
        $this->assertStringContainsString('--texte:#373838;', Design::construire(Design::valeurs()));
    }

    public function test_teintes_derivees()
    {
        $this->assertSame('#ffffff', Design::melange('#000000', '#ffffff', 1));
        $this->assertSame('#808080', Design::melange('#000000', '#ffffff', .5));
    }
}
