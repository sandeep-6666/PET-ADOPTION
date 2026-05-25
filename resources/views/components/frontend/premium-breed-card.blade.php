@props(['slug', 'breed'])

@php
    $energyMap = ['Low' => 30, 'Medium' => 65, 'High' => 92];
    $energyPct = $energyMap[$breed['energy'] ?? 'Medium'] ?? 65;
    $grooming = (int) ($breed['grooming_level'] ?? 3);
    $tags = $breed['best_for'] ?? [];
    $personality = $breed['personality'] ?? [];
@endphp

<article class="group relative overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">
    <div class="pointer-events-none absolute -right-10 -top-10 h-28 w-28 rounded-full bg-orange-100/80 blur-2xl transition duration-300 group-hover:bg-orange-200/70"></div>

    <div class="relative">
        <img src="{{ $breed['image'] }}" alt="{{ $breed['name'] }}" class="h-48 w-full object-cover transition duration-500 group-hover:scale-105">
        <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-slate-900/35 to-transparent"></div>
        <div class="absolute left-4 top-4 inline-flex items-center gap-2 rounded-full bg-white/85 px-3 py-1 text-xs font-semibold text-slate-700 shadow-sm backdrop-blur">
            <span aria-hidden="true">
                {{ ($breed['animal'] ?? '') === 'Dog' ? '🐶' : (($breed['animal'] ?? '') === 'Cat' ? '🐱' : (($breed['animal'] ?? '') === 'Bird' ? '🐦' : '🐰')) }}
            </span>
            {{ $breed['animal'] ?? 'Breed' }}
        </div>
    </div>

    <div class="relative space-y-4 p-6">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h3 class="text-xl font-semibold tracking-tight text-slate-900">{{ $breed['name'] }}</h3>
                <p class="mt-1 text-sm text-slate-600">{{ $breed['temperament'] ?? 'Calm' }} • {{ $breed['lifespan'] ?? '—' }}</p>
            </div>
            <a href="{{ route('breeds.show', $slug) }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:border-orange-200 hover:bg-orange-50 hover:text-orange-700 hover:shadow-md">
                Details <span class="text-slate-400 transition group-hover:translate-x-0.5">→</span>
            </a>
        </div>

        @if(!empty($personality))
            <div class="flex flex-wrap gap-2">
                @foreach(array_slice($personality, 0, 3) as $chip)
                    <span class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-700">{{ $chip }}</span>
                @endforeach
            </div>
        @endif

        <!-- Indicators -->
        <div class="grid gap-3 sm:grid-cols-2">
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-xs font-semibold text-slate-500">Energy</p>
                <div class="mt-2 h-2 w-full rounded-full bg-white">
                    <div class="h-2 rounded-full bg-gradient-to-r from-orange-400 to-orange-600" style="width: {{ $energyPct }}%"></div>
                </div>
                <p class="mt-2 text-xs text-slate-600">{{ $breed['energy'] ?? 'Medium' }}</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-xs font-semibold text-slate-500">Grooming</p>
                <div class="mt-2 flex items-center gap-1">
                    @for($i = 1; $i <= 5; $i++)
                        <span class="h-2.5 w-2.5 rounded-full {{ $i <= $grooming ? 'bg-orange-500' : 'bg-slate-200' }}"></span>
                    @endfor
                </div>
                <p class="mt-2 text-xs text-slate-600">{{ $grooming }}/5 difficulty</p>
            </div>
        </div>

        @if(!empty($tags))
            <div class="flex flex-wrap gap-2">
                @foreach($tags as $tag)
                    <span class="rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-700">{{ $tag }}</span>
                @endforeach
            </div>
        @endif
    </div>
</article>
