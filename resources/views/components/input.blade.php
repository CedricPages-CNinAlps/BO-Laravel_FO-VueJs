@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'rounded-md shadow-md border-gray-300 focus:border-vert-300 focus:ring focus:ring-vert-200 focus:ring-opacity-50']) !!}>
