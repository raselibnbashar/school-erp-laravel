@props(['value'])

<label {{ $attributes->merge(['class' => 'font-medium text-xs text-gray-700']) }}>
    {{ $value ?? $slot }}
</label>
