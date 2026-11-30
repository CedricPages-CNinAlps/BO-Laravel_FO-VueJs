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
            $this->assertSame('image/webp', getimagesize(public_path($picture->path))['mime']); // F6 : PNG envoyé, WebP enregistré
        } finally {
            chdir($cwd);
            if (isset($picture)) {
                @unlink(public_path($picture->path));
            }
        }
    }

    /** Envoie les images données (même réglages que ci-dessus), puis rend les lignes créées ; les fichiers sont effacés à la fin. */
    private function upload(array $images, callable $check): void
    {
        config(['image.driver' => 'gd']);
        $this->actingAs((new User())->forceFill(['id' => 1, 'role' => 'superAdmin']));
        $cwd = getcwd();
        chdir(public_path());

        try {
            foreach ($images as $image) {
                $this->post('/bo-groupe-mo/pictures', [
                    'name' => 'Test', 'detail' => 'd', 'folder' => 'brands', 'orientation' => 'paysage', 'tallpaysage' => 'xs', 'image' => $image,
                ])->assertRedirect()->assertSessionHasNoErrors();
            }
            $check(Picture::all());
        } finally {
            chdir($cwd);
            Picture::all()->each(fn ($p) => @unlink(public_path($p->path)));
        }
    }

    // N3 : avant, le nom était date('YmdHis') seul : un double-clic écrasait le premier fichier et deux lignes le partageaient.
    public function test_deux_envois_dans_la_meme_seconde_donnent_deux_fichiers()
    {
        $this->freezeSecond(); // les deux envois partagent la même date

        $this->upload([UploadedFile::fake()->image('a.png', 300, 150), UploadedFile::fake()->image('b.png', 300, 150)], function ($pictures) {
            $this->assertCount(2, $pictures);
            $this->assertNotSame($pictures[0]->path, $pictures[1]->path);
            $this->assertMatchesRegularExpression('#^/images/import/brands/\d{14}-[a-z0-9]{6}\.webp$#', $pictures[0]->path);
            $pictures->each(fn ($p) => $this->assertFileExists(public_path($p->path)));
        });
    }

    // L'extension ne vient plus du nom donné par le client : une vraie image PNG nommée .html est enregistrée en .webp (F6).
    public function test_l_extension_vient_du_contenu_et_non_du_nom()
    {
        $tmp = tempnam(storage_path('framework/testing'), 'n3');
        imagepng(imagecreatetruecolor(300, 150), $tmp);

        try {
            $this->upload([new UploadedFile($tmp, 'photo.html', null, null, true)], function ($pictures) {
                $this->assertStringEndsWith('.webp', $pictures->sole()->path);
            });
        } finally {
            @unlink($tmp);
        }
    }
}
