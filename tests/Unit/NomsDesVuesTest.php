<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * F5 : le serveur (Linux) distingue majuscules et minuscules, pas Windows. Un view('…') mal écrit marche sur le poste
 * et donne une erreur 500 en prod (cas réel : contents.pillar.PillarDelete pour pillarDelete.blade.php).
 */
class NomsDesVuesTest extends TestCase
{
    public function test_chaque_vue_appelee_existe_avec_la_meme_casse()
    {
        $racine = dirname(__DIR__, 2);
        $fautes = [];
        $fichiers = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($racine . '/app'));
        foreach ($fichiers as $fichier) {
            if ($fichier->getExtension() !== 'php') {
                continue;
            }
            $code = preg_replace('#^\s*//.*$#m', '', file_get_contents($fichier->getPathname())); // lignes commentées ignorées
            // view('…') et response()->view('…') ; pas $this->view('…') des Mailables (gabarit Laravel « view.name » inutilisé)
            preg_match_all("/(?<!\\\$this->)\bview\(\s*'([A-Za-z0-9_.\-]+)'/", $code, $m);
            foreach ($m[1] as $nom) {
                $parties = explode('.', $nom);
                $parties[] = array_pop($parties) . '.blade.php';
                $dossier = $racine . '/resources/views';
                foreach ($parties as $partie) {
                    if (! in_array($partie, scandir($dossier) ?: [], true)) {
                        $fautes[] = $fichier->getFilename() . " : $nom";
                        continue 2;
                    }
                    $dossier .= '/' . $partie;
                }
            }
        }

        $this->assertSame([], $fautes);
    }
}
