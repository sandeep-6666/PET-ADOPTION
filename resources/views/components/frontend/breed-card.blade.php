@props(['slug', 'breed'])

<article class="card-premium group overflow-hidden rounded-2xl">
    <img src="{{ $breed['image'] }}" alt="{{ $breed['name'] }}" class="h-52 w-full object-cover transition duration-500 group-hover:scale-105">
    <div class="space-y-3 p-5">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-orange-600">{{ $breed['animal'] }}</p>
            <h3 class="mt-1 text-xl font-semibold text-slate-900">{{ $breed['name'] }}</h3>
        </div>
        <ul class="space-y-1 text-sm text-slate-600">
            <li><span class="font-medium text-slate-800">Lifespan:</span> {{ $breed['lifespan'] }}</li>
            <li><span class="font-medium text-slate-800">Temperament:</span> {{ $breed['temperament'] }}</li>
            <li><span class="font-medium text-slate-800">Energy:</span> {{ $breed['energy'] }}</li>
        </ul>
        <a href="{{ route('breeds.show', $slug) }}" class="btn-primary w-full">View Details</a>
    </div>
</article>
