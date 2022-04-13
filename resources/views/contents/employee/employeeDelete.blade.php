<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation de la suppression d\'un collaborateur') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center" style="padding-right: 100px; padding-left: 100px">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-3">
            Le collaborateur a été supprimé
        </h2>
        <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('employees-manage') }}">Retour à la synthèse</a>
    </section>

</x-app-layout>
