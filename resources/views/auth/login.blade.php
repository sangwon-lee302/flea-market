<x-layouts.app logo-only class="w-[75%] max-w-2xl pt-30">
    <h1 class="mb-12 text-center text-4xl font-bold">ログイン</h1>

    <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf

        <div class="flex flex-col gap-8">
            <x-form.input
                name="email"
                label="メールアドレス"
                type="email"
                autocomplete="email"
            />
            <x-form.input
                name="password"
                label="パスワード"
                type="password"
                autocomplete="current-password"
            />
        </div>

        <x-button class="mt-16 w-full">ログインする</x-button>
    </form>

    <a
        href="{{ route('register') }}"
        class="mx-auto mt-8 block w-fit text-blue-500 hover:underline"
        >会員登録はこちら</a
    >
</x-layouts.app>
