<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Intervention\Image\ImageManager;

/**
 * F6 : recompresse les images lourdes de la médiathèque, à lancer sur chaque serveur (les images envoyées par le BO
 * n'existent qu'en prod). Même nom et même format : aucune adresse ne change, ni en base ni dans les contenus.
 * Sans --appliquer, n'écrit rien et affiche le gain attendu.
 */
class OptimiserImages extends Command
{
    protected $signature = 'images:optimiser
        {--seuil=500 : poids minimal traité, en Ko}
        {--largeur=2400 : largeur maximale, en pixels (aucune image du site ne s\'affiche plus large)}
        {--appliquer : écrit les fichiers (sinon simple simulation)}';

    protected $description = 'Recompresse les images lourdes de public/images/import (simulation par défaut)';

    public function handle(): int
    {
        $manager = config('image.driver') === 'imagick' ? ImageManager::imagick() : ImageManager::gd();
        $seuil = (int) $this->option('seuil') * 1024;
        $largeur = (int) $this->option('largeur');
        $appliquer = (bool) $this->option('appliquer');
        $sauvegarde = storage_path('app/images-originales/' . now()->format('Y-m-d-His'));

        $lignes = [];
        $avantTotal = $apresTotal = 0;
        foreach (File::allFiles(public_path('images/import')) as $fichier) {
            $format = strtolower($fichier->getExtension());
            if (! in_array($format, ['jpg', 'jpeg', 'png', 'webp'], true) || $fichier->getSize() < $seuil) {
                continue;
            }
            try {
                $image = $manager->read($fichier->getPathname());
                if ($image->width() > $largeur) {
                    $image->scaleDown(width: $largeur);
                }
                $encode = match ($format) {
                    'png' => $image->toPng(),
                    'webp' => $image->toWebp(quality: 80),
                    default => $image->toJpeg(quality: 82, progressive: true),
                };
            } catch (\Throwable $e) {
                $this->warn("Ignorée ({$e->getMessage()}) : {$fichier->getRelativePathname()}");
                continue;
            }

            $avant = $fichier->getSize();
            $apres = strlen((string) $encode);
            if ($apres > $avant * 0.9) {
                continue; // moins de 10 % de gain : on garde l'original
            }
            if ($appliquer) {
                File::ensureDirectoryExists(dirname($sauvegarde . '/' . $fichier->getRelativePathname()));
                File::copy($fichier->getPathname(), $sauvegarde . '/' . $fichier->getRelativePathname());
                File::put($fichier->getPathname(), (string) $encode);
            }
            $avantTotal += $avant;
            $apresTotal += $apres;
            $lignes[] = [$fichier->getRelativePathname(), $this->ko($avant), $this->ko($apres), round(100 - 100 * $apres / $avant) . ' %'];
        }

        if (! $lignes) {
            $this->info('Aucune image à recompresser.');

            return self::SUCCESS;
        }
        $this->table(['Image', 'Avant', 'Après', 'Gain'], $lignes);
        $bilan = count($lignes) . ' image(s) : ' . $this->ko($avantTotal) . ' → ' . $this->ko($apresTotal);
        $this->info($appliquer ? "$bilan. Originaux copiés dans $sauvegarde" : "$bilan (simulation : relancer avec --appliquer pour écrire)");

        return self::SUCCESS;
    }

    private function ko(int $octets): string
    {
        return number_format($octets / 1024, 0, ',', ' ') . ' Ko';
    }
}
