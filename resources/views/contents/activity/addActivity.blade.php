<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter une nouvelle activité') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

        <a class="comeback btn btn-primary ml-3" role="button" type="button" href="/bo-groupe-mo/activity/manage"
           style="margin-bottom: 40px">Retour à la synthèse</a>

        <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Nouvelle activity</h1>

        <form class="newActivity" method="POST" action="{{ route('added-activity') }}">
            @csrf
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Informations générales
                </h2>
                <div class="row g-3">
                    <div class="col-sm-12">
                        <x-label for="name" class="form-label">Nom de l'activité</x-label>
                        <x-input type="text" class="form-control" name="name" placeholder="Nom de l'activité" required></x-input>
                    </div>

                    <div class="col-sm-9">
                        <x-label for="description" class="form-label">Description
                        </x-label>
                        <textarea type="text" class="form-control" name="description" placeholder="Description"
                                 required style="height: 350px"></textarea>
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

                <p class="validation"><strong>Pour confirmer la nouvelle activité, cliquez sur "Ajouter".</strong></p>
                <x-button class="ml-3 btn-success" style="color: white">
                    {{ __('Ajouter') }}
                </x-button>
            </div>
        </form>

    </section>

</x-app-layout>
