@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-semibold text-gray-900']) }}>
    {{ $value ?? $slot }}
</label>