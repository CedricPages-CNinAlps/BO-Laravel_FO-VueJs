<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter un nouveau jumbotron') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

        <a class="comeback btn btn-primary ml-3" role="button" type="button" href="/bo-groupe-mo/jumbotron/manage"
           style="margin-bottom: 40px">Retour à la synthèse</a>

        <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Nouveau jumbotron</h1>

        <form class="newJumbotron" method="POST" action="{{ route('added-jumbotron') }}">
            @csrf
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Informations générales
                </h2>
                <div class="row g-3">

                    <div class="col-sm-6">
                        <x-label for="header_onglets_id" class="form-label">Page de rattachement</x-label>
                        <select name="header_onglets_id" id="header_onglets_id" class="up rounded-md shadow-md" required>
                            <option value="">Choisir la page de rattachement .....</option>
                            @foreach($onglets as $onglet)
                            <option value="{{$onglet['id']}}">{{$onglet['id']}} - {{$onglet['onglet']}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-sm-6">
                        <x-label for="title" class="form-label">Titre</x-label>
                        <x-input type="text" class="form-control" name="title" placeholder="Titre" required></x-input>
                    </div>

                    <div class="col-sm-9">
                        <x-label for="content" class="form-label">Contenu</x-label>
                        <textarea type="textarea" class="form-control" name="content" placeholder="Contenu" required style="height: 350px"></textarea>
                    </div>

                    <div class="col-sm-3">
                        <x-label class="form-label">Utilisation du bloc</x-label>
                        <div style="text-align: left; font-size: 14px">Vous pouvez utiliser dans cette partie des
                            balises de mise en forme HTML, en y entourant le texte voulu. <br><br>
                            <ul>
                                <li><u>Texte en gras :</u> &lt;strong&gt; <strong>Gras</strong> &lt;/strong&gt;</li>
                                <li><u>Texte en italique :</u> &lt;i&gt; <i>Italique</i> &lt;/i&gt;</li>
                                <li><u>Texte en souligné :</u> &lt;u&gt; <u>Souligné</u> &lt;/u&gt;</li>
                                <li><u>Faire une liste :</u>
                                    <blockquote>&lt;ul&gt;
                                        <ul>
                                            <li>&lt;li&gt; Point 1 &lt;/li&gt;</li>
                                            <li>&lt;li&gt; Point ... &lt;/li&gt;</li>
                                        </ul> &lt;/ul&gt;
                                    </blockquote>
                                </li>
                                <li><u>Mettre un lien :</u><br> &lt;a href="https://fr.wikipedia.org/"&gt; <a href="https://fr.wikipedia.org/">Wikipedia</a> &lt;/a&gt;</li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <x-label for="img" class="form-label">Lien de l'image</x-label>
{{--                        <x-input type="text" class="form-control" name="img" placeholder="Lien"--}}
{{--                                 required></x-input>--}}
                        <x-input type="text" class="form-control" name="img" placeholder="URL image extérieure au site"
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

                </div>

                <hr class="my-5">

                <p class="validation"><strong>Pour confirmer le nouveau jumbotron, cliquez sur "Ajouter".</strong></p>
                <x-button class="ml-3 btn-success" style="color: white">
                    {{ __('Ajouter') }}
                </x-button>
            </div>
        </form>

    </section>

</x-app-layout>
