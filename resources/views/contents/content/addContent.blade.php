<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter un nouveau contenu') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

        <a class="comeback btn btn-primary ml-3" role="button" type="button" href="/bo-groupe-mo/content/manage"
           style="margin-bottom: 40px">Retour à la synthèse</a>

        <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Nouveau contenu</h1>

        <form class="newcontent" method="POST" action="{{ route('added-content') }}">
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
                        <x-label for="position" class="form-label">Zone de rattachement dans la page</x-label>
                        <select name="position" id="position" class="up rounded-md shadow-md" required>
                            <option value="">Choisir la zone de rattachement .....</option>
                                <option value="top">Haut de page</option>
                            <option value="center">Centre de page (après grand titre)</option>
                            <option value="bottom">Bas de page (après grand titre ou avant footer)</option>
                        </select>
                    </div>

                    <div class="col-sm-12">
                        <x-label for="titre_h2" class="form-label">Titre H3 <i style="font-size: xx-small">(Facultatif)</i></x-label>
                        <x-input type="text" class="form-control" name="titre_h2" placeholder="Titre H3"></x-input>
                    </div>

                    <div class="col-sm-9">
                        <x-label for="content" class="form-label">Contenu</x-label>
                        <textarea type="textarea" class="form-control" name="content" placeholder="Contenu"
                                 style="height: 350px; max-width: 1300px"></textarea>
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

                </div>

                <hr class="my-5">

                <p class="validation"><strong>Pour confirmer le nouveau contenu, cliquez sur "Ajouter".</strong></p>
                <x-button class="ml-3 btn-success">
                    {{ __('Ajouter') }}
                </x-button>
            </div>
        </form>

    </section>

</x-app-layout>
