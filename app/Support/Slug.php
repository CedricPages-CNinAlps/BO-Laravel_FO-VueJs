<?php

namespace App\Support;

/**
 * B3 : génération des slugs (urlSEO, urlProduct, urlBrand). Ce code était copié dans 4 contrôleurs.
 */
class Slug
{
    private const FROM = ['Æ', 'æ', 'Œ', 'œ', 'À', 'Á', 'Â', 'Ä', 'Å', 'à', 'á', 'â', 'à', 'ä', 'å', 'Ò', 'Ó', 'Ô', 'Õ', 'Ö', 'Ø', 'ò', 'ó', 'ô', 'õ', 'ö', 'ø', 'È', 'É', 'Ê', 'Ë', 'è', 'é', 'ê', 'ë', 'Ç', 'ç', 'Ì', 'Í', 'Î', 'Ï', 'ì', 'í', 'î', 'ï', 'Ù', 'Ú', 'Û', 'Ü', 'ù', 'ú', 'û', 'ü', 'ÿ', 'Ñ', 'ñ'];
    private const TO = ['ae', 'ae', 'oe', 'oe', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'c', 'c', 'i', 'i', 'i', 'i', 'i', 'i', 'i', 'i', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'y', 'n', 'n'];

    /**
     * Même résultat que l'ancien Url_Rewriting. $plus : 'plus' pour les articles, '-plus' pour les produits
     * et les marques (formats historiques conservés pour ne pas changer les URL futures).
     */
    public static function make(?string $name, string $plus = 'plus'): string
    {
        $name = str_replace(array_merge(self::FROM, ['+']), array_merge(self::TO, [$plus]), trim((string) $name));
        $name = preg_replace('#[^0-9a-z]+#i', '-', trim($name));
        $name = preg_replace('#-{2,3}#', '-', trim($name));

        return strtolower(preg_replace('#[[:space:]]+#', '-', trim($name)));
    }

    /**
     * $base s'il est libre, sinon $base . $suffix . N avec le plus petit N libre, sans limite.
     * Une seule requête (l'ancien code en faisait jusqu'à 50 et s'arrêtait à 25 doublons).
     */
    public static function unique(string $base, string $model, string $column, string $suffix = '-'): string
    {
        // Un slug ne contient que [0-9a-z-] : pas de caractère joker de LIKE à échapper.
        $taken = $model::where($column, $base)
            ->orWhere($column, 'like', $base . $suffix . '%')
            ->pluck($column)
            ->flip();

        if (! isset($taken[$base])) {
            return $base;
        }
        for ($n = 1; isset($taken[$base . $suffix . $n]); $n++) {
        }

        return $base . $suffix . $n;
    }
}
