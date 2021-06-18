<style>

    .comeback {
        margin: 20px;
        color: white !important;
        text-transform: uppercase;
        font-weight: bold !important;
    }

</style>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation de la suppression d\'onglet au header') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            L'onglet a été supprimé
        </h2>
        <a class="comeback btn btn-primary" role="button" type="button" href="/bo-groupe-mo/header/manage">Retour à la synthèse</a>
    </section>

</x-app-layout>
