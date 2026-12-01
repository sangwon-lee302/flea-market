<x-layouts.app logo-only class="w-[75%] max-w-2xl pt-30">
    <h1 class="mb-12 text-center text-4xl font-bold">会員登録</h1>

    <form method="POST" action="{{ route('register') }}" novalidate>
        @csrf

        <div class="flex flex-col gap-8">
            <x-form.input
                name="name"
                label="ユーザー名"
                autocomplete="nickname"
            />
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
                autocomplete="new-password"
            />
            <x-form.input
                name="password_confirmation"
                label="確認用パスワード"
                type="password"
                autocomplete="new-password"
            />
        </div>

        <x-button class="mt-16 w-full">登録する</x-button>
    </form>

    <a
        href="{{ route('login') }}"
        class="mx-auto mt-8 block w-fit text-blue-500 hover:underline"
        >ログインはこちら</a
    >
</x-layouts.app>
