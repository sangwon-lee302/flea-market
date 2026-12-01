<x-layouts.app class="w-[75%] max-w-2xl pt-30">
    <h1 class="mb-12 text-center text-4xl font-bold">プロフィール設定</h1>

    <form
        method="POST"
        action="{{ route('profile.update') }}"
        enctype="multipart/form-data"
        novalidate
    >
        @csrf
        @method ('PATCH')

        <div class="flex flex-col gap-8">
            <x-form.avatar-input name="avatar" :path="$user->avatar" />
            <x-form.input
                name="name"
                label="ユーザー名"
                :value="$user->name"
                autocomplete="nickname"
            />
            <x-form.input
                name="postal_code"
                label="郵便番号"
                :value="$user->postal_code"
                autocomplete="postal-code"
            />
            <x-form.input name="address" label="住所" :value="$user->address" />
            <x-form.input
                name="building"
                label="建物名"
                :value="$user->building"
            />
        </div>

        <x-button class="mt-16 w-full">更新する</x-button>
    </form>
</x-layouts.app>
