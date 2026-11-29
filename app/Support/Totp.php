<?php

namespace App\Support;

/**
 * Codes à 6 chiffres des applications d'authentification (RFC 6238, HMAC-SHA1, 30 s), sans dépendance.
 * Testé sur le vecteur de la RFC (tests/Feature/ComptesTest.php).
 */
class Totp
{
    private const ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    /** Nouvelle clé secrète en base 32 (160 bits), à saisir dans l'application. */
    public static function secret(): string
    {
        return self::base32(random_bytes(20));
    }

    public static function code(string $secret, ?int $instant = null): string
    {
        $pas = intdiv($instant ?? time(), 30);
        $hash = hash_hmac('sha1', pack('J', $pas), self::decoder($secret), true);
        $decalage = ord($hash[19]) & 0x0f;
        $nombre = (unpack('N', substr($hash, $decalage, 4))[1] & 0x7fffffff) % 1000000;

        return str_pad((string) $nombre, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Code juste à ±30 s près (décalage d'horloge du téléphone). Renvoie le pas de temps utilisé, pour refuser
     * qu'un même code serve deux fois, ou null si le code est faux.
     */
    public static function verifier(string $secret, string $code, ?int $instant = null): ?int
    {
        $code = preg_replace('/\s+/', '', $code);
        if (! preg_match('/^\d{6}$/', $code)) {
            return null;
        }
        $instant ??= time();
        foreach ([0, -30, 30] as $ecart) {
            if (hash_equals(self::code($secret, $instant + $ecart), $code)) {
                return intdiv($instant + $ecart, 30);
            }
        }

        return null;
    }

    /** Lien otpauth:// : ouvre directement l'application sur téléphone. */
    public static function lien(string $secret, string $compte): string
    {
        return 'otpauth://totp/' . rawurlencode('Groupe MO BO:' . $compte) . '?secret=' . $secret . '&issuer=' . rawurlencode('Groupe MO BO');
    }

    public static function base32(string $octets): string
    {
        $bits = '';
        foreach (str_split($octets) as $c) {
            $bits .= str_pad(decbin(ord($c)), 8, '0', STR_PAD_LEFT);
        }

        return implode('', array_map(fn ($b) => self::ALPHABET[bindec(str_pad($b, 5, '0'))], str_split($bits, 5)));
    }

    private static function decoder(string $base32): string
    {
        $bits = '';
        foreach (str_split(strtoupper(rtrim($base32, '='))) as $c) {
            $bits .= str_pad(decbin(strpos(self::ALPHABET, $c)), 5, '0', STR_PAD_LEFT);
        }

        return implode('', array_map(fn ($o) => chr(bindec($o)), array_filter(str_split($bits, 8), fn ($o) => strlen($o) === 8)));
    }
}
