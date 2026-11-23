<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editer les informations d\'une affirmation de contact') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <a class="comeback btn btn-primary" role="button" type="button"
               href="{{ route('servicescontacts-manage') }}"
               style="margin-bottom: 40px">Retour à la synthèse</a>

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Affirmation de contact
                "{{$editServicesContacts['name']}}" édition</h1>

            <form class="manage-servicescontacts"
                  action="/bo-groupe-mo/servicescontacts/update/{{$editServicesContacts['id']}}" method="post">
                {{ method_field('PUT') }}
                @csrf

                <div>

                    <h2 class="font-semibold text-l text-gray-800 leading-tight">
                        Informations générales
                    </h2>

                    <div class="row g-3">

                        <div class="col-sm-2">
                            <h5>Service</h5>
                            <x-input type="text" class="form-control" name="name" placeholder="Service"
                                     value="{{$editServicesContacts['name']}}" required></x-input>
                        </div>

                        <div class="col-sm-10">
                            <h5>Affirmation de contact</h5>
                            <x-input type="text" class="form-control" name="affirmation"
                                     placeholder="Affirmation de contact"
                                     value="{{$editServicesContacts['affirmation']}}" required></x-input>
                        </div>

                    </div>

                    <hr class="my-5">

                    <p class="validation"><strong>Après tous changements</strong> dans les champs
                        d'informations,<strong>cliquez sur "Mettre à jour".</strong></p>
                    <x-button class="ml-3 btn-success" style="color: white">
                        {{ __('Mettre à jour') }}
                    </x-button>
                </div>
            </form>

            <div class="container text-center">
                <p class="caution"><strong>Si vous voulez supprimer la carte, cliquez sur "Supprimer".</strong></p>
                <form class="delete-servicescontacts"
                      action="/bo-groupe-mo/servicescontacts/delete/{{$editServicesContacts['id']}}"
                      method="post">
                    @method('DELETE')
                    @csrf
                    <x-button class="ml-3 btn btn-danger" type="submit"
                              style="color: white">{{ __('Supprimer') }}</x-button>
                </form>
            </div>

        @else
            <div class="row g-3">
                <div class="col-sm-12">
                    <a class="comeback btn btn-primary" role="button" type="button"
                       href="{{ route('dashboard') }}"
                       style="margin-bottom: 40px; color: white">Retour au dashboard</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif
    </section>
</x-app-layout>
