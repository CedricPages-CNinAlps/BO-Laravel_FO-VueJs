<x-guest-layout>
    <x-auth-card>
        <x-slot name="logo">
            <a href="/">
                <x-application-logo class="w-20 h-20 fill-current text-gray-500"/>
            </a>
        </x-slot>

        <div class="panel-heading flex items-center justify-center mt-4">Modification du password</div>

        <div class="panel-body mt-4">
            @if (session('error'))
                <div style="color: red; font-weight: bold; background-color: var(--orange-pale)">
                    {{ session('error') }}
                </div>
            @endif
            @if (session('success'))
                <div style="color: green; font-weight: bold; background-color: var(--vert-pale)">
                    {{ session('success') }}
                </div>
            @endif
        </div>

        <form method="POST" action="{{ route('changePassword') }}">
            @csrf

            <div class="block mt-4{{ $errors->has('current-password') ? ' has-error' : '' }}">
                <x-label for="new-password">Password actuel</x-label>

                <div class="col-md-12">
                    <x-input id="current-password" type="password" class="block mt-1 w-full" name="current-password"
                           required autocomplete="current-password" />

                    @if ($errors->has('current-password'))
                        <span class="help-block">
                                        <strong>{{ $errors->first('current-password') }}</strong>
                                    </span>
                    @endif
                </div>
            </div>

            <div class="block mt-4{{ $errors->has('new-password') ? ' has-error' : '' }}">
                <x-label for="new-password">Nouveau Password</x-label>

                <div class="col-md-12">
                    <x-input id="new-password" type="password" class="block mt-1 w-full" name="new-password" required
                          autocomplete="new-password" />

                    @if ($errors->has('new-password'))
                        <span class="help-block">
                                        <strong>{{ $errors->first('new-password') }}</strong>
                                    </span>
                    @endif
                </div>
            </div>

            <div class="block mt-4">
                <x-label for="new-password-confirm">Confirmer nouveau Password</x-label>

                <div class="col-md-12">
                    <x-input id="new-password-confirm" type="password" class="block mt-1 w-full"
                           name="new-password_confirmation" required />
                </div>
            </div>

            <div class="flex items-center justify-end mt-4">
                @if (Route::has('dashboard'))
                    <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('dashboard') }}">
                        {{ __('Retour au dashboard') }}
                    </a>
                @endif
                    <x-button class="ml-3">
                        {{ __('Changer le Password') }}
                    </x-button>
            </div>

        </form>


    </x-auth-card>
</x-guest-layout>
