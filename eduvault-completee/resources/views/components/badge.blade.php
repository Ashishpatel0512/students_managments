@props([
    'color' => 'blue',  // blue | green | amber | red | gray | teal
])

<span {{ $attributes->merge(['class' => 'badge badge-' . $color]) }}>
    {{ $slot }}
</span>
