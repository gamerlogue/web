@props(['locale', 'size' => 20])
@php
    $language = strtolower((string) strtok((string) $locale, '_-'));
    $country = ['it' => 'it', 'en' => 'gb'][$language] ?? 'gb';
@endphp
{{-- Circle flags, the set the Vue app shows through vue-circle-flags. --}}
{{ svg('flag-circle-country-'.$country, 'flag', $attributes->merge([
    'width' => $size,
    'height' => $size,
    'aria-hidden' => 'true',
])->getAttributes()) }}
