@props(['name', 'size' => 20, 'fill' => false])
{{-- Material Symbols, rounded at weight 500 as in the app: outlined, or filled for selected states. --}}
{{ svg('gms:500-'.$name.($fill ? '-fill' : '').'-rounded', '', $attributes->merge([
    'width' => $size,
    'height' => $size,
    'fill' => 'currentColor',
    'aria-hidden' => 'true',
])->getAttributes()) }}
