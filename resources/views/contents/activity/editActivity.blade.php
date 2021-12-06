<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editer les informations d\'une activité') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

        <a class="comeback btn btn-primary" role="button" type="button" href="/bo-groupe-mo/activity/manage"
           style="margin-bottom: 40px">Retour à la synthèse</a>

        <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Activité {{$editActivity['name']}} édition</h1>

        <form class="manage-activity" action="/bo-groupe-mo/activity/update/{{$editActivity['id']}}" method="post">
            {{ method_field('PUT') }}
            @csrf

            <div>

                <h2 class="font-semibold text-l text-gray-800 leading-tight">
                    Informations générales
                </h2>

                <div class="row g-3">
                    <div class="col-sm-12">
                        <h5>Nom de l'activité</h5>
                        <x-input type="text" class="form-control" name="name" placeholder="Nom de l'activité"
                                 value="{{$editActivity['name']}}" required></x-input>
                    </div>

                    <div class="col-sm-9">
                        <h5>Description</h5>
                        <textarea type="text" class="form-control" name="description" placeholder="Description"
                                 value="{{$editActivity['description']}}" required style="height: 350px">{{$editActivity['description']}}</textarea>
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
                    <div class="col-sm-12">
                        <ul style="text-align: left; font-size: 14px">
                            <li><u>Afficher une image :</u><br>
                                &lt;div class="image"&gt;
                                &lt;img width="500" height="500" src="<i><u><strong>...LIEN DE L'IMAGE...</strong></u></i>"
                                alt="<i><u><strong>...DESCRIPTION DE L'IMAGE...</strong></u></i>" &gt;
                                &lt;/div&gt;
                            </li>
                            <li><u>Afficher une vidéo Youtube :</u><br>
                                <img height="10" src="/assets/other/id-video-youtube.png">
                                &lt;div class="video"&gt;
                                &lt;iframe width="560" height="315" src="https://www.youtube.com/embed/<i><u><strong>...ID DANS LIEN DE LA VIDEO...</strong></u></i>"
                                title="YouTube video player" frameborder="0" allow="accelerometer; autoplay;
                                clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen&gt;&lt;/iframe&gt;
                                &lt;/div&gt;
                            </li>
                        </ul>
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
            <form class="delete-Activity" action="/bo-groupe-mo/activity/delete/{{$editActivity['id']}}"
                  method="post">
                @method('DELETE')
                @csrf
                <x-button class="ml-3 btn btn-danger" type="submit" style="color: white">{{ __('Supprimer') }}</x-button>
            </form>
        </div>
    </section>
</x-app-layout>
