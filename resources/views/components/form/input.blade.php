{{-- ラベル・入力欄・エラーメッセージの組。type や autocomplete などの属性は input に渡る --}}
@props (['name', 'label'])

<div class="flex flex-col">
    <label for="{{ $name }}" class="font-bold">{{ $label }}</label>
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ old($name) }}"
        {{ $attributes->class('w-full rounded-sm border border-gray-500 p-2') }}
    />
    @error ($name)
        <p class="text-red-500">{{ $message }}</p>
    @enderror
</div>
