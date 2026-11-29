<x-guest-layout>
    <x-auth-card>
        <x-slot name="logo">
            <a href="/">
                <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
            </a>
        </x-slot>

        <x-auth-validation-errors class="mb-4" :errors="$errors" />

        @if ($active)
            <h1 class="text-lg font-semibold mb-2">Double authentification activée</h1>
            @if ($obligatoire)
                <p class="mb-4 text-sm text-gray-600">Elle est imposée pour votre rôle. En cas de téléphone perdu, un super administrateur peut la réinitialiser.</p>
                <a class="text-sm text-gray-600 underline" href="{{ route('dashboard') }}">Retour au back-office</a>
            @else
                <p class="mb-4 text-sm text-gray-600">Un code de votre application vous est demandé à chaque connexion. Pour la désactiver, saisissez un code actuel.</p>
                <form method="POST" action="{{ route('deux-facteurs-desactiver') }}">
                    @csrf
                    <x-label for="code" value="Code affiché par l'application" />
                    <x-input id="code" class="block mt-1 w-full" type="text" name="code" inputmode="numeric" pattern="[0-9 ]*"
                             maxlength="7" autocomplete="one-time-code" required autofocus />
                    <div class="flex justify-between items-center mt-4">
                        <a class="text-sm text-gray-600 underline" href="{{ route('dashboard') }}">Retour</a>
                        <x-button>Désactiver</x-button>
                    </div>
                </form>
            @endif
        @else
            @vite('resources/js/qr-totp.js')
            <h1 class="text-lg font-semibold mb-2">Activer la double authentification</h1>
            <p class="mb-4 text-sm text-gray-600">
                @if ($obligatoire)
                    Votre rôle donne accès aux réglages sensibles du site : un code à usage unique vous sera demandé à chaque connexion, en plus du mot de passe.
                @else
                    Facultatif et conseillé : un code à usage unique vous sera demandé à chaque connexion, en plus du mot de passe.
                @endif
            </p>

            <ol class="text-sm text-gray-700 mb-4" style="padding-left: 1.2em; list-style: decimal">
                <li>Installez une application d'authentification sur votre téléphone (Google Authenticator, Microsoft Authenticator…).</li>
                <li>Dans l'application, ajoutez un compte et scannez ce QR code :
                    <div id="qr-totp" data-lien="{{ $lien }}" class="my-2 mx-auto" style="width: 200px; height: 200px" role="img" aria-label="QR code de configuration"></div>
                    <details class="text-gray-600">
                        <summary class="underline" style="cursor: pointer">Impossible de scanner ?</summary>
                        Choisissez « Saisir une clé de configuration » et recopiez cette clé (type : basé sur l'heure) :
                        <div class="my-2 p-2 text-center font-mono text-base" style="background: var(--fond); border-radius: 8px; letter-spacing: .08em; user-select: all">{{ $secret }}</div>
                        Sur le téléphone lui-même, <a class="underline" href="{{ $lien }}">ce lien</a> ouvre directement l'application.
                    </details>
                </li>
                <li>Saisissez le code à 6 chiffres affiché par l'application.</li>
            </ol>

            <form method="POST" action="{{ route('deux-facteurs-activer') }}">
                @csrf
                <x-label for="code" value="Code affiché par l'application" />
                <x-input id="code" class="block mt-1 w-full" type="text" name="code" inputmode="numeric" pattern="[0-9 ]*"
                         maxlength="7" autocomplete="one-time-code" required autofocus />
                <div class="flex justify-between items-center mt-4">
                    @if ($obligatoire)
                        <button form="deconnexion" class="text-sm text-gray-600 underline" type="submit">Se déconnecter</button>
                    @else
                        <a class="text-sm text-gray-600 underline" href="{{ route('dashboard') }}">Plus tard</a>
                    @endif
                    <x-button>Activer</x-button>
                </div>
            </form>
            <form id="deconnexion" method="POST" action="{{ route('logout') }}">@csrf</form>
        @endif
    </x-auth-card>
</x-guest-layout>
