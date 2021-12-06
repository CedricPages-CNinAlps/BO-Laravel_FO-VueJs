<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editer les informations d\'un jumbotron') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

        <a class="comeback btn btn-primary" role="button" type="button" href="/bo-groupe-mo/jumbotron/manage"
           style="margin-bottom: 40px">Retour à la synthèse</a>

        <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Jumbotron {{$editJumbotron['title']}} édition</h1>

        <form class="manage-jumbotron" action="/bo-groupe-mo/jumbotron/update/{{$editJumbotron['id']}}" method="post">
            {{ method_field('PUT') }}
            @csrf

            <div>

                <h2 class="font-semibold text-l text-gray-800 leading-tight">
                    Informations générales
                </h2>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <h5>Pages de rattachement</h5>
                        <select name="header_onglets_id" id="header_onglets_id" class="up rounded-md shadow-md" required>
                            <option value="{{$editJumbotron['header_onglets_id']}}">{{$editJumbotron['header_onglets_id']}}</option>
                            @foreach($onglets as $onglet)
                                <option value="{{$onglet['id']}}">{{$onglet['id']}} - {{$onglet['onglet']}}</option>
                            @endforeach
                        </select>

                    </div>

                    <div class="col-sm-6">
                        <h5>Titre</h5>
                        <x-input type="text" class="form-control" name="title" placeholder="Titre"
                                 value="{{$editJumbotron['title']}}" required></x-input>
                    </div>

                    <div class="col-sm-9">
                        <h5>Contenu</h5>
                        <textarea type="textarea" class="form-control" name="content" placeholder="Contenu" style="height: 350px"
                                 value="{{$editJumbotron['content']}}" required>{{$editJumbotron['content']}}</textarea>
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
                        <h5>Lien de l'image</h5>
{{--                        <x-input type="text" class="form-control" name="img" placeholder="Lien"--}}
{{--                                 value="{{$editJumbotron['img']}}" required></x-input>--}}
                        <x-input type="text" class="form-control" name="img" placeholder="URL image extérieure au site"
                                 list="imageList" value="{{$editJumbotron['img']}}" required>{{$editJumbotron['img']}}</x-input>
                        <datalist id="imageList" class="up rounded-md shadow-md">
                            @foreach($directories as $directory)
                                @foreach($images as $image)
                                    @if (str_contains($image['path'], $directory) && $directory == "jumbotrons")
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
                        <h5>Description de l'image</h5>
                        <x-input type="text" class="form-control" name="alt" placeholder="Description"
                                 value="{{$editJumbotron['alt']}}" required></x-input>
                    </div>

                </div>

                <hr class="my-5">

                <p class="validation"><strong>Après tous changements</strong> dans les champs d'informations,<strong>cliquez
                        sur
                        "Mettre à jour"</strong>.</p>
                <x-button class="ml-3 btn-success" style="color: white">
                    {{ __('Mettre à jour') }}
                </x-button>
            </div>
        </form>
        <div class="container text-center">
            <p class="caution"><strong>Si vous voulez supprimer la carte, cliquez sur "Supprimer".</strong></p>
            <form class="delete-jumbotron" action="/bo-groupe-mo/jumbotron/delete/{{$editJumbotron['id']}}"
                  method="post">
                @method('DELETE')
                @csrf
                <x-button class="ml-3 btn btn-danger" type="submit" style="color: white">{{ __('Supprimer') }}</x-button>
            </form>
        </div>
    </section>
</x-app-layout>
