<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface récapitulative des données du footer') }}
        </h2>
    </x-slot>

    <section class="container text-center">

        <p class="intro text-justify">Interface permettant la gestion des contenue de la table, ajouter, éditer ou
            supprimer des informations.</p>

        <a class="btn btn-success add" role="button" type="button" href="/bo-groupe-mo/footer/add">Nouveau bloc
            footer</a>

        <div class="table-manage">
            <table class="table  table-light table-striped table-hover table-sm  align-middle">
                <tr class="align-middle table-secondary text-center">
                    <th>ID</th>
                    <th>EDIT</th>
                    <th>DELETE</th>
                    <th>NOM DE L'item</th>
                    <th>Contenu</th>
                    <th>Autre contenu</th>
                    <th>Logo(s) <a class="btn btn-primary add" role="button" type="button"
                                   href="/bo-groupe-mo/footer-logo/add">+</a></th>
                    <th>Réseau(x) <a class="btn btn-primary add" role="button" type="button"
                                     href="/bo-groupe-mo/footer-network/add">+</a></th>
                </tr>

                @foreach ($footerItems as $item)
                    <tr class="align-top">
                        <td class="text-center" style="width: 60px">{{$item['id']}}</td>
                        <td style="width: 60px">
                            <a class="btn edit-footer" role="button" type="button"
                               href="/bo-groupe-mo/footer/edit/{{$item['id']}}">
                                <svg height="30" viewBox="0 -1 401.52289 401" width="30"
                                     xmlns="http://www.w3.org/2000/svg"
                                     fill="green">
                                    <path
                                        d="m370.589844 250.972656c-5.523438 0-10 4.476563-10 10v88.789063c-.019532 16.5625-13.4375 29.984375-30 30h-280.589844c-16.5625-.015625-29.980469-13.4375-30-30v-260.589844c.019531-16.558594 13.4375-29.980469 30-30h88.789062c5.523438 0 10-4.476563 10-10 0-5.519531-4.476562-10-10-10h-88.789062c-27.601562.03125-49.96875 22.398437-50 50v260.59375c.03125 27.601563 22.398438 49.96875 50 50h280.589844c27.601562-.03125 49.96875-22.398437 50-50v-88.792969c0-5.523437-4.476563-10-10-10zm0 0"/>
                                    <path
                                        d="m376.628906 13.441406c-17.574218-17.574218-46.066406-17.574218-63.640625 0l-178.40625 178.40625c-1.222656 1.222656-2.105469 2.738282-2.566406 4.402344l-23.460937 84.699219c-.964844 3.472656.015624 7.191406 2.5625 9.742187 2.550781 2.546875 6.269531 3.527344 9.742187 2.566406l84.699219-23.464843c1.664062-.460938 3.179687-1.34375 4.402344-2.566407l178.402343-178.410156c17.546875-17.585937 17.546875-46.054687 0-63.640625zm-220.257812 184.90625 146.011718-146.015625 47.089844 47.089844-146.015625 146.015625zm-9.40625 18.875 37.621094 37.625-52.039063 14.417969zm227.257812-142.546875-10.605468 10.605469-47.09375-47.09375 10.609374-10.605469c9.761719-9.761719 25.589844-9.761719 35.351563 0l11.738281 11.734375c9.746094 9.773438 9.746094 25.589844 0 35.359375zm0 0"
                                        fill="green"/>
                                </svg>
                            </a>
                        </td>
                        <td style="width: 60px">
                            <form class="delete-footer" action="/bo-groupe-mo/footer/delete/{{$item['id']}}"
                                  method="post">
                                @method('DELETE')
                                @csrf
                                <button class="btn btn-lg" type="submit">
                                    <svg id="Layer_1_1_" enable-background="new 0 0 64 64" height="30"
                                         viewBox="0 0 64 64"
                                         width="30" xmlns="http://www.w3.org/2000/svg" fill="red">
                                        <path
                                            d="m50 22h-31.042l14.749-14.749c.188-.188.293-.442.293-.707s-.105-.52-.293-.707l-2.828-2.828c-1.134-1.134-3.11-1.134-4.243 0l-2.284 2.284 1.414 1.414 2.285-2.284c.377-.378 1.036-.378 1.414 0l2.122 2.121-24.043 24.042-2.121-2.122c-.189-.188-.293-.439-.293-.707s.104-.518.293-.707l18.343-18.343-1.414-1.414-1.373 1.373-1.414-1.414c-1.171-1.171-3.074-1.17-4.243 0l-7.071 7.071c-1.17 1.17-1.17 3.073 0 4.243l1.414 1.414-5.657 5.657c-.567.567-.879 1.32-.879 2.122s.312 1.555.879 2.121l2.828 2.829c.188.186.443.291.708.291s.52-.105.707-.293l5.318-5.318 4.211 32.003c.196 1.486 1.474 2.608 2.974 2.608h22.492c1.5 0 2.778-1.122 2.975-2.609l3.455-26.261-1.983-.261-3.455 26.26c-.066.497-.492.871-.992.871h-22.492c-.5 0-.926-.374-.991-.87l-4.411-33.524 1.606-1.606h31.902l-.641 4.87 1.983.261.79-6c.038-.286-.049-.573-.239-.79-.191-.217-.465-.341-.753-.341zm-40.334-4.849c-.39-.39-.39-1.024 0-1.415l7.071-7.071c.389-.389 1.024-.39 1.415 0l1.414 1.414-8.485 8.485z"/>
                                        <path
                                            d="m29 31v22c0 1.654 1.346 3 3 3s3-1.346 3-3v-22c0-1.654-1.346-3-3-3s-3 1.346-3 3zm4 0v22c0 .551-.449 1-1 1s-1-.449-1-1v-22c0-.551.449-1 1-1s1 .449 1 1z"/>
                                        <path
                                            d="m21 31v22c0 1.654 1.346 3 3 3s3-1.346 3-3v-22c0-1.654-1.346-3-3-3s-3 1.346-3 3zm4 0v22c0 .551-.449 1-1 1s-1-.449-1-1v-22c0-.551.449-1 1-1s1 .449 1 1z"/>
                                        <path
                                            d="m37 31v22c0 1.654 1.346 3 3 3s3-1.346 3-3v-22c0-1.654-1.346-3-3-3s-3 1.346-3 3zm4 0v22c0 .551-.449 1-1 1s-1-.449-1-1v-22c0-.551.449-1 1-1s1 .449 1 1z"/>
                                        <path
                                            d="m37.243 13.03-4-1c-.391-.097-.802.049-1.042.37l-3 4c-.178.237-.242.541-.173.83.068.289.261.532.526.665l4 2c.137.069.291.105.446.105h5c.332 0 .642-.165.828-.439s.224-.624.101-.932l-2-5c-.12-.298-.375-.521-.686-.599zm-3.007 4.97-2.717-1.358 1.883-2.51 2.859.715 1.262 3.153z"/>
                                        <path
                                            d="m49.854 11.472-.959-1.919c-.202-.404-.651-.622-1.091-.533l-5 1c-.468.093-.804.503-.804.98v2c0 .082.01.163.03.243l1 4c.112.449.516.757.969.757.042 0 .083-.002.125-.008l8-1c.354-.044.657-.273.796-.602s.093-.706-.121-.991zm-5.099 4.426-.755-3.021v-1.057l3.447-.689.658 1.317c.027.054.059.105.095.153l1.966 2.622z"/>
                                        <path d="m44 2h2v2h-2z"/>
                                        <path
                                            d="m52.804 8.207 1.219 1.586c2.211-1.698 5.048-2.358 7.781-1.813l.393-1.961c-3.304-.66-6.726.138-9.393 2.188z"/>
                                        <path d="m57 12h2v2h-2z"/>
                                        <path d="m48 7h2c0-1.654 1.346-3 3-3v-2c-2.757 0-5 2.243-5 5z"/>
                                    </svg>
                                </button>
                            </form>
                        </td>
                        <td>{{$item['item']}}</td>
                        <td>{{$item['content']}}</td>
                        <td>
                            <ol>
                                <li>{{$item['champs_1']}}</li>
                                <li>{{$item['champs_2']}}</li>
                                <li>{{$item['champs_3']}}</li>
                                <li>{{$item['champs_4']}}</li>
                                <li>{{$item['champs_5']}}</li>
                                <li>{{$item['champs_6']}}</li>
                                <li>{{$item['champs_7']}}</li>
                                <li>{{$item['champs_8']}}</li>
                                <li>{{$item['champs_9']}}</li>
                                <li>{{$item['champs_10']}}</li>
                            </ol>
                        </td>
                        <td>
                            <table class="table  table-hover table-sm align-middle">
                                @foreach($footerLogosList as $logo)
                                    @if($item['id'] == $logo['footers_id'])
                                        <tr>
                                            <td style="width: 60px">
                                                <a class="btn edit-logo" role="button" type="button"
                                                   href="/bo-groupe-mo/footer-logo/edit/{{$logo['id']}}">
                                                    @svg('images/pictos/edit.svg', '')
                                                </a>
                                            </td>
                                            <td style="width: 60px">
                                                <form class="delete-logo"
                                                      action="/bo-groupe-mo/footer-logo/delete/{{$logo['id']}}"
                                                      method="post">
                                                    @method('DELETE')
                                                    @csrf
                                                    <button class="btn btn-lg" type="submit">
                                                        @svg('images/pictos/delete.svg', '')
                                                    </button>
                                                </form>
                                            </td>
                                            <td>{{$logo['id']}}</td>
                                            <td>
                                                <ul>
                                                    <ol>
                                                        <li><img src="{{$logo['srcLogo']}}" width="50px"
                                                                 class="mx-auto d-block"></li>
                                                        <li>{{ $logo['nameLogo'] }}</li>
                                                        <hr class="my-1">
                                                        <li>Description : {{ $logo['altLogo'] }}</li>
                                                        <li>Taille : {{ $logo['widthLogo'] }}px
                                                            * {{ $logo['heightLogo'] }}
                                                            px
                                                        </li>
                                                    </ol>
                                                </ul>
                                            </td>
                                            @endif
                                            @endforeach
                                        </tr>
                            </table>
                        </td>
                        <td>
                            <table class="table  table-hover table-sm align-middle">
                                @foreach($footerNetworks as $network)
                                    @if($item['id'] == $network['footers_id'])
                                        <tr>
                                            <td style="width: 60px">
                                                <a class="btn edit-logo" role="button" type="button"
                                                   href="/bo-groupe-mo/footer-network/edit/{{$network['id']}}">
                                                    @svg('images/pictos/edit.svg', '')
                                                </a>
                                            </td>
                                            <td style="width: 60px">
                                                <form class="delete-logo"
                                                      action="/bo-groupe-mo/footer-network/delete/{{$network['id']}}"
                                                      method="post">
                                                    @method('DELETE')
                                                    @csrf
                                                    <button class="btn btn-lg" type="submit">
                                                        @svg('images/pictos/delete.svg', '')
                                                    </button>
                                                </form>
                                            </td>
                                            <td>{{$network['id']}}</td>
                                            <td>
                                                <ul>
                                                    <ol>
                                                        <li><img src="{{$network['srcNetwork']}}" width="30px"
                                                                 class="mx-auto d-block"></li>
                                                        <li>{{ $network['nameNetwork']  }}</li>
                                                        <hr class="my-1">
                                                        <li>Description : {{ $network['altNetwork'] }}</li>
                                                    </ol>
                                                </ul>
                                            </td>
                                            @endif
                                            @endforeach
                                        </tr>
                            </table>
                        </td>
                    </tr>
                @endforeach
            </table>
        </div>

    </section>

</x-app-layout>
