<?php

namespace Tests\Feature;

use App\Models\Picture;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class PictureUploadTest extends TestCase
{
    use RefreshDatabase;

    // Envoi réel : redimensionnement par Intervention Image, fichier écrit dans public/images/import/brands, puis effacé.
    public function test_une_image_est_redimensionnee_et_enregistree()
    {
        config(['image.driver' => 'gd']);
        $this->actingAs((new User())->forceFill(['id' => 1, 'role' => 'superAdmin']));
        $cwd = getcwd();
        chdir(public_path()); // le contrôleur écrit en chemin relatif, comme sous Apache (dossier public/)

        try {
            $this->post('/bo-groupe-mo/pictures', [
                'name' => 'Test', 'detail' => 'd', 'folder' => 'brands', 'orientation' => 'paysage', 'tallpaysage' => 'xs',
                'image' => UploadedFile::fake()->image('photo.png', 1000, 500),
            ])->assertRedirect()->assertSessionHas('informations', fn ($info) => str_contains($info, 'L x H : 120x60 px'));

            $picture = Picture::sole();
            $this->assertFileExists(public_path($picture->path));
            $this->assertSame([120, 60], array_slice(getimagesize(public_path($picture->path)), 0, 2));
        } finally {
            chdir($cwd);
            if (isset($picture)) {
                @unlink(public_path($picture->path));
            }
        }
    }
}
