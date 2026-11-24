<?php

namespace Tests\Feature;

use App\Models\Picture;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PicturePickerTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_formulaire_ne_charge_que_ses_dossiers_et_les_images_deja_choisies()
    {
        foreach (['/images/import/products/a.jpg', '/images/import/products/b.jpg', '/images/import/brands/c.jpg', '/images/import/teams/d.jpg'] as $path) {
            Picture::forceCreate(['name' => basename($path), 'image' => basename($path), 'path' => $path, 'detail' => 'long texte']);
        }

        $this->assertEqualsCanonicalizing(
            ['/images/import/products/a.jpg', '/images/import/products/b.jpg'],
            Picture::forPicker(['products'])->pluck('path')->all()
        );

        // image actuelle d'un autre dossier, champs vides ignorés
        $pictures = Picture::forPicker(['products'], ['src' => '/images/import/brands/c.jpg', 'src1' => null])->get();
        $this->assertCount(3, $pictures);
        $this->assertSame(['name', 'path'], array_keys($pictures->first()->getAttributes()));
    }
}
