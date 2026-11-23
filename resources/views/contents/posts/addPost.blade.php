<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter une nouveau article') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))
            <a class="comeback btn btn-primary ml-3" role="button" type="button" href="{{ route('posts-manage') }}"
               style="margin-bottom: 40px">Retour à la synthèse</a>

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Nouvel article</h1>
            <div>
                <form class="newArticle" method="post" action="{{ route('added-article') }}">
                    @csrf
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        <strong>Etape 1</strong><br>
                        Image et description pour la carte de l'article
                    </h2>
                    <div class="row g-3">

                        <div class="col-sm-12">
                            <x-label for="name" class="form-label">Titre de l'article</x-label>
                            <x-input type="text" class="form-control attention" name="name"
                                     placeholder="Nom de l'article"
                                     required></x-input>
                            <p><i style="color: red"><strong> &uarr; &uarr; &uarr; Attention : le titre défini l'URL
                                        d'accès à l'article, ceux-ci sont définitif une fois l'enregistrement effectué
                                        &uarr; &uarr; &uarr;</strong></i></p>
                        </div>

                        <div class="col-sm-12">
                            <x-label for="abstract" class="form-label">Résumé de l'article</x-label>
                            <textarea type="textarea" id="editor2" class="form-control" name="abstract"
                                      placeholder="Résumé de l'article"
                                      style="height: 400px; max-width: 1300px"></textarea>
                        </div>

                        <div class="col-sm-6">
                            <x-label for="alt" class="form-label">Description de l'image</x-label>
                            <x-input type="text" class="form-control" name="alt"
                                     placeholder="Description balise Alt" required></x-input>
                        </div>

                        <div class="col-sm-6">
                            <x-label for="img" class="form-label">Lien de l'image</x-label>
                            <x-input id="imgSelect" type="text" class="form-control" name="img"
                                     placeholder="URL image extérieure au site"
                                     list="imageList" required></x-input>
                            <datalist id="imageList" class="up rounded-md shadow-md">
                                @foreach($directories as $directory)
                                    @foreach($images as $image)
                                        @if (str_contains($image['path'], $directory) && $directory == "post-articles")
                                            <option
                                                value="{{$image['path']}}">
                                                Nom : {{$image['name']}}
                                            </option>
                                        @endif
                                    @endforeach
                                @endforeach
                            </datalist>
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

                    <p class="validation"><strong>Pour confirmer le nouveau post, cliquez sur "Ajouter".</strong></p>
                    <x-button class="ml-3 btn-success" style="color: white">
                        {{ __('Ajouter') }}
                    </x-button>

                </form>
            </div>
        @else
            <div class="row g-3">
                <div class="col-sm-12">
                    <a class="comeback btn btn-primary" role="button" type="button"
                       href="{{ route('posts-manage') }}"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif

    </section>

</x-app-layout>
