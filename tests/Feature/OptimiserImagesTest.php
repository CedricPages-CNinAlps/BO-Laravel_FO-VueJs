<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\File;
use Tests\TestCase;

// F6 : images:optimiser ne touche à rien sans --appliquer ; avec, il réduit et recompresse en gardant l'original.
class OptimiserImagesTest extends TestCase
{
    public function test_simulation_puis_recompression_avec_sauvegarde()
    {
        $dossier = public_path('images/import/test-f6');
        $chemin = "$dossier/lourde.jpg";
        File::ensureDirectoryExists($dossier);
        $gd = imagecreatetruecolor(3600, 2400); // bruit : une photo très lourde, plus large que la limite (2400 px)
        for ($y = 0; $y < 2400; $y += 8) {
            for ($x = 0; $x < 3600; $x += 8) {
                imagefilledrectangle($gd, $x, $y, $x + 7, $y + 7, mt_rand(0, 0xFFFFFF));
            }
        }
        if (! @imagejpeg($gd, $chemin, 100)) {
            File::deleteDirectory($dossier);
            $this->markTestSkipped('écriture d\'un .jpg refusée sur ce poste (antivirus Windows) ; le test tourne sur GitHub.');
        }
        $avant = filesize($chemin);
        $seuil = (int) floor($avant / 1024) - 1; // seule cette image dépasse le seuil

        try {
            $this->artisan('images:optimiser', ['--seuil' => $seuil])->assertSuccessful();
            clearstatcache();
            $this->assertSame($avant, filesize($chemin), 'la simulation n\'écrit rien');

            $this->artisan('images:optimiser', ['--seuil' => $seuil, '--appliquer' => true])->assertSuccessful();
            clearstatcache();
            $this->assertLessThan($avant * 0.9, filesize($chemin));
            $this->assertSame([2400, 1600, 'image/jpeg'], [getimagesize($chemin)[0], getimagesize($chemin)[1], getimagesize($chemin)['mime']]);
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
