<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

/**
 * Remplace laravelcollective/html (abandonné, bloqué à Laravel 10) pour les 14 formulaires de recherche du BO.
 * Mêmes appels (alias `Form` dans config/app.php) et même HTML, vérifié par tests/Feature/FormTest.php.
 * shortcut: seulement open/close/text/select/button, sans relecture de old() ; à compléter si une vue en demande plus.
 */
class Form
{
    public static function open(array $options = []): HtmlString
    {
        $method = strtoupper($options['method'] ?? 'post');
        unset($options['method']);
        $token = $method === 'GET' ? '' : '<input name="_token" type="hidden" value="' . e(csrf_token()) . '">';

        return self::html('<form' . self::attributes(['method' => $method === 'GET' ? 'GET' : 'POST', 'action' => url()->current(), 'accept-charset' => 'UTF-8'] + $options) . '>' . $token);
    }

    public static function close(): HtmlString
    {
        return self::html('</form>');
    }

    public static function text(string $name, $value = null, array $options = []): HtmlString
    {
        return self::html('<input' . self::attributes($options + ['name' => $name, 'type' => 'text', 'value' => $value]) . '>');
    }

    public static function select(string $name, $list = [], $selected = null, array $options = []): HtmlString
    {
        $html = '';
        if (isset($options['placeholder'])) {
            $html .= '<option' . self::attributes(['selected' => $selected === null ? 'selected' : null, 'value' => '']) . '>' . e($options['placeholder'], false) . '</option>';
            unset($options['placeholder']);
        }
        foreach ($list as $value => $label) {
            $isSelected = $selected !== null && (string) $value === (string) $selected;
            $html .= '<option' . self::attributes(['value' => $value, 'selected' => $isSelected ? 'selected' : null]) . '>' . e($label, false) . '</option>';
        }

        return self::html('<select' . self::attributes($options + ['name' => $name]) . '>' . $html . '</select>');
    }

    // Le libellé n'est pas échappé, comme avec laravelcollective : les vues y mettent une icône SVG.
    public static function button(string $label, array $options = []): HtmlString
    {
        return self::html('<button' . self::attributes($options + ['type' => 'button']) . '>' . $label . '</button>');
    }

    private static function attributes(array $attributes): string
    {
        $html = '';
        foreach ($attributes as $key => $value) {
            if ($value !== null) {
                $html .= ' ' . $key . '="' . e($value, false) . '"';
            }
        }

        return $html;
    }

    private static function html(string $html): HtmlString
    {
        return new HtmlString($html);
    }
}
