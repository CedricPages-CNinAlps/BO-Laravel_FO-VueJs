<?php

namespace App\Support;

/**
 * Dossiers d'import des images : les sous-dossiers de public/images/import, là où les images sont enregistrées.
 * Avant, la liste était lue dans storage/app/public/assets (Storage::directories('public/assets')), un dossier
 * qui n'existe que sur le serveur : en local, aucun dossier n'était proposé.
 */
class ImportFolders
{
    /** Noms des dossiers (activities, brands…). */
    public static function names(): array
    {
        return array_map('basename', glob(public_path('images/import/*'), GLOB_ONLYDIR) ?: []);
    }

    /** Même format que l'ancien Storage::directories('public/assets'), attendu par les contrôleurs et les vues. */
    public static function all(): array
    {
        return array_map(fn ($name) => 'public/assets/' . $name, self::names());
    }
}
