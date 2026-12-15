@props([
    'src',
    'caption' => '',
    'group' => null,
    'size' => 40,
])

<img src="{{ $src }}"
     alt="{{ $caption }}"
     width="{{ $size }}" height="{{ $size }}"
     data-image-preview
     data-caption="{{ $caption }}"
     @if ($group) data-preview-group="{{ $group }}" @endif
     {{ $attributes->merge(['class' => 'rounded border', 'style' => 'object-fit:contain;background:#f8f8f8;cursor:zoom-in']) }}>