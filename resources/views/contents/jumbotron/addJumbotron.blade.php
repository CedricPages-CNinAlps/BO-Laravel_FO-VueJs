<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter un nouveau jumbotron') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))
            <a class="comeback btn btn-primary ml-3" role="button" type="button" href="{{ route('jumbotrons-manage') }}"
               style="margin-bottom: 40px">Retour à la synthèse</a>

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Nouveau jumbotron</h1>

            <form class="newJumbotron" method="POST" action="{{ route('added-jumbotron') }}">
                @csrf
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Informations générales
                    </h2>
                    <div class="row g-3">

                        <div class="col-sm-3">
                            <x-label for="header_onglets_id" class="form-label">Page de rattachement</x-label>
                            <select name="header_onglets_id" id="header_onglets_id" class="up rounded-md shadow-md"
                                    required>
                                <option value="">Choisir la page de rattachement .....</option>
                                @foreach($onglets as $onglet)
                                    <option value="{{$onglet['id']}}">{{$onglet['id']}} - {{$onglet['onglet']}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-sm-9">
                            <x-label for="title" class="form-label">Titre</x-label>
                            <textarea id="editorTitre" style="height: 300px !important;" type="textarea" class="form-control" name="title" placeholder="Titre"></textarea>
                        </div>

                        <div class="col-sm-6">
                            <x-label for="img" class="form-label">Lien de l'image</x-label>
                            {{--                        <x-input type="text" class="form-control" name="img" placeholder="Lien"--}}
                            {{--                                 required></x-input>--}}
                            <x-input id="imgSelect" type="text" class="form-control" name="img"
                                     placeholder="URL image extérieure au site"
                                     list="imageList" required></x-input>
                            <datalist id="imageList" class="up rounded-md shadow-md">
                                @foreach($directories as $directory)
                                    @foreach($images as $image)
                                        @if (str_contains($image['path'], $directory) && $directory == "jumbotrons")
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
                            <x-label for="alt" class="form-label">Description de l'image</x-label>
                            <x-input type="text" class="form-control" name="alt" placeholder="Description"
                                     required></x-input>
                        </div>

                        <div class="col-sm-12" style="display: flex; justify-content: center">
                            <div style="display: flex;flex-direction: column;align-items: center">
                                <h5>Image chargée</h5>
                                <img id="imgChoozen" alt="Choisissez votre nouvelle image" src=""
                                     style="height: auto; width: 600px !important;"/>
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

{{--                        <div class="col-sm-12">--}}
{{--                            <x-label for="content" class="form-label">Contenu (Facultatif)</x-label>--}}
{{--                            <textarea type="textarea" id="editor2" class="form-control" name="content"--}}
{{--                                      placeholder="Contenu" style="height: 350px"></textarea>--}}
{{--                        </div>--}}

                    </div>

                    <hr class="my-5">

                    <p class="validation"><strong>Pour confirmer le nouveau jumbotron, cliquez sur "Ajouter".</strong>
                    </p>
                    <x-button class="ml-3 btn-success" style="color: white">
                        {{ __('Ajouter') }}
                    </x-button>
                </div>
            </form>

        @else
            <div class="row g-3">
                <div class="col-sm-12">
                    <a class="comeback btn btn-primary" role="button" type="button"
                       href="{{ route('jumbotrons-manage') }}"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif
    </section>

</x-app-layout>
