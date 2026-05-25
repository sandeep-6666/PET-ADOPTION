@extends('layouts.frontend')

@section('title', 'Training Tips')

@section('content')
<style>
    @keyframes floatBubble { 0%,100% { transform: translateY(0) } 50% { transform: translateY(-10px) } }
    @keyframes pulseSoft { 0%,100% { opacity: .75 } 50% { opacity: 1 } }
    .bubble-float { animation: floatBubble 6s ease-in-out infinite; }
    .pulse-soft { animation: pulseSoft 4.5s ease-in-out infinite; }
</style>

<section class="relative overflow-hidden bg-slate-950 text-white">
    <div class="pointer-events-none absolute -left-20 -top-20 h-72 w-72 rounded-full bg-orange-500/20 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-20 top-0 h-80 w-80 rounded-full bg-orange-400/20 blur-3xl"></div>

    <!-- Floating command bubbles -->
    <div class="pointer-events-none absolute left-10 top-16 hidden rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold backdrop-blur lg:block bubble-float">Sit</div>
    <div class="pointer-events-none absolute left-1/3 top-10 hidden rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold backdrop-blur lg:block bubble-float" style="animation-delay: 0.9s;">Stay</div>
    <div class="pointer-events-none absolute right-20 top-24 hidden rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold backdrop-blur lg:block bubble-float" style="animation-delay: 1.8s;">Recall</div>
    <div class="pointer-events-none absolute right-1/3 bottom-16 hidden rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold backdrop-blur lg:block bubble-float" style="animation-delay: 2.4s;">Leash</div>

    <div class="container-shell relative py-16 sm:py-20">
        <div class="grid items-center gap-10 lg:grid-cols-2">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-orange-300/40 bg-orange-400/15 px-4 py-1 text-xs font-semibold uppercase tracking-wide text-orange-200">
                    <span class="inline-flex h-2 w-2 rounded-full bg-orange-300 pulse-soft"></span>
                    Training Studio
                </span>
                <h1 class="mt-5 text-4xl font-extrabold tracking-tight sm:text-5xl lg:text-6xl">
                    Structured training <span class="text-orange-300">from first command to advanced obedience.</span>
                </h1>
                <p class="mt-6 max-w-xl text-base leading-7 text-slate-200 sm:text-lg">
                    Learn using modular lessons, progress trackers, correction tips, and reward-focused routines for dogs, cats, and birds.
                </p>
            </div>

            <div class="rounded-[2rem] border border-white/15 bg-white/10 p-6 shadow-[0_30px_60px_-45px_rgba(0,0,0,0.8)] backdrop-blur-xl">
                <h2 class="text-lg font-semibold text-white">Obedience Progress</h2>
                <div class="mt-5 space-y-4">
                    <div>
                        <div class="mb-1 flex items-center justify-between text-xs font-semibold text-slate-200"><span>Beginner</span><span>40%</span></div>
                        <div class="h-2 rounded-full bg-white/20"><div class="h-2 w-2/5 rounded-full bg-gradient-to-r from-orange-300 to-orange-500"></div></div>
                    </div>
                    <div>
                        <div class="mb-1 flex items-center justify-between text-xs font-semibold text-slate-200"><span>Intermediate</span><span>22%</span></div>
                        <div class="h-2 rounded-full bg-white/20"><div class="h-2 w-[22%] rounded-full bg-gradient-to-r from-orange-300 to-orange-500"></div></div>
                    </div>
                    <div>
                        <div class="mb-1 flex items-center justify-between text-xs font-semibold text-slate-200"><span>Advanced</span><span>8%</span></div>
                        <div class="h-2 rounded-full bg-white/20"><div class="h-2 w-[8%] rounded-full bg-gradient-to-r from-orange-300 to-orange-500"></div></div>
                    </div>
                </div>
                <div class="mt-6 rounded-2xl border border-white/15 bg-white/5 p-4 text-sm text-slate-200">
                    Reward rule: <span class="font-semibold text-white">mark correct behavior in 1–2 seconds</span> for fastest learning.
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-white py-14 sm:py-16" x-data="{ module: 'dogs' }">
    <div class="container-shell space-y-10">
        <!-- Module switch -->
        <div class="flex flex-wrap items-center gap-2 rounded-2xl border border-slate-200 bg-slate-50 p-2">
            <button @click="module='dogs'" class="rounded-xl px-4 py-2 text-sm font-semibold transition" :class="module==='dogs' ? 'bg-white text-slate-900 shadow-sm border border-slate-200' : 'text-slate-600 hover:text-slate-900'">🐶 Dog Training</button>
            <button @click="module='cats'" class="rounded-xl px-4 py-2 text-sm font-semibold transition" :class="module==='cats' ? 'bg-white text-slate-900 shadow-sm border border-slate-200' : 'text-slate-600 hover:text-slate-900'">🐱 Cat Training</button>
            <button @click="module='birds'" class="rounded-xl px-4 py-2 text-sm font-semibold transition" :class="module==='birds' ? 'bg-white text-slate-900 shadow-sm border border-slate-200' : 'text-slate-600 hover:text-slate-900'">🐦 Bird Training</button>
        </div>

        <!-- DOGS: step modules + command cards -->
        <div x-show="module==='dogs'" x-transition.opacity.duration.200ms class="space-y-10">
            <div class="grid gap-6 lg:grid-cols-3">
                <article class="rounded-3xl border border-slate-200 bg-slate-50 p-6 shadow-sm">
                    <p class="text-sm font-semibold text-orange-700">Beginner</p>
                    <h3 class="mt-2 text-xl font-semibold text-slate-900">Foundation commands</h3>
                    <ul class="mt-4 space-y-2 text-sm text-slate-700">
                        <li>✓ Sit (3 sessions/day)</li>
                        <li>✓ Stay (short durations)</li>
                        <li>✓ Potty routine</li>
                    </ul>
                    <p class="mt-4 text-xs text-slate-500">Week 1–2 schedule</p>
                </article>

                <article class="rounded-3xl border border-slate-200 bg-slate-50 p-6 shadow-sm">
                    <p class="text-sm font-semibold text-orange-700">Intermediate</p>
                    <h3 class="mt-2 text-xl font-semibold text-slate-900">Control + recall</h3>
                    <ul class="mt-4 space-y-2 text-sm text-slate-700">
                        <li>✓ Recall from short distance</li>
                        <li>✓ Leash walking basics</li>
                        <li>✓ Distraction training</li>
                    </ul>
                    <p class="mt-4 text-xs text-slate-500">Week 3–5 schedule</p>
                </article>

                <article class="rounded-3xl border border-slate-200 bg-slate-50 p-6 shadow-sm">
                    <p class="text-sm font-semibold text-orange-700">Advanced</p>
                    <h3 class="mt-2 text-xl font-semibold text-slate-900">Reliable obedience</h3>
                    <ul class="mt-4 space-y-2 text-sm text-slate-700">
                        <li>✓ Long-stay with distractions</li>
                        <li>✓ Recall in open spaces</li>
                        <li>✓ Structured leash heel</li>
                    </ul>
                    <p class="mt-4 text-xs text-slate-500">Week 6+ schedule</p>
                </article>
            </div>

            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-5">
                @php
                    $dogCommands = [
                        ['name' => 'Sit', 'icon' => '🪑', 'desc' => 'Lure nose up, reward when hips touch floor.'],
                        ['name' => 'Stay', 'icon' => '🛑', 'desc' => 'Start 1–2 sec, increase gradually, release cue.'],
                        ['name' => 'Recall', 'icon' => '📣', 'desc' => 'Use happy tone + high-value treat rewards.'],
                        ['name' => 'Potty training', 'icon' => '🚽', 'desc' => 'Same spot, same timing after meals/naps.'],
                        ['name' => 'Leash walking', 'icon' => '🦮', 'desc' => 'Reward loose leash; stop when pulling.'],
                    ];
                @endphp
                @foreach($dogCommands as $cmd)
                    <article x-data="{ open: false }" class="group rounded-3xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                        <button @click="open=!open" class="w-full text-left">
                            <div class="mb-3 inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-orange-100 text-2xl transition group-hover:-translate-y-0.5">{{ $cmd['icon'] }}</div>
                            <h4 class="text-base font-semibold text-slate-900">{{ $cmd['name'] }}</h4>
                            <p class="mt-2 text-sm text-slate-600">{{ $cmd['desc'] }}</p>
                        </button>
                        <div x-show="open" x-transition.opacity.duration.200ms class="mt-4 rounded-2xl bg-slate-50 p-3 text-xs text-slate-700">
                            Reward visual: <span class="ml-1 inline-flex items-center gap-1 text-amber-500">⭐ ⭐ ⭐</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>

        <!-- CATS -->
        <div x-show="module==='cats'" x-transition.opacity.duration.200ms class="space-y-8">
            <div class="grid gap-6 md:grid-cols-2">
                <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <h3 class="text-xl font-semibold text-slate-900">Litter Training</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Place litter in a quiet area, scoop daily, and keep the box easy to access.</p>
                    <div class="mt-4 rounded-2xl bg-slate-50 p-4 text-sm text-slate-700">
                        Schedule: morning clean • evening clean • weekly deep clean
                    </div>
                </article>
                <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <h3 class="text-xl font-semibold text-slate-900">Scratch Control</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Use scratch posts near sleep/play zones. Reward post use and trim nails regularly.</p>
                    <div class="mt-4 rounded-2xl bg-slate-50 p-4 text-sm text-slate-700">
                        Reward plan: treat + praise when cat scratches approved surface.
                    </div>
                </article>
            </div>
        </div>

        <!-- BIRDS -->
        <div x-show="module==='birds'" x-transition.opacity.duration.200ms class="space-y-8">
            <div class="grid gap-6 md:grid-cols-2">
                <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <h3 class="text-xl font-semibold text-slate-900">Hand Taming</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Start with proximity comfort, then target-hand and step-up cue in short sessions.</p>
                    <div class="mt-4 rounded-2xl bg-slate-50 p-4 text-sm text-slate-700">
                        Beginner schedule: 5–10 mins, 2x/day.
                    </div>
                </article>
                <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <h3 class="text-xl font-semibold text-slate-900">Talking Training</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Repeat one short phrase at fixed times. Reward attention and calm responses.</p>
                    <div class="mt-4 rounded-2xl bg-slate-50 p-4 text-sm text-slate-700">
                        Intermediate schedule: 10 mins, 2x/day.
                    </div>
                </article>
            </div>
        </div>

        <!-- Common mistakes -->
        <div class="rounded-3xl border border-red-200 bg-red-50 p-6 sm:p-8">
            <h3 class="text-2xl font-bold text-red-800">Common Training Mistakes</h3>
            <div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl bg-white p-4 text-sm text-slate-700">❌ Inconsistent commands</div>
                <div class="rounded-2xl bg-white p-4 text-sm text-slate-700">❌ Sessions too long</div>
                <div class="rounded-2xl bg-white p-4 text-sm text-slate-700">❌ Reward timing too late</div>
                <div class="rounded-2xl bg-white p-4 text-sm text-slate-700">❌ Punishment-based methods</div>
            </div>
        </div>
    </div>
</section>
@endsection
