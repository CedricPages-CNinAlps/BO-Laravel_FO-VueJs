<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editer les informations d\'un logo') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <a class="comeback btn btn-primary" role="button" type="button" href="/bo-groupe-mo/footer/manage"
               style="margin-bottom: 40px">Retour à la synthèse</a>

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Logo {{$editFooterLogo['nameLogo']}}
                édition</h1>

            <form class="manage-logo" action="/bo-groupe-mo/footer-logo/update/{{$editFooterLogo['id']}}" method="post">
                {{ method_field('PUT') }}
                @csrf

                <div>

                    <h2 class="font-semibold text-l text-gray-800 leading-tight">
                        Informations générales
                    </h2>

                    <div class="row g-3">

                        <div class="col-sm-12">
                            <h5>Item foter de rattachement</h5><br>
                            <select name="footers_id" id="footers_id" class="up rounded-md shadow-md">
                                <option
                                    value="{{$editFooterLogo['footers_id']}}">{{$editFooterLogo['footers_id']}}</option>
                                @foreach($footers as $footer)
                                    <option value="{{$footer['id']}}">{{$footer['id']}} - {{$footer['item']}}</option>
                                @endforeach
                            </select>
                        </div>

                        <hr class="my-4">

                        <div class="col-sm-6">
                            <h5>Nom de l'agence <i style="font-size: xx-small">(Facultatif)</i></h5>
                            <x-input type="text" class="form-control" name="agence" placeholder="Nom de l'agence"  value="{{$editFooterLogo['agence']}}"></x-input>
                        </div>

                        <div class="col-sm-6">
                            <h5>Nom du logo / Commune</h5>
                            <x-input type="text" class="form-control" name="nameLogo" placeholder="Nom du logo / Commune"
                                     value="{{$editFooterLogo['nameLogo']}}" required></x-input>
                        </div>

                        <div class="col-sm-6">
                            <h5>Lien du logo</h5>
                            {{--                        <x-input type="text" class="form-control" name="srcLogo" placeholder="Structure de l'url"--}}
                            {{--                                 value="{{$editFooterLogo['srcLogo']}}" required></x-input>--}}
                            <x-input id="imgSelect" type="text" class="form-control" name="srcLogo"
                                     placeholder="URL image extérieure au site"
                                     list="imageList" value="{{$editFooterLogo['srcLogo']}}"
                                     required>{{$editFooterLogo['srcLogo']}}</x-input>
                            <datalist id="imageList" class="up rounded-md shadow-md">
                                @foreach($directories as $directory)
                                    @foreach($images as $image)
                                        @if (str_contains($image['path'], $directory) && $directory == "logos")
                                            <option
                                                value="{{$image['path']}}">
                                                {{--                                                {{ ucfirst(str_replace("/storage/assets/","",$image['path']))}}--}}
                                                Nom : {{$image['name']}}
                                            </option>
                                        @endif
                                    @endforeach
                                @endforeach
                            </datalist>
                        </div>

                        <div class="col-sm-6">
                            <h5>Lien vers la page ...</h5>
                            <x-input type="text" class="form-control" name="urlLogo" placeholder="Lien vers la page "
                                     value="{{$editFooterLogo['urlLogo']}}"></x-input>
                        </div>

                        <div class="col-sm-12">
                            <h5>Description du logo</h5>
                            <x-input type="text" class="form-control" name="altLogo" placeholder="Description du logo"
                                     value="{{$editFooterLogo['altLogo']}}" required></x-input>
                        </div>

                        <div class="col-sm-6">
                            <h5>Longueur (px) <i style="font-size: xx-small">(Facultatif)</i></h5>
                            <x-input type="text" class="form-control" name="widthLogo" placeholder="Longueur du logo"
                                     value="{{$editFooterLogo['widthLogo']}}"></x-input>
                        </div>

                        <div class="col-sm-6">
                            <h5>Hauteur (px) <i style="font-size: xx-small">(Facultatif)</i></h5>
                            <x-input type="text" class="form-control" name="heightLogo" placeholder="Hauteur du logo"
                                     value="{{$editFooterLogo['heightLogo']}}"></x-input>
                        </div>

                        <div class="col-sm-12" style="display: flex; justify-content: space-evenly">
                            <div style="display: flex;flex-direction: column;align-items: center">
                                <h5>Image actuelle</h5>
                                <img src="{{$editFooterLogo['srcLogo']}}" style="height: auto; width: 150px !important;">
                                @foreach($images as $image)
                                    @if ($image['path'] === $editFooterLogo['srcLogo'])
                                        <p>{{$image['name']}}</p>
                                    @endif
                                @endforeach
                            </div>
                            <div class="vr" style="height: auto !important;"></div>
                            <div style="display: flex;flex-direction: column;align-items: center">
                                <h5>Image changée</h5>
                                <img id="imgChoozen" alt="Choisissez votre nouvelle image" src=""
                                     style="height: auto; width: 150px !important;"/>
                                <script>
                                    $(document).ready(function () {
                                        $("#imgSelect").change(function () {
                                            var src = $(this).val();
                                            $('#imgChoozen').attr('src', src);
                                        });
                                    });
                                </script>
                            </div>
                        </div>

                    </div>

                    <hr class="my-4">

                    <p class="validation"><strong>Après tous changements</strong> dans les champs
                        d'informations,<strong>
                            cliquez sur "Mettre à jour"</strong>.</p>
                    <x-button class="ml-3 btn-success" style="color: white">
                        {{ __('Mettre à jour') }}
                    </x-button>
                </div>
            </form>
            <div class="container text-center">
                <p class="caution"><strong>Si vous voulez supprimer la carte, cliquez sur "Supprimer".</strong></p>
                <form class="delete-logo" action="/bo-groupe-mo/footer/delete/{{$editFooterLogo['id']}}"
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
