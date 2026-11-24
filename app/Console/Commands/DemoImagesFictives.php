<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Branche Demo-Contenu-Fictif : remplace chaque image réelle par une image fictive de même nom, format et dimensions.
 * Logos du groupe et des agences → logo Cedevium (resources/demo/) ; logos de marques → SVG au nom fictif de la marque ;
 * autres images → aplat coloré avec le libellé fictif de ce qu'elles représentent (produit, collaborateur, article…).
 * Lancée par demo:contenu-fictif, après la base (les libellés en viennent).
 */
class DemoImagesFictives extends Command
{
    protected $signature = 'demo:images-fictives {--sortie= : écrit dans ce dossier (arborescence de public/) au lieu de remplacer sur place}';

    protected $description = 'Remplace les images, logos et favicon par des images fictives (démo)';

    private const FONT = 'C:/Windows/Fonts/arialbd.ttf';

    // Une couleur par dossier : les images d'un même usage se ressemblent
    private const COLORS = [
        'products' => [38, 70, 83], 'brands' => [42, 157, 143], 'employees' => [233, 196, 106], 'teams' => [244, 162, 97],
        'jumbotrons' => [231, 111, 81], 'post-articles' => [69, 123, 157], 'activities' => [29, 53, 87], 'pillars' => [168, 218, 220],
        'agencies' => [106, 76, 147], 'networks' => [25, 130, 196], 'other' => [138, 154, 91], 'qrcode' => [60, 60, 60],
    ];

    private array $labels = [];

    private ?string $out = null;

    /** Fichier à écrire : en place, ou dans --sortie (quand un antivirus interdit à PHP de modifier les images existantes). */
    private function target(string $file): string
    {
        if (! $this->out) {
            return $file;
        }
        $target = $this->out.'/'.str_replace('\\', '/', substr($file, strlen(public_path()) + 1));
        @mkdir(dirname($target), 0775, true);

        return $target;
    }

    public function handle(): int
    {
        if (app()->environment('production')) {
            $this->error('Interdit en production.');

            return self::FAILURE;
        }
        $this->out = $this->option('sortie') ? rtrim($this->option('sortie'), '/\\') : null;
        $this->labels = $this->labelsFromDatabase();
        $logoSvg = resource_path('demo/cedevium-logo.svg');
        $logoPng = resource_path('demo/cedevium-logo.png');

        $count = ['logo' => 0, 'marque' => 0, 'image' => 0];
        $files = array_merge(glob(public_path('images/import/*/*')), glob(public_path('assets/logos/*')), glob(public_path('assets/reseau/*')));
        foreach ($files as $file) {
            if (! is_file($file) || basename($file) === '.htaccess') {
                continue;
            }
            $folder = basename(dirname($file));
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            $web = '/'.str_replace('\\', '/', substr($file, strlen(public_path()) + 1));

            if ($folder === 'logos') { // logos du groupe et des agences
                $ext === 'svg' ? copy($logoSvg, $this->target($file)) : $this->resizeLogo($logoPng, $file, $ext);
                $count['logo']++;
            } elseif ($ext === 'svg') {
                file_put_contents($this->target($file), $this->svg($this->labels[$web] ?? $this->folderLabel($folder), self::COLORS[$folder] ?? [90, 90, 90]));
                $count['marque']++;
            } else {
                // Bandeaux et visuels de fond : le site écrit déjà un titre par-dessus, pas de grand libellé
                $label = in_array($folder, ['jumbotrons', 'other'], true) ? '' : ($this->labels[$web] ?? $this->folderLabel($folder));
                $this->raster($file, $ext, $label, self::COLORS[$folder] ?? [90, 90, 90]);
                $count['image']++;
            }
        }
        // Images citées en base mais absentes du dépôt (envoyées en prod depuis) : créées, sinon la démo a des cases vides
        $created = 0;
        foreach ($this->labels as $web => $label) {
            $file = public_path(ltrim($web, '/'));
            if (! str_starts_with($web, '/images/import/') || is_file($file) || ! preg_match('/\.(svg|png|jpe?g|webp)$/i', $web)) {
                continue;
            }
            $folder = basename(dirname($file));
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            $ext === 'svg'
                ? file_put_contents($this->target($file), $this->svg($label, self::COLORS[$folder] ?? [90, 90, 90]))
                : $this->raster($file, $ext, in_array($folder, ['jumbotrons', 'other'], true) ? '' : $label, self::COLORS[$folder] ?? [90, 90, 90]);
            $created++;
        }
        $this->info("Images absentes du dépôt créées : $created");

        // Aperçu de la boutique (BlocAgenceDetail.vue) : n'existait qu'en prod
        $this->raster(public_path('images/import/apercu-boutique-demo.jpg'), 'jpg', 'Démo Shop', [7, 158, 57]);
        foreach (['Cedevium_CS_Logotype.ico', 'favicon.ico'] as $ico) {
            copy(resource_path('demo/cedevium-favicon.ico'), $this->target(public_path($ico)));
        }
        $this->info("Images : {$count['logo']} logos Cedevium, {$count['marque']} SVG, {$count['image']} images, favicon.");

        return self::SUCCESS;
    }

    /** Chemin public de l'image → libellé fictif lu en base (nom de marque, de produit, de collaborateur…). */
    private function labelsFromDatabase(): array
    {
        $labels = [];
        $add = function (string $table, array $columns, callable $label) use (&$labels) {
            foreach (DB::table($table)->get() as $row) {
                foreach ($columns as $column) {
                    if (! empty($row->$column)) {
                        $labels[$row->$column] ??= $label($row);
                    }
                }
            }
        };
        $add('brands', ['src'], fn ($r) => $r->name);
        $add('products', ['src', 'src1', 'src2', 'src3', 'src4'], fn ($r) => $r->name);
        $add('employees', ['img'], fn ($r) => "{$r->first_name} {$r->last_name}");
        $add('teams', ['img'], fn ($r) => $r->name);
        $add('posts', ['img'], fn ($r) => $r->name);
        $add('activities', ['img', 'homeImg'], fn ($r) => $r->name);
        $add('pillars', ['img'], fn ($r) => $r->name);
        $add('jumbotrons', ['img'], fn ($r) => strip_tags((string) $r->title));
        // Les autres (médiathèque seule) prennent l'intitulé de leur dossier : « Produit », « Bandeau »…

        return $labels;
    }

    private function folderLabel(string $folder): string
    {
        return ['products' => 'Produit', 'brands' => 'Marque', 'employees' => 'Collaborateur', 'teams' => 'Équipe', 'jumbotrons' => 'Bandeau',
            'post-articles' => 'Article', 'activities' => 'Activité', 'pillars' => 'Pilier', 'agencies' => 'Agence', 'networks' => 'Réseau',
            'qrcode' => 'QR code', 'reseau' => 'Prix démo'][$folder] ?? 'Image fictive';
    }

    private function svg(string $label, array $rgb): string
    {
        $label = htmlspecialchars(mb_strimwidth($label, 0, 28, '…'), ENT_XML1);
        $color = vsprintf('rgb(%d,%d,%d)', $rgb);

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 160" width="400" height="160">
  <rect width="400" height="160" rx="18" fill="#fff"/>
  <circle cx="62" cy="80" r="38" fill="$color"/>
  <text x="62" y="93" font-family="Arial, sans-serif" font-size="38" font-weight="700" fill="#fff" text-anchor="middle">{$this->initials($label)}</text>
  <text x="115" y="92" font-family="Arial, sans-serif" font-size="26" font-weight="700" fill="#222">$label</text>
</svg>

SVG;
    }

    private function initials(string $label): string
    {
        return htmlspecialchars(mb_strtoupper(mb_substr(preg_replace('/[^\p{L}]/u', '', $label), 0, 1) ?: '?'), ENT_XML1);
    }

    /** Image de mêmes dimensions et format : dégradé de la couleur du dossier, libellé centré, mention « image fictive ». */
    private function raster(string $file, string $ext, string $label, array $rgb): void
    {
        $size = @getimagesize($file);
        [$w, $h] = $size ? [$size[0], $size[1]] : [800, 600];
        $im = imagecreatetruecolor($w, $h);
        for ($y = 0; $y < $h; $y++) { // dégradé vertical
            $k = 1 - 0.35 * $y / max(1, $h - 1);
            imageline($im, 0, $y, $w, $y, imagecolorallocate($im, (int) ($rgb[0] * $k), (int) ($rgb[1] * $k), (int) ($rgb[2] * $k)));
        }
        $white = imagecolorallocate($im, 255, 255, 255);
        $label = mb_strimwidth($label, 0, 40, '…');
        if (is_file(self::FONT)) {
            if ($label !== '') {
                $this->centered($im, $label, max(8, min($w / max(8, mb_strlen($label)) * 1.4, $h / 6)), $white, $w, $h / 2);
                $this->centered($im, 'Image fictive', max(6, min($w, $h) / 18), $white, $w, $h / 2 + min($w, $h) / 6);
            } else { // bandeau : mention discrète en bas, le titre du site s'affiche au centre
                $this->centered($im, 'Image fictive', max(6, min($w, $h) / 22), $white, $w, $h - min($w, $h) / 14);
            }
        } else {
            imagestring($im, 5, 10, (int) ($h / 2) - 8, $label, $white);
        }
        $file = $this->target($file);
        match ($ext) {
            'png' => imagepng($im, $file),
            'webp' => imagewebp($im, $file, 80),
            default => imagejpeg($im, $file, 80),
        };
    }

    private function centered($im, string $text, float $size, int $color, int $w, float $y): void
    {
        $box = imagettfbbox($size, 0, self::FONT, $text);
        if ($box[2] - $box[0] > $w * 0.85) { // trop large : police réduite pour tenir dans l'image
            $size *= $w * 0.85 / ($box[2] - $box[0]);
            $box = imagettfbbox($size, 0, self::FONT, $text);
        }
        imagettftext($im, $size, 0, (int) (($w - ($box[2] - $box[0])) / 2), (int) $y, $color, self::FONT, $text);
    }

    /** Logo Cedevium aux dimensions de l'ancien logo (fond blanc pour le JPG, transparent sinon). */
    private function resizeLogo(string $source, string $file, string $ext): void
    {
        $size = @getimagesize($file);
        [$w, $h] = $size ? [$size[0], $size[1]] : [600, 425];
        $src = imagecreatefrompng($source);
        $im = imagecreatetruecolor($w, $h);
        imagesavealpha($im, true);
        imagefill($im, 0, 0, $ext === 'png' || $ext === 'webp' ? imagecolorallocatealpha($im, 255, 255, 255, 127) : imagecolorallocate($im, 255, 255, 255));
        $ratio = min($w / imagesx($src), $h / imagesy($src));
        [$dw, $dh] = [(int) (imagesx($src) * $ratio), (int) (imagesy($src) * $ratio)];
        imagecopyresampled($im, $src, (int) (($w - $dw) / 2), (int) (($h - $dh) / 2), 0, 0, $dw, $dh, imagesx($src), imagesy($src));
        $file = $this->target($file);
        match ($ext) {
            'png' => imagepng($im, $file),
            'webp' => imagewebp($im, $file, 90),
            default => imagejpeg($im, $file, 90),
        };
    }
}
