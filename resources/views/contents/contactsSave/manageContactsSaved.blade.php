<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
{{--            {{ __('Interface récapitulative des données des contacts utilisateurs') }}--}}
        </h2>
    </x-slot>

    <section class="text-center boGroupe">
        @if(Auth::user()->role !== env('USER_READER') && Auth::user()->role !== env('USER_EDITOR'))

            <p class="intro text-justify">Interface permettant la gestion des contacts reçu via le formulaire web.</p>
            <br>

            <div class="table-manage">

                {{ Form::open(['method' => 'get', 'id' => 'formSearch']) }}
                {{ Form::close() }}

                {{ Form::text('queryCompany', (isset($query) && isset($query['queryCompany']) ? $query['queryCompany'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Société' ]) }}
                {{ Form::text('queryName', (isset($query) && isset($query['queryName']) ? $query['queryName'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Prénom ou Nom' ]) }}
                {{ Form::text('queryMail', (isset($query) && isset($query['queryMail']) ? $query['queryMail'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Mail' ]) }}
                {{ Form::text('queryDestinataire', (isset($query) && isset($query['queryDestinataire']) ? $query['queryDestinataire'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Destinataire' ]) }}
                {{ Form::text('queryObjet', (isset($query) && isset($query['queryObjet']) ? $query['queryObjet'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Objet' ]) }}
                {{ Form::text('queryMessage', (isset($query) && isset($query['queryMessage']) ? $query['queryMessage'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Message' ]) }}

                {{ Form::button('<span data-feather="search">@svg('images/pictos/search.svg', '')</span>', ['form' => 'formSearch', 'type' => 'submit', 'class' => 'btn btn-outline-primary btn-sm me-1']) }}

                <a href="{{ route('archives-manage') }}" class="btn btn-outline-secondary btn-sm">
                    <span data-feather="x">@svg('images/pictos/cancel.svg', '')</span>
                </a>

                @if(Auth::user()->role !== env('USER_RH'))
                    <h4 class="py-3">Nombre total de contenus de page : {{ $countArchive }}</h4>
                @else
                    <h4 class="py-3">Nombre total de contenus de page : {{ $countRHArchive }}</h4>
                @endif

                <table class="table table-light table-striped table-bordered table-hover table-sm align-middle">
                    <tr class="align-middle table-secondary text-center">
                        <th>ID</th>
                        <th>Lire</th>
                        @if(Auth::user()->role !== env('USER_READER') && Auth::user()->role !== env('USER_EDITOR') && Auth::user()->role !== env('USER_COMMERCE') && Auth::user()->role !== env('USER_RH'))
                            <th>DELETE</th>
                        @endif
                        <th>PJ</th>
                        <th>Société</th>
                        <th>Genre</th>
                        <th>Prénom</th>
                        <th>NOM</th>
                        <th>email</th>
                        <th>téléphone</th>
                        <th>date</th>
                        <th>Destinataire</th>
                        <th>Service</th>
                        <th>Objet</th>
                        <th>Message</th>
                    </tr>

                    @if(Auth::user()->role !== env('USER_RH'))
                        @foreach ($archives as $contact)
                            @if(Auth::user()->role !== env('USER_RH'))
                                <tr>
                                    <td class="text-center" style="width: 60px">{{$contact['id']}}</td>
                                    <td style="width: 60px">
                                        <a class="btn show-archive" role="button" type="button"
                                           href="/bo-groupe-mo/contactsaved/show/{{$contact['id']}}">
                                            @svg('images/pictos/eye.svg', '')
                                        </a>
                                    </td>
                                    @if( Auth::user()->role === env('USER_ADMIN') || Auth::user()->role === env('USER_SUPER'))
                                        <td style="width: 60px">

                                            <form class="delete-activity"
                                                  action="/bo-groupe-mo/contactsaved/delete/{{$contact['id']}}"
                                                  method="post">
                                                @method('DELETE')
                                                @csrf
                                                <button class="btn btn-lg" type="submit">
                                                    @svg('images/pictos/delete.svg', '')
                                                </button>
                                            </form>
                                        </td>
                                    @endif
                                    <td>
                                        @if ($contact['filename'] !== null)
                                            <a class="btn show-archive" role="button" type="button"
                                               title="{{str_replace(env('APP_URL').'/uploads/filereceived/', '', $contact['filename'])}}"
                                               href="{{$contact['filename']}}" target="_blank">
                                                @svg('images/pictos/PDF.svg', '')
                                            </a>
                                        @else
                                            <p class="btn show-archive" title="Pas de fichier" style="cursor: not-allowed;">
                                                @svg('images/pictos/none_file.svg', '')
                                            </p>
                                        @endif
                                    </td>
                                    <td>{{$contact['company']}}</td>
                                    <td>{{$contact['gender']}}</td>
                                    <td>{{$contact['firstname']}}</td>
                                    <td>{{$contact['lastname']}}</td>
                                    <td><a href="mailto:{{ $contact['email'] }}">{{$contact['email']}}</a></td>
                                    <td><a href="tel:{{ $contact['mobilePhone'] }}">{{ $contact['mobilePhone'] }}</a></td>
                                    <td>{{$contact['created_at']}}</td>
                                    <td>{{$contact['agences']}}</td>
                                    <td>{{$contact['service']}}</td>
                                    <td>@if($contact['affirmation'] !== null)
                                            {{ str_limit(strip_tags($contact['affirmation']), 20) }}
                                            @if (strlen(strip_tags($contact['affirmation'])) > 20)
                                                <br><a href="/bo-groupe-mo/contactsaved/show/{{$contact['id']}}"
                                                       class="btn btn-link btn-sm">Voir plus</a>
                                            @endif
                                        @else
                                            {{ str_limit(strip_tags($contact['subject']), 20) }}
                                            @if (strlen(strip_tags($contact['subject'])) > 20)
                                                <br><a href="/bo-groupe-mo/contactsaved/show/{{$contact['id']}}"
                                                       class="btn btn-link btn-sm">Voir plus</a>
                                            @endif
                                        @endif
                                    </td>
                                    <td>{{ str_limit(strip_tags($contact['message']), 1) }}
                                        @if (strlen(strip_tags($contact['message'])) > 0)
                                            <br><a href="/bo-groupe-mo/contactsaved/show/{{$contact['id']}}"
                                                   class="btn btn-link btn-sm">Voir plus</a>
                                        @endif
                                    </td>
                                </tr>
                            @else
                                @if($contact['service'] === 'Recrutement')
                                    <tr>
                                        <td class="text-center" style="width: 60px">{{$contact['id']}}</td>
                                        <td style="width: 60px">
                                            <a class="btn show-archive" role="button" type="button"
                                               href="/bo-groupe-mo/contactsaved/show/{{$contact['id']}}">
                                                @svg('images/pictos/eye.svg', '')
                                            </a>
                                        </td>
                                        @if( Auth::user()->role === env('USER_ADMIN') || Auth::user()->role === env('USER_SUPER'))
                                            <td style="width: 60px">

                                                <form class="delete-activity"
                                                      action="/bo-groupe-mo/contactsaved/delete/{{$contact['id']}}"
                                                      method="post">
                                                    @method('DELETE')
                                                    @csrf
                                                    <button class="btn btn-lg" type="submit">
                                                        @svg('images/pictos/delete.svg', '')
                                                    </button>
                                                </form>
                                            </td>
                                        @endif
                                        <td>
                                            @if ($contact['filename'] !== null)
                                                <a class="btn show-archive" role="button" type="button"
                                                   href="{{$contact['filename']}}" target="_blank">
                                                    @svg('images/pictos/PDF.svg', '')
                                                </a>
                                            @endif
                                        </td>
                                        <td>{{$contact['company']}}</td>
                                        <td>{{$contact['gender']}}</td>
                                        <td>{{$contact['firstname']}}</td>
                                        <td>{{$contact['lastname']}}</td>
                                        <td><a href="mailto:{{ $contact['email'] }}">{{$contact['email']}}</a></td>
                                        <td><a href="tel:{{ $contact['mobilePhone'] }}">{{ $contact['mobilePhone'] }}</a></td>
                                        <td>{{$contact['created_at']}}</td>
                                        <td>{{$contact['agences']}}</td>
                                        <td>{{$contact['service']}}</td>
                                        <td>@if($contact['affirmation'] !== null)
                                                {{ str_limit(strip_tags($contact['affirmation']), 20) }}
                                                @if (strlen(strip_tags($contact['affirmation'])) > 20)
                                                    <br><a href="/bo-groupe-mo/contactsaved/show/{{$contact['id']}}"
                                                           class="btn btn-link btn-sm">Voir plus</a>
                                                @endif
                                            @else
                                                {{ str_limit(strip_tags($contact['subject']), 20) }}
                                                @if (strlen(strip_tags($contact['subject'])) > 20)
                                                    <br><a href="/bo-groupe-mo/contactsaved/show/{{$contact['id']}}"
                                                           class="btn btn-link btn-sm">Voir plus</a>
                                                @endif
                                            @endif
                                        </td>
                                        <td>{{ str_limit(strip_tags($contact['message']), 1) }}
                                            @if (strlen(strip_tags($contact['message'])) > 0)
                                                <br><a href="/bo-groupe-mo/contactsaved/show/{{$contact['id']}}"
                                                       class="btn btn-link btn-sm">Voir plus</a>
                                            @endif
                                        </td>
                                    </tr>
                                @endif
                            @endif
                        @endforeach
                    @else
                        @foreach ($RHArchives as $contact)
                            @if(Auth::user()->role === env('USER_RH'))
                                <tr>
                                    <td class="text-center" style="width: 60px">{{$contact['id']}}</td>
                                    <td style="width: 60px">
                                        <a class="btn show-archive" role="button" type="button"
                                           href="/bo-groupe-mo/contactsaved/show/{{$contact['id']}}">
                                            @svg('images/pictos/eye.svg', '')
                                        </a>
                                    </td>
                                    @if( Auth::user()->role === env('USER_ADMIN') || Auth::user()->role === env('USER_SUPER'))
                                        <td style="width: 60px">

                                            <form class="delete-activity"
                                                  action="/bo-groupe-mo/contactsaved/delete/{{$contact['id']}}"
                                                  method="post">
                                                @method('DELETE')
                                                @csrf
                                                <button class="btn btn-lg" type="submit">
                                                    @svg('images/pictos/delete.svg', '')
                                                </button>
                                            </form>
                                        </td>
                                    @endif
                                    <td>
                                        @if ($contact['filename'] !== null)
                                            <a class="btn show-archive" role="button" type="button"
                                               title="{{str_replace(env('APP_URL').'/uploads/filereceived/', '', $contact['filename'])}}"
                                               href="{{$contact['filename']}}" target="_blank">
                                                @svg('images/pictos/PDF.svg', '')
                                            </a>
                                        @else
                                            <p class="btn show-archive" title="Pas de fichier" style="cursor: not-allowed;">
                                                @svg('images/pictos/none_file.svg', '')
                                            </p>
                                        @endif
                                    </td>
                                    <td>{{$contact['company']}}</td>
                                    <td>{{$contact['gender']}}</td>
                                    <td>{{$contact['firstname']}}</td>
                                    <td>{{$contact['lastname']}}</td>
                                    <td>{{$contact['email']}}</td>
                                    <td>{{$contact['mobilePhone']}}</td>
                                    <td>{{$contact['created_at']}}</td>
                                    <td>{{$contact['agences']}}</td>
                                    <td>{{$contact['service']}}</td>
                                    <td>@if($contact['affirmation'] !== null)
                                            {{ str_limit(strip_tags($contact['affirmation']), 20) }}
                                            @if (strlen(strip_tags($contact['affirmation'])) > 20)
                                                <br><a href="/bo-groupe-mo/contactsaved/show/{{$contact['id']}}"
                                                       class="btn btn-link btn-sm">Voir plus</a>
                                            @endif
                                        @else
                                            {{ str_limit(strip_tags($contact['subject']), 20) }}
                                            @if (strlen(strip_tags($contact['subject'])) > 20)
                                                <br><a href="/bo-groupe-mo/contactsaved/show/{{$contact['id']}}"
                                                       class="btn btn-link btn-sm">Voir plus</a>
                                            @endif
                                        @endif
                                    </td>
                                    <td>{{ str_limit(strip_tags($contact['message']), 1) }}
                                        @if (strlen(strip_tags($contact['message'])) > 0)
                                            <br><a href="/bo-groupe-mo/contactsaved/show/{{$contact['id']}}"
                                                   class="btn btn-link btn-sm">Voir plus</a>
                                        @endif
                                    </td>
                                </tr>
                            @else
                                @if($contact['service'] === 'Recrutement')
                                    <tr>
                                        <td class="text-center" style="width: 60px">{{$contact['id']}}</td>
                                        <td style="width: 60px">
                                            <a class="btn show-archive" role="button" type="button"
                                               href="/bo-groupe-mo/contactsaved/show/{{$contact['id']}}">
                                                @svg('images/pictos/eye.svg', '')
                                            </a>
                                        </td>
                                        @if( Auth::user()->role === env('USER_ADMIN') || Auth::user()->role === env('USER_SUPER'))
                                            <td style="width: 60px">

                                                <form class="delete-activity"
                                                      action="/bo-groupe-mo/contactsaved/delete/{{$contact['id']}}"
                                                      method="post">
                                                    @method('DELETE')
                                                    @csrf
                                                    <button class="btn btn-lg" type="submit">
                                                        @svg('images/pictos/delete.svg', '')
                                                    </button>
                                                </form>
                                            </td>
                                        @endif
                                        <td>
                                            @if ($contact['filename'] !== null)
                                                <a class="btn show-archive" role="button" type="button"
                                                   title="{{str_replace(env('APP_URL').'/uploads/filereceived/', '', $contact['filename'])}}"
                                                   href="{{$contact['filename']}}" target="_blank">
                                                    @svg('images/pictos/PDF.svg', '')
                                                </a>
                                            @else
                                                <p class="show-archive" title="Pas de fichier">
                                                    @svg('images/pictos/none_file.svg', '')
                                                </p>
                                            @endif
                                        </td>
                                        <td>{{$contact['company']}}</td>
                                        <td>{{$contact['gender']}}</td>
                                        <td>{{$contact['firstname']}}</td>
                                        <td>{{$contact['lastname']}}</td>
                                        <td>{{$contact['email']}}</td>
                                        <td>{{$contact['mobilePhone']}}</td>
                                        <td>{{$contact['created_at']}}</td>
                                        <td>{{$contact['agences']}}</td>
                                        <td>{{$contact['service']}}</td>
                                        <td>@if($contact['affirmation'] !== null)
                                                {{ str_limit(strip_tags($contact['affirmation']), 20) }}
                                                @if (strlen(strip_tags($contact['affirmation'])) > 20)
                                                    <br><a href="/bo-groupe-mo/contactsaved/show/{{$contact['id']}}"
                                                           class="btn btn-link btn-sm">Voir plus</a>
                                                @endif
                                            @else
                                                {{ str_limit(strip_tags($contact['subject']), 20) }}
                                                @if (strlen(strip_tags($contact['subject'])) > 20)
                                                    <br><a href="/bo-groupe-mo/contactsaved/show/{{$contact['id']}}"
                                                           class="btn btn-link btn-sm">Voir plus</a>
                                                @endif
                                            @endif
                                        </td>
                                        <td>{{ str_limit(strip_tags($contact['message']), 1) }}
                                            @if (strlen(strip_tags($contact['message'])) > 0)
                                                <br><a href="/bo-groupe-mo/contactsaved/show/{{$contact['id']}}"
                                                       class="btn btn-link btn-sm">Voir plus</a>
                                            @endif
                                        </td>
                                    </tr>
                                @endif
                            @endif
                        @endforeach
                    @endif
                </table>

                @if(Auth::user()->role !== env('USER_RH'))
                    @if(!empty($query))
                        {!!$archives->appends($query)->links()!!}
                    @else
                        {!!$archives->links()!!}
                    @endif
                @else
                    @if(!empty($query))
                        {!!$RHArchives->appends($query)->links()!!}
                    @else
                        {!! $RHArchives->links() !!}
                    @endif
                @endif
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
