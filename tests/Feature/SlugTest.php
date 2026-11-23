<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Support\Slug;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SlugTest extends TestCase
{
    public function test_le_format_historique_est_conserve()
    {
        $this->assertSame('oeuvre-d-art', Slug::make("Œuvre d'art"));
        $this->assertSame('echafaudage-pro', Slug::make('  Échafaudage  Pro  '));
        $this->assertSame('aplusb', Slug::make('A+B'));            // articles
        $this->assertSame('a-plusb', Slug::make('A+B', '-plus'));  // produits et marques
    }

    public function test_le_premier_numero_libre_est_choisi_sans_limite()
    {
        Schema::create('posts', function ($t) {
            $t->id();
            $t->string('urlSEO')->nullable();
            $t->timestamps();
        });

        $this->assertSame('actu', Slug::unique('actu', Post::class, 'urlSEO'));

        // 30 doublons : l'ancien code s'arrêtait à 25 et laissait urlSEO vide.
        DB::table('posts')->insert(array_merge(
            [['urlSEO' => 'actu']],
            array_map(fn ($n) => ['urlSEO' => 'actu-' . $n], range(1, 30))
        ));
        $this->assertSame('actu-31', Slug::unique('actu', Post::class, 'urlSEO'));

        // Un trou dans la numérotation est réutilisé, comme avant.
        DB::table('posts')->where('urlSEO', 'actu-7')->delete();
        $this->assertSame('actu-7', Slug::unique('actu', Post::class, 'urlSEO'));

        // Un slug voisin (actu-alite) n'est pas confondu avec un doublon numéroté.
        DB::table('posts')->insert(['urlSEO' => 'actu-alite']);
        $this->assertSame('actu-7', Slug::unique('actu', Post::class, 'urlSEO'));
    }
}
