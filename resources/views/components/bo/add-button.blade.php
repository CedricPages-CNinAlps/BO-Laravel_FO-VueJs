{{-- D2 : texte d'aide et bouton « Ajouter » des formulaires de création du BO ; what = « la nouvelle agence »… --}}
@props(['what'])
<hr class="my-5">
<p class="validation"><strong>Pour confirmer {{ $what }}, cliquez sur "Ajouter".</strong></p>
<x-button class="ml-3 btn-success" style="color: white">
    {{ __('Ajouter') }}
</x-button>
