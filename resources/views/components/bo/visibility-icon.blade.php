{{-- D2 : pictogramme en ligne / hors ligne, pour les rôles qui ne peuvent pas publier --}}
@props(['on'])
@if($on)
    <p>
        @svg('images/pictos/editWith.svg', '')
    </p>
@else
    <p>
        @svg('images/pictos/unpublied.svg', '')
    </p>
@endif
