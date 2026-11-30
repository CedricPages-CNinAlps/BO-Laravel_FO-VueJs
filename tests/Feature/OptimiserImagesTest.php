<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\File;
use Tests\TestCase;

// F6 : images:optimiser ne touche à rien sans --appliquer ; avec, il réduit et recompresse en gardant l'original.
class OptimiserImagesTest extends TestCase
{
    public function test_simulation_puis_recompression_avec_sauvegarde()
    {
        if (PHP_OS_FAMILY === 'Windows') {
            // l'antivirus du poste bloque ou interrompt PHP quand il écrit un .jpg dans public/ ; le test tourne sur GitHub (Linux)
            $this->markTestSkipped("écriture d'images bloquée par l'antivirus Windows ; testé sur GitHub.");
        }
        $dossier = public_path('images/import/test-f6');
        $chemin = "$dossier/lourde.jpg";
        File::ensureDirectoryExists($dossier);
        // bruit en carrés de 3 px, non alignés sur les blocs JPEG de 8 px : se comprime comme une vraie photo
        $gd = imagecreatetruecolor(2600, 1000); // plus large que la limite (2400 px)
        for ($y = 0; $y < 1000; $y += 3) {
            for ($x = 0; $x < 2600; $x += 3) {
                imagefilledrectangle($gd, $x, $y, $x + 2, $y + 2, mt_rand(0, 0xFFFFFF));
            }
        }
        imagejpeg($gd, $chemin, 100);
        $avant = filesize($chemin);
        $seuil = (int) floor($avant / 1024) - 1; // seule cette image dépasse le seuil

        try {
            $this->artisan('images:optimiser', ['--seuil' => $seuil])->assertSuccessful();
            clearstatcache();
            $this->assertSame($avant, filesize($chemin), 'la simulation n\'écrit rien');

            $this->artisan('images:optimiser', ['--seuil' => $seuil, '--appliquer' => true])->assertSuccessful();
            clearstatcache();
            $this->assertLessThan($avant * 0.9, filesize($chemin));
            $this->assertSame([2400, 923, 'image/jpeg'], [getimagesize($chemin)[0], getimagesize($chemin)[1], getimagesize($chemin)['mime']]);
            $sauvegardes = glob(storage_path('app/images-originales/*/test-f6/lourde.jpg'));
            $this->assertCount(1, $sauvegardes);
            $this->assertSame($avant, filesize($sauvegardes[0]));
        } finally {
            File::deleteDirectory($dossier);
            foreach (glob(storage_path('app/images-originales/*/test-f6/lourde.jpg')) as $copie) {
                File::deleteDirectory(dirname($copie, 2));
            }
        }
    }
}
