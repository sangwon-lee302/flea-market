{{-- プロフィール画像の選択欄。選んだ画像をその場でプレビューする --}}
@props (['name', 'path' => null])

<div x-data="{ selectedImageUrl: null }">
    <div class="flex items-center gap-8">
        <template x-if="selectedImageUrl">
            <img
                :src="selectedImageUrl"
                alt="選択したプロフィール画像"
                class="size-37.5 rounded-full object-cover"
            />
        </template>
        <x-avatar :path="$path" x-show="!selectedImageUrl" class="size-37.5" />

        <label
            class="cursor-pointer rounded-md border border-red-500 px-4 py-2 font-semibold text-red-500 transition-colors focus-within:outline-2 hover:border-red-400 hover:text-red-400 active:border-red-300 active:text-red-300"
        >
            画像を選択する
            {{-- 見た目はラベルをボタンにするが、キーボードで選べるよう input は sr-only で隠す --}}
            <input
                type="file"
                name="{{ $name }}"
                accept="image/jpeg,image/png"
                class="sr-only"
                @change="
                    selectedImageUrl = $event.target.files[0]
                        ? URL.createObjectURL($event.target.files[0])
                        : null
                "
            />
        </label>
    </div>
    @error ($name)
        <p class="text-red-500">{{ $message }}</p>
    @enderror
</div>
