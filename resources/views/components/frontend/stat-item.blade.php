@props([
    'icon' => '🐾',
    'value',
    'label',
])

<div class="text-center">
    <div class="mx-auto mb-2 flex h-11 w-11 items-center justify-center rounded-full bg-orange-100 text-xl">
        {{ $icon }}
    </div>
    <p class="text-3xl font-extrabold tracking-tight text-slate-900">{{ $value }}</p>
    <p class="mt-1 text-sm text-slate-600">{{ $label }}</p>
</div>
