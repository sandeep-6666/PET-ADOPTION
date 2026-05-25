@props([
    'title',
    'description',
    'image',
])

<article class="card-premium group overflow-hidden rounded-xl">
    <img src="{{ $image }}" alt="{{ $title }}" class="h-40 w-full object-cover transition duration-500 group-hover:scale-105">
    <div class="p-5">
        <h3 class="text-lg font-semibold text-slate-900">{{ $title }}</h3>
        <p class="mt-2 text-sm leading-6 text-slate-600">{{ $description }}</p>
    </div>
</article>
