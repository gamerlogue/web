@props(['locale', 'size' => 20])
{{-- Circle flags, the set the Vue app shows through vue-circle-flags. --}}
{{ svg('flag-circle-country-'.['it' => 'it', 'en' => 'gb'][$locale], 'flag', $attributes->merge([
    'width' => $size,
    'height' => $size,
    'aria-hidden' => 'true',
])->getAttributes()) }}
