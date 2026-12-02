{{-- 画面上部に浮かび、数秒後に自動で消えるお知らせ --}}
<div
    x-data="{ shown: false }"
    x-init="
        $nextTick(() => (shown = true));
        setTimeout(() => (shown = false), 3000);
    "
    x-show="shown"
    x-cloak
    x-transition.duration.300ms
    role="status"
    {{ $attributes->class('fixed top-24 left-1/2 z-50 -translate-x-1/2 rounded-full border border-green-300 bg-green-100 px-6 py-2 text-green-800 shadow-md') }}
>
    {{ $slot }}
</div>
