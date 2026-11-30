{{-- R3 : aperçu du résultat Google d'une fiche article, produit ou marque, mis à jour pendant la saisie (resources/js/backoffice.js) --}}
@props(['type', 'slug' => null, 'titre' => null]) {{-- titre : quand la fiche n'a pas de champ « name » modifiable --}}
@php($section = ['article' => 'actualites', 'produit' => 'nos-produits', 'marque' => 'nos-marques'][$type])
<div class="text-start mt-3">
    <h5>Aperçu dans Google</h5>
    <div class="apercu-google" data-apercu-google="{{ $type }}" data-titre="{{ $titre }}" aria-live="polite">
        <div class="apercu-google__url">{{ preg_replace('#^https?://#', '', url($section)) }}/{{ $slug ?? '…' }}</div>
        <div class="apercu-google__titre"></div>
        <div class="apercu-google__desc"></div>
    </div>
    <p class="apercu-google__alerte form-text text-danger mb-0"></p>
</div>
