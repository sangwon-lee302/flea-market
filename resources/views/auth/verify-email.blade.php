<x-layouts.app
    logo-only
    class="flex w-[75%] max-w-3xl flex-col items-center pt-40"
>
    {{-- 単語の途中で改行しないよう、文節の切れ目で折り返す（未対応のブラウザでは文字単位で折り返す） --}}
    <p class="text-center text-2xl font-bold [word-break:auto-phrase]">登録していただいたメールアドレスに認証メールを送付しました。<br />
    メール認証を完了してください。</p>

    {{-- 開発環境では認証メールが Mailpit に届くので、その受信箱を開く --}}
    <a
        href="http://localhost:8025"
        target="_blank"
        rel="noopener noreferrer"
        class="mt-12 rounded-md border bg-gray-300 px-6 py-4 font-bold"
        >認証はこちらから</a
    >

    <form method="POST" action="{{ route('verification.send') }}" class="mt-8">
        @csrf
        <button class="cursor-pointer text-blue-500 hover:underline">
            認証メールを再送する
        </button>
    </form>

    @if (session('status') === 'verification-link-sent')
        <x-toast>認証メールを再送信しました</x-toast>
    @endif
</x-layouts.app>
