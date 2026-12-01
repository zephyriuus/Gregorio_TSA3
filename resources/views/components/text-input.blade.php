@props(['disabled' => false])

<input
    {{ $disabled ? 'disabled' : '' }}
    {!! $attributes->merge([
        'class' => 'block w-full rounded-md border-2 border-gray-300 bg-white px-4 py-3 text-gray-900 shadow-sm focus:border-pink-500 focus:ring-pink-500'
    ]) !!}
>