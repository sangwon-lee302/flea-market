{{-- ラベル・入力欄・エラーメッセージの組。type や autocomplete などの属性は input に渡る --}}
{{-- value は初期値。入力エラーで戻ってきたときは、直前の入力を優先する --}}
@props (['name', 'label', 'value' => null])

<div class="flex flex-col">
    <label for="{{ $name }}" class="font-bold">{{ $label }}</label>
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        {{ $attributes->class('w-full rounded-sm border border-gray-500 p-2') }}
    />
    @error ($name)
        <p class="text-red-500">{{ $message }}</p>
    @enderror
</div>
