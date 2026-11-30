<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="robots" content="noindex">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Backoffice Groupe MO') }}</title>
    <link rel="icon" href="{{ URL::asset('Cedevium_CS_Logotype.ico') }}" type="image/x-icon"/>

    {{-- jQuery en script classique (bloquant) : les scripts en ligne des vues l'appellent dès le chargement, avant les modules de Vite. Même version que yarn.lock. --}}
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"
            integrity="sha384-UG8ao2jwOWB7/oDdObZc6ItJmwUkR/PfMyt9Qs5AwX7PsnYn1CRKCTWyncPTWvaS"
            crossorigin="anonymous"></script>
    @vite(['resources/css/app.css', 'resources/js/backoffice.js'])
    <style id="reglages-design">{!! \App\Support\Design::css() !!}</style>
</head>
@php
    // Refonte-BO (B0) : menu latéral tiré de la matrice des droits (config/bo.php, App\Support\Droits).
    $menu = \App\Support\Droits::menu(Auth::user());
    $preprod = config('app.name') === 'Preprod Groupe MO';
    $roles = array_flip(config('groupemo.roles'));
    $nomsRoles = ['super' => 'Super administrateur', 'admin' => 'Administrateur', 'editor' => 'Éditeur', 'commerce' => 'Commercial', 'reader' => 'Lecture seule', 'rh' => 'Ressources humaines'];
    $estAdmin = in_array($roles[Auth::user()->role] ?? null, ['super', 'admin'], true);
@endphp
<body class="bo">
<x-bo.icones/>
<a class="bo-evitement" href="#contenu">Aller au contenu</a>
<div class="bo-app">
    <nav class="bo-lateral" id="bo-lateral" aria-label="Menu du back-office">
        <a class="bo-logo" href="{{ route('dashboard') }}">
            <img src="/assets/logos/Groupe_MO-fond-sombre.svg" alt="" width="36" height="36">
            <span>Back-office<br><small>Groupe MO</small></span>
        </a>
        @if ($preprod)
            <div class="bo-preprod">Préproduction</div>
        @endif
        @foreach ($menu as $groupe => $entrees)
            @if ($groupe !== '')
                <div class="bo-groupe">{{ $groupe }}</div>
            @endif
            @foreach ($entrees as $entree)
                @php($actif = request()->segment(2) === $entree['module'] || request()->segment(2) === $entree['module'] . '-logo' || request()->segment(2) === $entree['module'] . '-network')
                <a href="{{ route($entree['route']) }}" @class(['actif' => $actif]) @if ($actif) aria-current="page" @endif>
                    <svg class="bo-ico" aria-hidden="true"><use href="#i-{{ $entree['icone'] }}"/></svg>{{ $entree['libelle'] }}
                </a>
            @endforeach
        @endforeach
    </nav>

    <div class="bo-principal">
        <header class="bo-haut">
            <button class="bo-burger" type="button" aria-controls="bo-lateral" aria-expanded="false"
                    onclick="const n = document.body.classList.toggle('bo-menu-ouvert'); this.setAttribute('aria-expanded', n)">
                <svg class="bo-ico" aria-hidden="true"><use href="#i-liste"/></svg><span class="visually-hidden">Menu</span>
            </button>
            <a class="bo-voir" href="{{ url('/') }}" target="_blank" rel="noopener">Voir le site ↗</a>
            @if ($estAdmin)
                @foreach (config('bo.liens.' . ($preprod ? 'preprod' : 'production')) as $libelle => $url)
                    <a class="bo-lien" href="{{ $url }}" target="_blank" rel="noopener">{{ $libelle }}</a>
                @endforeach
            @endif
            <div class="dropdown bo-compte">
                <button class="dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="bo-avatar">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 2)) }}</span>
                    <span class="bo-compte__nom">{{ Auth::user()->name }}<small>{{ $nomsRoles[$roles[Auth::user()->role] ?? ''] ?? Auth::user()->role }}</small></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('edit-my-information', Auth::user()->id) }}">Mes informations</a></li>
                    <li><a class="dropdown-item" href="{{ route('changePassword') }}">Mot de passe</a></li>
                    <li><a class="dropdown-item" href="{{ route('deux-facteurs-activer') }}">Double authentification{{ Auth::user()->totp_active_le ? ' (activée)' : '' }}</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item" type="submit">Se déconnecter</button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        <main id="contenu" class="bo-contenu">
            @isset($header)
                <div class="bo-titre">{{ $header }}</div>
            @endisset

            @if (session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif
            {{-- B4 : erreurs de validation du BO (les pages d'images ont déjà leur propre bloc) --}}
            @if ($errors->any() && ! request()->routeIs('pictures.*'))
                <div class="alert alert-danger" role="alert">
                    <strong>L'enregistrement n'a pas été fait :</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="text-center">
                {{ $slot }}
            </section>
        </main>
    </div>
</div>
{{-- Nom de l'auteur des commentaires TinyMCE : lu par public/js/editor.js (#user), qui plante sans lui. --}}
<p id="user" hidden>{{ Auth::user()->name }}</p>
{{-- F2 : TinyMCE servi par le site (copié par vite.config.mjs depuis node_modules), plus par un CDN --}}
<script src="{{ asset('build/vendor/tinymce/tinymce.min.js') }}"></script>
<link rel="stylesheet" href="{{ asset('build/vendor/tinymce/skins/ui/oxide/content.min.css') }}">
<script src="/js/editor.js"></script>
</body>
</html>
