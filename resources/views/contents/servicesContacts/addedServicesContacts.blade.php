<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation d\'ajout d\'un servicescontacts') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

        <h1 class="font-semibold text-xl text-gray-800 leading-tight mb-3">
            Nouvelle affirmation de contact
        </h1>

        <h2 class="font-semibold text-l text-gray-800 leading-tight">
            Informations générales
        </h2>

        <div class="row g-6">
            <div class="col-sm-2">
                <h3>Service</h3>
                <p class="up rounded-md shadow-md">{{ $newServicesContacts['name'] }}</p>
            </div>

            <div class="col-sm-10">
                <h3>Affirmation</h3>
                <p class="up rounded-md shadow-md">{{ $newServicesContacts['affirmation'] }}</p>
            </div>

        </div>

        <hr class="my-5">

        <div class="row g-3">
            <div class="col-sm-6">
                <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('servicescontacts-manage') }}"
                   style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
            </div>
            <div class="col-sm-6">
                <a class="btn comeback btn-success" role="button" type="button"
                   href="/bo-groupe-mo/servicescontacts/edit/{{$newServicesContacts['id']}}" style="color: white">Modifier le nouvel ajout</a>
            </div>
            <div class="col-sm-12">
                <form class="delete-servicescontacts" action="/bo-groupe-mo/servicescontacts/delete/{{$newServicesContacts['id']}}"
                      method="post">
                    @method('DELETE')
                    @csrf
                    <x-button class="btn btn-danger" type="submit" style="color: white">{{ __('Supprimer') }}</x-button>
                </form>
            </div>

        </div>


    </section>

</x-app-layout>
