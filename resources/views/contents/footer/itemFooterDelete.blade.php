<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation de la suppression d\'un item du footer') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center" style="padding-right: 100px; padding-left: 100px">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-3">
            L'item a été supprimé avec ses données afférentes
        </h2>
        <a class="comeback btn btn-primary" role="button" type="button" href="/bo-groupe-mo/footer/manage">Retour à la synthèse</a>
    </section>

</x-app-layout>
