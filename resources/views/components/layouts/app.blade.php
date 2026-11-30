<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ config('app.name') }}</title>
    @vite (['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="sticky top-0 z-50 flex items-center bg-black px-8 py-4">
        <a href="{{ url('/') }}" class="max-w-[30%] lg:h-9">
            <img
                src="{{ asset('images/header_logo.png') }}"
                alt="{{ config('app.name') }}"
                class="object-contain lg:h-9"
            />
        </a>
    </header>

    <main {{ $attributes->class('mx-auto pb-30') }}>{{ $slot }}</main>
</body>
</html>
