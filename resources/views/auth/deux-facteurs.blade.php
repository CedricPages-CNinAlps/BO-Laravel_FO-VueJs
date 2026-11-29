<x-guest-layout>
    <x-auth-card>
        <x-slot name="logo">
            <a href="/">
                <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
            </a>
        </x-slot>

        <div class="mb-4 text-sm text-gray-600">
            Saisissez le code à 6 chiffres affiché par votre application d'authentification (Google Authenticator, Microsoft Authenticator…).
        </div>

        <x-auth-validation-errors class="mb-4" :errors="$errors" />

        <form method="POST" action="{{ route('deux-facteurs') }}">
            @csrf
            <x-label for="code" value="Code" />
            <x-input id="code" class="block mt-1 w-full" type="text" name="code" inputmode="numeric" pattern="[0-9 ]*"
                     maxlength="7" autocomplete="one-time-code" required autofocus />
            <div class="flex justify-between items-center mt-4">
                <button form="deconnexion" class="text-sm text-gray-600 underline" type="submit">Se déconnecter</button>
                <x-button>Valider</x-button>
            </div>
        </form>
        <form id="deconnexion" method="POST" action="{{ route('logout') }}">@csrf</form>
        <p class="mt-4 text-xs text-gray-500">Téléphone perdu ? Un super administrateur peut réinitialiser votre double authentification (Comptes &gt; Utilisateurs).</p>
    </x-auth-card>
</x-guest-layout>
