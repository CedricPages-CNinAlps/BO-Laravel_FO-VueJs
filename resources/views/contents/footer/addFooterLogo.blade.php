<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter un nouveau logo') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <a class="comeback btn btn-primary ml-3" role="button" type="button" href="/bo-groupe-mo/footer/manage"
               style="margin-bottom: 40px">Retour à la synthèse</a>

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Nouveau logo</h1>

            <form class="newEmployee" method="POST" action="{{ route('added-logo') }}">
                @csrf
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Informations générales
                    </h2>
                    <div class="row g-3">

                        <div class="col-sm-12">
                            <x-label for="footers_id" class="form-label">Item de rattachement dans le footer</x-label>
                            <select name="footers_id" id="footers_id" class="up rounded-md shadow-md" required>
                                <option value="">Choisir l'item de rattachement .....</option>
                                @foreach($footers as $footer)
                                    <option value="{{$footer['id']}}">{{$footer['id']}} - {{$footer['item']}}</option>
                                @endforeach
                            </select>
                        </div>

                        <hr class="my-4">

                        <div class="col-sm-3">
                            <x-label for="agence" class="form-label">Nom de l'agence <i style="font-size: xx-small">(Facultatif)</i></x-label>
                            <x-input type="text" class="form-control" name="agence" placeholder="Nom de l'agence"></x-input>
                        </div>

                        <div class="col-sm-3">
                            <x-label for="nameLogo" class="form-label">Nom logo / Commune</x-label>
                            <x-input type="text" class="form-control" name="nameLogo" placeholder="Nom de logo / Commune"
                                     required></x-input>
                        </div>

                        <div class="col-sm-3">
                            <x-label for="widthLogo" class="form-label">Longueur (px) <i style="font-size: xx-small">(Facultatif)</i>
                            </x-label>
                            <x-input type="number" class="form-control" name="widthLogo"
                                     placeholder="Longueur (px)"></x-input>
                        </div>

                        <div class="col-sm-3">
                            <x-label for="heightLogo" class="form-label">Hauteur (px) <i style="font-size: xx-small">(Facultatif)</i>
                            </x-label>
                            <x-input type="number" class="form-control" name="heightLogo"
                                     placeholder="Hauteur (px)"></x-input>
                        </div>

                        <div class="col-sm-12">
                            <x-label for="urlLogo" class="form-label">Lien vers la page ...</x-label>
                            <x-input type="text" class="form-control" name="urlLogo" placeholder="Lien vers la page "
                                     value="https://"></x-input>
                        </div>

                        <div class="col-sm-6">
                            <x-label for="srcLogo" class="form-label">Lien du logo
                            </x-label>
                            {{--                        <x-input type="text" class="form-control" name="srcLogo" placeholder="Lien"--}}
                            {{--                                 required></x-input>--}}
                            <x-input id="imgSelect" type="text" class="form-control" name="srcLogo"
                                     placeholder="URL image extérieure au site"
                                     list="imageList" required></x-input>
                            <datalist id="imageList" class="up rounded-md shadow-md">
                                @foreach($directories as $directory)
                                    @foreach($images as $image)
                                        @if (str_contains($image['path'], $directory) && $directory == "logos")
                                            <option
                                                value="{{$image['path']}}">
                                                {{--{{ ucfirst(str_replace("/storage/assets/","",$image['path']))}}--}}
                                                Nom : {{$image['name']}}
                                            </option>
                                        @endif
                                    @endforeach
                                @endforeach
                            </datalist>
                        </div>

                        <div class="col-sm-6">
                            <x-label for="altLogo" class="form-label">Description du logo
                            </x-label>
                            <x-input type="text" class="form-control" name="altLogo" placeholder="Description"
                                     required></x-input>
                        </div>
                        <div class="col-sm-12" style="display: flex; justify-content: center">
                            <div style="display: flex;flex-direction: column;align-items: center">
                                <h5>Image chargée</h5>
                                <img id="imgChoozen" alt="Choisissez votre nouvelle image" src=""
                                     style="height: auto; width: 300px !important;"/>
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

                    <hr class="my-5">

                    <p class="validation"><strong>Pour confirmer la nouveau logo, cliquez sur "Ajouter".</strong></p>
                    <x-button class="ml-3 btn-success" style="color: white">
                        {{ __('Ajouter') }}
                    </x-button>
                </div>
            </form>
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
