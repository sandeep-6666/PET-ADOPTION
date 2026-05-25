@props([
    // Default active tab key: dogs|cats|birds|rabbits
    'default' => 'dogs',
])

<div
    x-data="{ active: '{{ $default }}' }"
    {{ $attributes->merge(['class' => 'space-y-6']) }}
>
    <div class="flex flex-wrap items-center gap-2">
        <button type="button"
            class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-semibold transition"
            :class="active === 'dogs' ? 'border-orange-200 bg-orange-100 text-orange-700' : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:text-slate-900'"
            @click="active = 'dogs'">
            <span aria-hidden="true">🐶</span> Dogs
        </button>

        <button type="button"
            class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-semibold transition"
            :class="active === 'cats' ? 'border-orange-200 bg-orange-100 text-orange-700' : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:text-slate-900'"
            @click="active = 'cats'">
            <span aria-hidden="true">🐱</span> Cats
        </button>

        <button type="button"
            class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-semibold transition"
            :class="active === 'birds' ? 'border-orange-200 bg-orange-100 text-orange-700' : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:text-slate-900'"
            @click="active = 'birds'">
            <span aria-hidden="true">🐦</span> Birds
        </button>

        <button type="button"
            class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-semibold transition"
            :class="active === 'rabbits' ? 'border-orange-200 bg-orange-100 text-orange-700' : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:text-slate-900'"
            @click="active = 'rabbits'">
            <span aria-hidden="true">🐰</span> Rabbits
        </button>
    </div>

    <div>
        {{ $slot }}
    </div>
</div>
