<x-guest-layout>
    <x-auth-card>
        <x-slot name="logo">
            <a href="/bo-groupe-mo/dashboard">
                <x-application-logo class="w-20 h-20 fill-current text-gray-500"/>
            </a>
        </x-slot>

    @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

        <!-- Validation Errors -->
            <x-auth-validation-errors class="mb-4" :errors="$errors"/>

            <form method="POST" action="{{ route('user-register', Auth::user()->role) }}">
                @csrf
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Création d'un utilisateur
                        par {{Auth::user()->name}}</h2><br>
                </div>

                <!-- Name -->
                <div>
                    <x-label for="name" :value="__('Nom')"/>

                    <x-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required
                             autofocus/>
                </div>

                <!-- Email Address -->
                <div class="mt-4">
                    <x-label for="email" :value="__('Email')"/>

                    <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
                             required/>
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <x-label for="password" :value="__('Password')"/>

                    <x-input id="password" class="block mt-1 w-full"
                             type="password"
                             name="password"
                             required autocomplete="new-password"/>
                </div>

                <!-- Confirm Password -->
                <div class="mt-4">
                    <x-label for="password_confirmation" :value="__('Confirmer le Password')"/>

                    <x-input id="password_confirmation" class="block mt-1 w-full"
                             type="password"
                             name="password_confirmation" required/>
                </div>

                <div class="flex items-center justify-end mt-4">
                        <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('users-manage') }}">
                            {{ __('Retour gestion utilisateurs') }}
                        </a>
                    <x-button class="ml-4">
                        {{ __('Créer l\'utilisateur') }}
                    </x-button>
                </div>
            </form>
        @else
            <div class="row g-3">
                <div class="col-sm-12">
                    <a class="comeback btn btn-primary" role="button" type="button"
                       href="{{ route('dashboard') }}"
                       style="margin-bottom: 40px; color: white; display: block !important;">Retour au dashboard</a>
                </div>

                <div class="col-sm-12">
                    <h1 class="center font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à
                        cette
                        page</h1>
                </div>
            </div>

        @endif
    </x-auth-card>

</x-guest-layout>
