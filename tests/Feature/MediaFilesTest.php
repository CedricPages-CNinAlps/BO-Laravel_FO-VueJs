<?php

namespace Tests\Feature;

use App\Models\Picture;
use App\Models\User;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

// N1 et N2 : noms des fichiers envoyés, et fichiers effacés à la suppression. Écrit réellement dans public/, puis nettoie.
class MediaFilesTest extends TestCase
{
    use RefreshDatabase;

    private array $files = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs((new User())->forceFill(['id' => 1, 'role' => 'superAdmin']));
    }

    protected function tearDown(): void
    {
        File::delete($this->files);
        parent::tearDown();
    }

    private function file(string $path): string
    {
        File::ensureDirectoryExists(dirname(public_path($path)));
        File::put(public_path($path), 'x');

        return $this->files[] = public_path($path);
    }

    public function test_une_video_nommee_en_html_est_enregistree_sous_un_nom_aleatoire_avec_l_extension_de_son_contenu()
    {
        // vrai début de MP4 sous un nom en .html (Laravel refuse déjà .php, mais .html aurait été servi comme une page : XSS) ; UploadedFile réel, car le faux de Laravel déduit le type du nom
        $tmp = tempnam(storage_path('framework/testing'), 'n1');
        $this->files[] = $tmp;
        file_put_contents($tmp, "\x00\x00\x00\x18ftypisom\x00\x00\x02\x00isomiso2" . str_repeat("\x00", 64));
        $probe = public_path('videos/n1-probe.mp4');
        if (! @rename($tmp, $probe) || ! @rename($probe, $tmp)) {
            $this->files[] = $probe;
            $this->markTestSkipped('rename() vers un .mp4 refusé sur ce poste (antivirus Windows) : le contrôleur ne peut pas déplacer le fichier envoyé.');
        }
        $cwd = getcwd();
        chdir(public_path()); // le contrôleur écrit en chemin relatif, comme sous Apache

        try {
            $this->post('/bo-groupe-mo/videos', [
                'name' => 'Test', 'detail' => 'd',
                'video' => new UploadedFile($tmp, 'piege.html', null, null, true),
                'image' => UploadedFile::fake()->image('apercu.php.png'),
            ])->assertRedirect(route('videos.index'));
        } finally {
            chdir($cwd);
        }

        $video = Video::sole();
        $this->files[] = public_path($video->path);
        $this->files[] = public_path($video->pathimage);
        $this->assertMatchesRegularExpression('#^/videos/[A-Za-z0-9]{40}\.mp4$#', $video->path);
        $this->assertMatchesRegularExpression('#^/videos/[A-Za-z0-9]{40}\.png$#', $video->pathimage);
        $this->assertFileExists(public_path($video->path));
    }

    // N8 : les envois piégés sont refusés avant toute écriture (contenu lu, pas le nom ; dossier limité à la liste).
    public function test_envois_pieges_refuses()
    {
        // vrai fichier : le faux de Laravel déduit son type du nom, la validation ne lirait pas le contenu
        $php = function (string $name) {
            file_put_contents($this->files[] = $tmp = tempnam(storage_path('framework/testing'), 'n8'), '<?php echo "x";');

            return new UploadedFile($tmp, $name, null, null, true);
        };

        $this->post('/bo-groupe-mo/pictures', ['name' => 'n', 'detail' => 'd', 'folder' => 'brands', 'image' => $php('photo.png')])
            ->assertSessionHasErrors('image');
        $this->post('/bo-groupe-mo/pictures', ['name' => 'n', 'detail' => 'd', 'folder' => '../../..', 'image' => UploadedFile::fake()->image('a.png')])
            ->assertSessionHasErrors('folder');
        $this->post('/bo-groupe-mo/videos', ['name' => 'n', 'detail' => 'd', 'video' => $php('film.mp4'), 'image' => UploadedFile::fake()->image('a.png')])
            ->assertSessionHasErrors('video');
        $this->post('/bo-groupe-mo/videos', ['name' => 'n', 'detail' => 'd', 'video' => $php('film.php'), 'image' => UploadedFile::fake()->image('a.png')])
            ->assertSessionHasErrors('video');

        $this->assertSame(0, Picture::count() + Video::count());
    }

    public function test_supprimer_une_image_ne_touche_ni_le_fichier_partage_ni_celui_du_meme_nom_dans_un_autre_dossier()
    {
        $shared = $this->file('images/import/brands/n2-test.png');
        $homonym = $this->file('images/import/products/n2-test.png');
        $a = Picture::forceCreate(['name' => 'a', 'image' => 'n2-test.png', 'path' => '/images/import/brands/n2-test.png']);
        $b = Picture::forceCreate(['name' => 'b', 'image' => 'n2-test.png', 'path' => '/images/import/brands/n2-test.png']);

        $this->delete("/bo-groupe-mo/pictures/{$a->id}")->assertRedirect(route('pictures.index'));
        $this->assertFileExists($shared, 'encore utilisé par la ligne b');
        $this->assertFileExists($homonym, 'autre dossier, autre image');

        $this->delete("/bo-groupe-mo/pictures/{$b->id}");
        $this->assertFileDoesNotExist($shared, 'dernière ligne : fichier effacé');
        $this->assertFileExists($homonym);
        $this->assertSame(0, Picture::count());
    }

    // N4 : la description n'était jamais enregistrée ; N7 : un fichier envoyé écrivait son chemin temporaire dans `image`.
    public function test_modifier_une_image_enregistre_nom_et_description_et_ignore_un_fichier()
    {
        $picture = Picture::forceCreate(['name' => 'avant', 'detail' => 'ancienne', 'image' => 'x.png', 'path' => '/images/import/brands/x.png']);

        $this->put("/bo-groupe-mo/pictures/{$picture->id}", [
            'name' => 'après', 'detail' => 'nouvelle description',
            'image' => UploadedFile::fake()->image('autre.png'), 'path' => '/ailleurs.png',
        ])->assertRedirect(route('pictures.index'));

        $picture->refresh();
        $this->assertSame(['après', 'nouvelle description', 'x.png', '/images/import/brands/x.png'],
            [$picture->name, $picture->detail, $picture->image, $picture->path]);
    }

    // N7 : un fichier envoyé à la modification remplaçait le modèle (erreur 500) ou écrivait son chemin temporaire.
    public function test_modifier_une_video_enregistre_nom_et_description_et_ignore_un_fichier()
    {
        $video = Video::forceCreate(['name' => 'avant', 'detail' => 'ancienne', 'video' => 'f.mp4', 'path' => '/videos/f.mp4', 'pathimage' => '/videos/f.png']);

        $this->put("/bo-groupe-mo/videos/{$video->id}", [
            'name' => 'après', 'detail' => 'nouvelle description',
            'video' => UploadedFile::fake()->create('autre.mp4', 10, 'video/mp4'), 'path' => '/ailleurs.mp4',
        ])->assertRedirect(route('videos.index'));

        $video->refresh();
        $this->assertSame(['après', 'nouvelle description', 'f.mp4', '/videos/f.mp4', '/videos/f.png'],
            [$video->name, $video->detail, $video->video, $video->path, $video->pathimage]);
    }

    public function test_supprimer_une_video_n_efface_pas_l_image_de_la_mediatheque_qui_lui_sert_d_apercu()
    {
        $poster = $this->file('images/import/post-articles/n2-apercu.png');
        $own = $this->file('videos/n2-apercu.png');
        $movie = $this->file('videos/n2-film.mp4');
        $v1 = Video::forceCreate(['name' => 'v', 'detail' => 'd', 'video' => 'n2-film.mp4', 'path' => '/videos/n2-film.mp4', 'pathimage' => '/images/import/post-articles/n2-apercu.png']);
        $v2 = Video::forceCreate(['name' => 'w', 'detail' => 'd', 'video' => 'absent.mp4', 'path' => '/videos/absent.mp4', 'pathimage' => '/videos/n2-apercu.png']);

        $this->delete("/bo-groupe-mo/videos/{$v1->id}")->assertRedirect(route('videos.index'));
        $this->assertFileDoesNotExist($movie);
        $this->assertFileExists($poster);

        $this->delete("/bo-groupe-mo/videos/{$v2->id}");
        $this->assertFileDoesNotExist($own, 'aperçu envoyé avec la vidéo : effacé');
    }
}
