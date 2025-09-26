@props(['url', 'class' => ''])

@php
    $url = isset($url) ? $url : null;
    $src = Str::startsWith($url, ['http://', 'https://'])
        ? $url
        : Vite::asset('resources/images/' . $url);
@endphp

<img src="{{ $src }}" alt="{{ basename($src) }}" {{ $attributes->merge(['class' => $class]) }} />
