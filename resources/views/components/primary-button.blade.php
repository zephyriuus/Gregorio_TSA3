@props(['type' => 'submit'])

<button
    {{ $attributes->merge([
        'type' => $type,
        'class' => 'inline-flex items-center rounded-md border-2 border-gray-900 bg-gray-900 px-5 py-2.5 text-sm font-semibold uppercase tracking-wide text-white transition hover:bg-pink-600 hover:border-pink-600 focus:outline-none focus:ring-2 focus:ring-pink-400 focus:ring-offset-2'
    ]) }}
>
    {{ $slot }}
</button>