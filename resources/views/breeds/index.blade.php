@extends('layouts.frontend')

@section('title', 'Breeds')

@section('content')
@php
    $groups = [
        'dogs' => ['label' => 'Dogs', 'animal' => 'Dog', 'emoji' => '🐶'],
        'cats' => ['label' => 'Cats', 'animal' => 'Cat', 'emoji' => '🐱'],
        'birds' => ['label' => 'Birds', 'animal' => 'Bird', 'emoji' => '🐦'],
        'rabbits' => ['label' => 'Rabbits', 'animal' => 'Rabbit', 'emoji' => '🐰'],
    ];

    $featuredByGroup = [
        'dogs' => ['husky', 'german-shepherd', 'border-collie'],
        'cats' => ['persian-cat', 'maine-coon', 'ragdoll'],
        'birds' => ['cockatiel', 'lovebird', 'canary'],
        'rabbits' => ['holland-lop', 'lionhead', 'mini-rex'],
    ];

    $toNum = fn ($v) => is_numeric($v) ? (float)$v : 0.0;
    $lifespanAvg = function (string $lifespan) use ($toNum) {
        // "10-12 years" → 11
        if (preg_match('/(\d+)\s*-\s*(\d+)/', $lifespan, $m)) return ($toNum($m[1]) + $toNum($m[2])) / 2;
        if (preg_match('/(\d+)/', $lifespan, $m)) return $toNum($m[1]);
        return 0;
    };
@endphp

<style>
    @keyframes floatSoft { 0%,100% { transform: translateY(0) } 50% { transform: translateY(-10px) } }
    @keyframes shimmer { 0% { transform: translateX(-40%) } 100% { transform: translateX(140%) } }
    @keyframes marquee { 0% { transform: translateX(0) } 100% { transform: translateX(-50%) } }
    .float-soft { animation: floatSoft 7s ease-in-out infinite; }
    .marquee-track { animation: marquee 28s linear infinite; }
    .marquee-mask { mask-image: linear-gradient(to right, transparent, black 8%, black 92%, transparent); -webkit-mask-image: linear-gradient(to right, transparent, black 8%, black 92%, transparent); }
</style>

<!-- Premium hero -->
<section class="relative overflow-hidden bg-white">
    <div class="pointer-events-none absolute -left-24 -top-24 h-72 w-72 rounded-full bg-orange-200/40 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-orange-100/70 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-32 left-1/2 h-96 w-96 -translate-x-1/2 rounded-full bg-orange-100/70 blur-3xl"></div>

    <div class="pointer-events-none absolute left-10 top-24 hidden text-orange-300/40 lg:block float-soft">
        <span class="text-6xl">🐾</span>
    </div>
    <div class="pointer-events-none absolute right-16 top-28 hidden text-orange-300/30 lg:block float-soft" style="animation-delay: 1.2s;">
        <span class="text-7xl">🐾</span>
    </div>

    <div class="container-shell relative py-14 sm:py-16 lg:py-20">
        <div class="grid items-center gap-10 lg:grid-cols-2">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-orange-200 bg-orange-50 px-4 py-1 text-xs font-semibold uppercase tracking-wide text-orange-700">
                    <span class="inline-flex h-2 w-2 rounded-full bg-orange-500"></span>
                    Breed encyclopedia
                </span>
                <h1 class="mt-5 text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl lg:text-6xl">
                    Compare personalities, care, and lifestyles — <span class="text-orange-600">fast</span>.
                </h1>
                <p class="mt-6 max-w-xl text-base leading-7 text-slate-600 sm:text-lg">
                    Explore premium breed cards with grooming difficulty, energy level, and “best for” tags—organized by category.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="#breed-browser" class="btn-primary">Browse Breeds</a>
                    <a href="{{ route('pets.index') }}" class="btn-secondary">View Adoptable Pets</a>
                </div>
            </div>

            <div class="relative">
                <div class="rounded-[2rem] border border-slate-200 bg-white/70 p-3 shadow-[0_30px_60px_-45px_rgba(15,23,42,0.5)] backdrop-blur">
                    <img class="h-72 w-full rounded-[1.75rem] object-cover sm:h-96" src="https://images.unsplash.com/photo-1517423440428-a5a00ad493e8?auto=format&fit=crop&w=1600&q=80" alt="Premium dog">
                </div>

                <div class="absolute -left-5 bottom-8 hidden w-52 rounded-2xl border border-slate-200 bg-white/80 p-3 shadow-lg backdrop-blur lg:block float-soft">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Quick compare</p>
                    <p class="mt-1 text-sm font-semibold text-slate-900">Energy + Grooming</p>
                    <div class="mt-3 grid gap-2">
                        <div class="h-2 rounded-full bg-slate-100">
                            <div class="h-2 w-[85%] rounded-full bg-gradient-to-r from-orange-400 to-orange-600"></div>
                        </div>
                        <div class="flex items-center gap-1">
                            <span class="h-2.5 w-2.5 rounded-full bg-orange-500"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-orange-500"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-orange-500"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-slate-200"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-slate-200"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Animated breed showcase marquee -->
        <div class="mt-12 overflow-hidden rounded-3xl border border-slate-200 bg-white/70 shadow-sm backdrop-blur marquee-mask">
            <div class="flex w-[200%] marquee-track">
                @php
                    $showcase = [
                        ['img' => 'https://images.unsplash.com/photo-1552053831-71594a27632d?auto=format&fit=crop&w=900&q=80', 'label' => 'Golden'],
                        ['img' => 'https://images.unsplash.com/photo-1589941013453-ec89f33b5e95?auto=format&fit=crop&w=900&q=80', 'label' => 'German Shepherd'],
                        ['img' => 'https://images.unsplash.com/photo-1511044568932-338cba0ad803?auto=format&fit=crop&w=900&q=80', 'label' => 'Siamese'],
                        ['img' => 'https://images.unsplash.com/photo-1518791841217-8f162f1e1131?auto=format&fit=crop&w=900&q=80', 'label' => 'Maine Coon'],
                        ['img' => 'https://images.unsplash.com/photo-1444464666168-49d633b86797?auto=format&fit=crop&w=900&q=80', 'label' => 'Budgie'],
                        ['img' => 'https://images.unsplash.com/photo-1585110396000-c9ffd4e4b308?auto=format&fit=crop&w=900&q=80', 'label' => 'Holland Lop'],
                        ['img' => 'https://images.unsplash.com/photo-1525253086316-d0c936c814f8?auto=format&fit=crop&w=900&q=80', 'label' => 'Pug'],
                        ['img' => 'https://images.unsplash.com/photo-1558788353-f76d92427f16?auto=format&fit=crop&w=900&q=80', 'label' => 'Border Collie'],
                    ];
                @endphp
                @for($i=0; $i<2; $i++)
                    <div class="flex w-1/2 items-center gap-6 p-6">
                        @foreach($showcase as $s)
                            <div class="relative h-20 w-28 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                                <img src="{{ $s['img'] }}" alt="{{ $s['label'] }}" class="h-full w-full object-cover">
                                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-900/50 to-transparent p-2">
                                    <p class="text-[11px] font-semibold text-white">{{ $s['label'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    </div>
</section>

<!-- Browser -->
<section id="breed-browser" class="bg-slate-50 py-14 sm:py-16">
    <div class="container-shell">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="section-title">Browse Breeds</h2>
                <p class="section-copy max-w-2xl">Switch categories, scan tags, and compare care needs in seconds.</p>
            </div>
        </div>

        <div class="mt-10">
            <x-frontend.animal-tabs>
                <div x-data="{ q: '' }" class="space-y-8">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-sm text-slate-600">Search inside the active category.</p>
                        <input x-model="q" type="text" placeholder="Search by name, personality, or tags"
                            class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-orange-500 focus:outline-none sm:max-w-md"
                        />
                    </div>

                    @foreach($groups as $key => $meta)
                        @php
                            $animal = $meta['animal'];
                            $list = [];
                            foreach($breeds as $slug => $b) {
                                if (($b['animal'] ?? '') === $animal) $list[$slug] = $b;
                            }
                            $count = count($list);
                            $avgLife = $count ? array_sum(array_map(fn($b) => $lifespanAvg($b['lifespan'] ?? ''), $list)) / $count : 0;
                            $familyCount = $count ? count(array_filter($list, fn($b) => in_array('Family', $b['best_for'] ?? []))) : 0;
                            $kidsCount = $count ? count(array_filter($list, fn($b) => in_array('Kids', $b['best_for'] ?? []) || (($b['good_with_kids'] ?? '') === 'Yes'))) : 0;
                            $aptCount = $count ? count(array_filter($list, fn($b) => in_array('Apartment', $b['best_for'] ?? []))) : 0;
                        @endphp

                        <div x-show="active === '{{ $key }}'" x-transition.opacity.duration.200ms class="space-y-8">
                            <!-- stats -->
                            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                                <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                                    <p class="text-sm text-slate-500">{{ $meta['emoji'] }} Total breeds</p>
                                    <p class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">{{ $count }}</p>
                                </div>
                                <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                                    <p class="text-sm text-slate-500">Average lifespan</p>
                                    <p class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">{{ $avgLife ? number_format($avgLife, 1) : '—' }}</p>
                                </div>
                                <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                                    <p class="text-sm text-slate-500">Best for family</p>
                                    <p class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">{{ $familyCount }}</p>
                                </div>
                                <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                                    <p class="text-sm text-slate-500">Apartment-friendly</p>
                                    <p class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">{{ $aptCount }}</p>
                                </div>
                            </div>

                            <!-- featured showcase (non-repetitive layout) -->
                            <div class="grid gap-6 lg:grid-cols-12">
                                @php $featured = $featuredByGroup[$key] ?? []; @endphp
                                <div class="lg:col-span-5 space-y-6">
                                    @foreach(array_slice($featured, 0, 2) as $slug)
                                        @if(isset($list[$slug]))
                                            <x-frontend.premium-breed-card :slug="$slug" :breed="$list[$slug]" />
                                        @endif
                                    @endforeach
                                </div>
                                <div class="lg:col-span-7">
                                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                                        <div class="flex items-start justify-between gap-4">
                                            <div>
                                                <h3 class="text-xl font-semibold text-slate-900">Breed Comparison</h3>
                                                <p class="mt-1 text-sm text-slate-600">Quickly compare lifestyle fit, grooming, and energy.</p>
                                            </div>
                                            <span class="rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-700">Premium</span>
                                        </div>

                                        @php
                                            $compare = array_values(array_filter($featured, fn($s) => isset($list[$s])));
                                            $compare = array_slice($compare, 0, 3);
                                        @endphp

                                        <div class="mt-6 overflow-x-auto">
                                            <table class="min-w-full text-sm">
                                                <thead class="text-left text-slate-500">
                                                    <tr>
                                                        <th class="py-2 pr-4">Breed</th>
                                                        <th class="py-2 pr-4">Energy</th>
                                                        <th class="py-2 pr-4">Grooming</th>
                                                        <th class="py-2 pr-4">Best for</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="divide-y divide-slate-200">
                                                    @foreach($compare as $slug)
                                                        @php
                                                            $b = $list[$slug];
                                                            $g = (int)($b['grooming_level'] ?? 3);
                                                            $tags = $b['best_for'] ?? [];
                                                        @endphp
                                                        <tr class="text-slate-700">
                                                            <td class="py-3 pr-4 font-semibold text-slate-900">{{ $b['name'] }}</td>
                                                            <td class="py-3 pr-4">{{ $b['energy'] ?? 'Medium' }}</td>
                                                            <td class="py-3 pr-4">{{ $g }}/5</td>
                                                            <td class="py-3 pr-4">
                                                                <div class="flex flex-wrap gap-2">
                                                                    @foreach(array_slice($tags, 0, 3) as $t)
                                                                        <span class="rounded-full bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-700">{{ $t }}</span>
                                                                    @endforeach
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- all breeds (premium cards + search filter) -->
                            <div class="space-y-4">
                                <div class="flex items-end justify-between gap-4">
                                    <div>
                                        <h3 class="text-2xl font-bold text-slate-900">All {{ $meta['label'] }}</h3>
                                        <p class="mt-1 text-sm text-slate-600">Scroll-friendly cards with personality and care indicators.</p>
                                    </div>
                                    <div class="rounded-full bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm border border-slate-200">
                                        Kid-friendly: {{ $kidsCount }}
                                    </div>
                                </div>

                                <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                                    @foreach($list as $slug => $breed)
                                        @php
                                            $searchHay = strtolower(($breed['name'] ?? '') . ' ' . ($breed['temperament'] ?? '') . ' ' . implode(' ', $breed['personality'] ?? []) . ' ' . implode(' ', $breed['best_for'] ?? []));
                                        @endphp
                                        <div x-show="'{{ $searchHay }}'.includes(q.toLowerCase())">
                                            <x-frontend.premium-breed-card :slug="$slug" :breed="$breed" />
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-frontend.animal-tabs>
        </div>
    </div>
</section>
@endsection
