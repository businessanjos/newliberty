@props(['value'])

<label {{ $attributes->merge(['class' => 'text-white block font-medium text-sm ']) }}>
    {{ $value ?? $slot }}
</label>
