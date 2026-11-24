{{-- D2 : bouton « Supprimer » des fiches du BO (46 vues). Attributs du <form> : class et action. --}}
@props(['button' => 'ml-3 btn btn-danger'])
<form {{ $attributes }} method="post">
    @method('DELETE')
    @csrf
    <x-button class="{{ $button }}" type="submit"
              style="color: white">{{ __('Supprimer') }}</x-button>
</form>
