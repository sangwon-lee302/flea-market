{{-- logo-only を付けると、ヘッダーにロゴだけを出す（会員登録やログインなど、認証まわりの画面用） --}}
@props (['logoOnly' => false])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ config('app.name') }}</title>
    @vite (['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header
        class="sticky top-0 z-50 flex items-center justify-between gap-8 bg-black px-8 py-4 text-white"
    >
        <a href="{{ url('/') }}" class="max-w-[30%] lg:h-9">
            <img
                src="{{ asset('images/header_logo.png') }}"
                alt="{{ config('app.name') }}"
                class="object-contain lg:h-9"
            />
        </a>

        @unless ($logoOnly)
            <nav class="flex items-center gap-4 text-sm lg:gap-6 lg:text-base">
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="cursor-pointer">ログアウト</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">ログイン</a>
                @endauth
            </nav>
        @endunless
    </header>

    <main {{ $attributes->class('mx-auto pb-30') }}>{{ $slot }}</main>
</body>
</html>
