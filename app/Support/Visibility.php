<?php

namespace App\Support;

/**
 * D3 : valeurs de la colonne `visibility` (13 tables). Stockées en texte pour ne pas migrer les données :
 * 'on' = en ligne, 'null' (la chaîne) = masqué. Quelques lignes anciennes ont un vrai NULL, traité comme masqué.
 * Côté PHP, passer par ces constantes et par le scope `visible()` (trait HasVisibility).
 * Les vues Blade (boutons de bascule) et les composants Vue comparent encore les chaînes 'on' / 'null'.
 */
final class Visibility
{
    public const ON = 'on';
    public const OFF = 'null';

    /** Règle de validation des boutons de bascule du BO. */
    public const RULE = 'required|in:' . self::ON . ',' . self::OFF;

    /** Libellés du filtre « visibilité » des listes du BO (D2 : était reconstruit dans 10 contrôleurs). */
    public const LABELS = [self::ON => 'En ligne', self::OFF => 'Hors ligne'];
}
