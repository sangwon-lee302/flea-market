{{-- プロフィール画像。未設定ならグレーの円を出す。大きさは class で指定する --}}
@props (['path' => null])

@if ($path)
    <img
        src="{{ Storage::disk('public')->url($path) }}"
        alt="プロフィール画像"
        {{ $attributes->class('rounded-full object-cover') }}
    />
@else
    <div
        role="img"
        aria-label="プロフィール画像（未設定）"
        {{ $attributes->class('rounded-full bg-gray-300') }}
    ></div>
@endif
