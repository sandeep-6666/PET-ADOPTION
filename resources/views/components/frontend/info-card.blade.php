@props([
    'title',
    'icon' => '🐾',
    'description',
])

<article class="card-premium rounded-2xl p-6">
    <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-orange-100 text-2xl">
        {{ $icon }}
    </div>
    <h3 class="text-lg font-semibold text-slate-900">{{ $title }}</h3>
    <p class="mt-2 text-sm leading-6 text-slate-600">{{ $description }}</p>
</article>
