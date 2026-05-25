@extends('layouts.frontend')

@section('title', 'Pet Care Guide')

@section('content')
@php
    $careCategories = [
        ['icon' => '🧠', 'title' => 'Routine & Enrichment', 'desc' => 'Daily habits, play, and mental stimulation that prevent common issues.'],
        ['icon' => '🧼', 'title' => 'Grooming & Hygiene', 'desc' => 'Coat, nails, ears, litter/cage cleaning—simple and safe.'],
        ['icon' => '💉', 'title' => 'Vaccination & Vet', 'desc' => 'A beginner-friendly timeline for prevention and checkups.'],
        ['icon' => '🚨', 'title' => 'Emergency Basics', 'desc' => 'What to watch for, how to respond, and when to visit a vet.'],
    ];

    $seasonalCards = [
        ['icon' => '☀️', 'title' => 'Summer Care', 'desc' => 'Hydration, shade, and cooler walks to avoid heat stress.'],
        ['icon' => '🌧️', 'title' => 'Monsoon Care', 'desc' => 'Dry paws, clean bedding, and watch for skin irritation.'],
        ['icon' => '❄️', 'title' => 'Winter Care', 'desc' => 'Warm resting spots, gentle grooming, and steady routines.'],
    ];

    $faq = [
        ['q' => 'How often should I visit a vet?', 'a' => 'At least once a year for a wellness check. Puppies/kittens and seniors may need more frequent visits. If behavior changes suddenly, schedule sooner.'],
        ['q' => 'How do I know if my pet is stressed?', 'a' => 'Common signs: hiding, appetite changes, pacing, excessive barking/meowing, feather plucking, or refusing interaction. Reduce triggers and add routine + safe spaces.'],
        ['q' => 'What is the easiest daily routine to follow?', 'a' => 'Morning: water + feeding + short play/walk. Afternoon: quick check (eyes, appetite). Evening: activity + calm wind-down. Consistency matters more than complexity.'],
    ];
@endphp

<style>
    @keyframes floatSoft { 0%,100% { transform: translateY(0) } 50% { transform: translateY(-10px) } }
    @keyframes glowPulse { 0%,100% { opacity: .55 } 50% { opacity: .9 } }
    .float-soft { animation: floatSoft 7s ease-in-out infinite; }
    .glow-pulse { animation: glowPulse 5.5s ease-in-out infinite; }
</style>

<!-- HERO -->
<section class="relative overflow-hidden bg-white">
    <div class="pointer-events-none absolute -left-24 -top-24 h-72 w-72 rounded-full bg-orange-200/40 blur-3xl glow-pulse"></div>
    <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-orange-100/70 blur-3xl glow-pulse" style="animation-delay:1.2s;"></div>
    <div class="pointer-events-none absolute -bottom-24 left-1/2 h-96 w-96 -translate-x-1/2 rounded-full bg-orange-100/70 blur-3xl glow-pulse" style="animation-delay:2.2s;"></div>

    <div class="pointer-events-none absolute left-10 top-24 hidden text-orange-300/40 lg:block float-soft">
        <span class="text-6xl">🐾</span>
    </div>
    <div class="pointer-events-none absolute right-16 top-28 hidden text-orange-300/30 lg:block float-soft" style="animation-delay: 1.4s;">
        <span class="text-7xl">🐾</span>
    </div>

    <div class="container-shell relative py-14 sm:py-16">
        <div class="grid items-center gap-10 lg:grid-cols-2">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-orange-200 bg-orange-50 px-4 py-1 text-xs font-semibold uppercase tracking-wide text-orange-700">
                    <span class="inline-flex h-2 w-2 rounded-full bg-orange-500"></span>
                    Pet Care Hub
                </span>
                <h1 class="mt-5 text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl">
                    A modern care guide for healthy, happy pets — <span class="text-orange-600">daily</span>.
                </h1>
                <p class="mt-6 max-w-xl text-base leading-7 text-slate-600 sm:text-lg">
                    Explore interactive care sections by animal type, with routines, grooming guides, vaccination timelines, emergency basics, and FAQs.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="#care-categories" class="btn-primary">Explore Care</a>
                    <a href="{{ route('feeding') }}" class="btn-secondary">Feeding Guide</a>
                </div>
            </div>

            <div class="relative">
                <div class="rounded-[2rem] border border-slate-200 bg-white/70 p-3 shadow-[0_30px_60px_-45px_rgba(15,23,42,0.5)] backdrop-blur">
                    <img class="h-72 w-full rounded-[1.75rem] object-cover sm:h-96" src="https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1600&q=80" alt="Pet care">
                </div>

                <div class="pointer-events-none absolute -left-5 bottom-8 hidden w-56 rounded-2xl border border-slate-200 bg-white/80 p-3 shadow-lg backdrop-blur lg:block float-soft">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Daily health check</p>
                    <p class="mt-1 text-sm font-semibold text-slate-900">3 quick signals</p>
                    <p class="mt-1 text-xs text-slate-600">Appetite • Energy • Stool</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CARE CATEGORIES -->
<section id="care-categories" class="bg-slate-50 py-14 sm:py-16">
    <div class="container-shell">
        <div class="text-center">
            <h2 class="section-title">Care Categories</h2>
            <p class="section-copy mx-auto max-w-2xl">Start with the essentials and build a confident routine.</p>
        </div>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($careCategories as $c)
                <article class="group rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <div class="mb-3 inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-orange-100 text-2xl transition group-hover:-translate-y-0.5">{{ $c['icon'] }}</div>
                    <h3 class="text-lg font-semibold text-slate-900">{{ $c['title'] }}</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">{{ $c['desc'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<!-- DAILY ROUTINE INFOGRAPHIC -->
<section class="bg-white py-14 sm:py-16">
    <div class="container-shell">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="section-title">Daily Pet Routine</h2>
                <p class="section-copy max-w-2xl">A simple schedule that works for most homes (adjust for age and vet advice).</p>
            </div>
        </div>

        <div class="mt-10 grid gap-6 lg:grid-cols-3">
            <article class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
                <p class="text-sm font-semibold text-orange-700">Morning</p>
                <h3 class="mt-2 text-lg font-semibold text-slate-900">Fuel + calm start</h3>
                <ul class="mt-4 space-y-2 text-sm text-slate-700">
                    <li>✓ Fresh water check</li>
                    <li>✓ Meal at fixed time</li>
                    <li>✓ Walk/play (10–30 mins)</li>
                    <li>✓ Quick hygiene check</li>
                </ul>
            </article>
            <article class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
                <p class="text-sm font-semibold text-orange-700">Afternoon</p>
                <h3 class="mt-2 text-lg font-semibold text-slate-900">Enrichment</h3>
                <ul class="mt-4 space-y-2 text-sm text-slate-700">
                    <li>✓ Puzzle toy / sniff game</li>
                    <li>✓ Clean litter/cage spot</li>
                    <li>✓ Quiet rest time</li>
                    <li>✓ Observe appetite/energy</li>
                </ul>
            </article>
            <article class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
                <p class="text-sm font-semibold text-orange-700">Evening</p>
                <h3 class="mt-2 text-lg font-semibold text-slate-900">Bond + wind down</h3>
                <ul class="mt-4 space-y-2 text-sm text-slate-700">
                    <li>✓ Activity (walk/play)</li>
                    <li>✓ Dinner at fixed time</li>
                    <li>✓ Brush/paw check</li>
                    <li>✓ Calm cuddle/settle</li>
                </ul>
            </article>
        </div>
    </div>
</section>

<!-- VACCINATION TIMELINE + EMERGENCY -->
<section class="bg-slate-50 py-14 sm:py-16">
    <div class="container-shell">
        <div class="grid gap-8 lg:grid-cols-2">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-2xl font-bold text-slate-900">Vaccination Timeline</h2>
                <p class="mt-2 text-sm leading-6 text-slate-600">A simple starter timeline (always confirm with your vet and local guidelines).</p>

                <ol class="mt-6 space-y-4">
                    <li class="flex gap-4">
                        <span class="mt-1 inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-orange-100 text-orange-700 font-bold">6–8w</span>
                        <div>
                            <p class="font-semibold text-slate-900">First core vaccines</p>
                            <p class="text-sm text-slate-600">Start primary series for puppies/kittens as recommended.</p>
                        </div>
                    </li>
                    <li class="flex gap-4">
                        <span class="mt-1 inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-orange-100 text-orange-700 font-bold">10–12w</span>
                        <div>
                            <p class="font-semibold text-slate-900">Booster dose</p>
                            <p class="text-sm text-slate-600">Follow-up boosters improve long-term immunity.</p>
                        </div>
                    </li>
                    <li class="flex gap-4">
                        <span class="mt-1 inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-orange-100 text-orange-700 font-bold">14–16w</span>
                        <div>
                            <p class="font-semibold text-slate-900">Final puppy/kitten booster</p>
                            <p class="text-sm text-slate-600">Your vet confirms when the series is complete.</p>
                        </div>
                    </li>
                    <li class="flex gap-4">
                        <span class="mt-1 inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-orange-100 text-orange-700 font-bold">1y</span>
                        <div>
                            <p class="font-semibold text-slate-900">Annual check</p>
                            <p class="text-sm text-slate-600">Wellness exam + booster schedule based on risk.</p>
                        </div>
                    </li>
                </ol>
            </div>

            <div class="rounded-3xl border border-red-200 bg-red-50 p-6 shadow-sm">
                <h2 class="text-2xl font-bold text-red-800">Emergency Care Basics</h2>
                <p class="mt-2 text-sm leading-6 text-red-800/80">If you see these signs, contact a vet urgently.</p>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl bg-white p-4">
                        <p class="text-sm font-semibold text-slate-900">Breathing trouble</p>
                        <p class="mt-1 text-sm text-slate-600">Open-mouth breathing, wheezing, blue gums.</p>
                    </div>
                    <div class="rounded-2xl bg-white p-4">
                        <p class="text-sm font-semibold text-slate-900">Seizure / collapse</p>
                        <p class="mt-1 text-sm text-slate-600">Sudden collapse or repeated seizures.</p>
                    </div>
                    <div class="rounded-2xl bg-white p-4">
                        <p class="text-sm font-semibold text-slate-900">No eating/drinking</p>
                        <p class="mt-1 text-sm text-slate-600">Especially if paired with vomiting or lethargy.</p>
                    </div>
                    <div class="rounded-2xl bg-white p-4">
                        <p class="text-sm font-semibold text-slate-900">Severe injury</p>
                        <p class="mt-1 text-sm text-slate-600">Bleeding, broken limb, or suspected poisoning.</p>
                    </div>
                </div>

                <div class="mt-6 rounded-2xl bg-white p-4 text-sm text-slate-700">
                    <span class="font-semibold text-red-700">First rule:</span> stay calm, keep the pet warm, and seek professional help. Avoid home remedies for poisoning.
                </div>
            </div>
        </div>
    </div>
</section>

<!-- GROOMING + HYGIENE GUIDES -->
<section class="bg-white py-14 sm:py-16">
    <div class="container-shell">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="section-title">Grooming & Hygiene</h2>
                <p class="section-copy max-w-2xl">Simple guides to keep your pet comfortable and healthy.</p>
            </div>
        </div>

        <div class="mt-10 grid gap-6 lg:grid-cols-3">
            <article class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                <img class="h-44 w-full object-cover" src="https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1400&q=70" alt="Grooming">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-slate-900">Brushing Guide</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Brush gently in the direction of hair growth. Reward calm behavior and keep sessions short.</p>
                    <ul class="mt-4 space-y-2 text-sm text-slate-700">
                        <li>✓ Short coat: weekly</li>
                        <li>✓ Long coat: 3–5x/week</li>
                        <li>✓ Check for ticks or mats</li>
                    </ul>
                </div>
            </article>

            <article class="rounded-3xl border border-slate-200 bg-slate-50 p-6 transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                <h3 class="text-lg font-semibold text-slate-900">Hygiene Tips</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600">Small habits make a big difference.</p>
                <div class="mt-4 space-y-3 text-sm text-slate-700">
                    <div class="rounded-2xl bg-white p-4">🦷 Brush teeth (or dental chews) several times a week.</div>
                    <div class="rounded-2xl bg-white p-4">👂 Check ears weekly for smell/redness (don’t insert cotton swabs).</div>
                    <div class="rounded-2xl bg-white p-4">🧼 Wash bowls daily and refresh water often.</div>
                    <div class="rounded-2xl bg-white p-4">🧻 Clean litter/cage spot daily to reduce infections.</div>
                </div>
            </article>

            <article class="rounded-3xl border border-slate-200 bg-orange-50/40 p-6 transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                <h3 class="text-lg font-semibold text-slate-900">Nails & Paws</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600">Keep nails short to prevent pain and slipping.</p>
                <ul class="mt-4 space-y-2 text-sm text-slate-700">
                    <li>✓ Trim every 2–4 weeks</li>
                    <li>✓ Use treats + calm voice</li>
                    <li>✓ Wipe paws after walks</li>
                </ul>
                <div class="mt-5 rounded-2xl bg-white p-4 text-sm text-slate-700">
                    If you’re unsure, ask a groomer or vet to demonstrate safely.
                </div>
            </article>
        </div>
    </div>
</section>

<!-- SEASONAL CARE -->
<section class="bg-slate-50 py-14 sm:py-16">
    <div class="container-shell">
        <div class="text-center">
            <h2 class="section-title">Seasonal Care</h2>
            <p class="section-copy mx-auto max-w-2xl">Adjust routines based on weather and comfort.</p>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach($seasonalCards as $s)
                <article class="group rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <div class="mb-3 inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-orange-100 text-2xl transition group-hover:-translate-y-0.5">{{ $s['icon'] }}</div>
                    <h3 class="text-lg font-semibold text-slate-900">{{ $s['title'] }}</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">{{ $s['desc'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<!-- BY ANIMAL TYPE (interactive tabs preserved, but richer) -->
<section class="bg-white py-14 sm:py-16">
    <div class="container-shell">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="section-title">Care by Animal Type</h2>
                <p class="section-copy max-w-2xl">Focused guidance based on your pet’s needs and lifestyle.</p>
            </div>
        </div>

        <div class="mt-10">
            <x-frontend.animal-tabs>
                <div x-show="active === 'dogs'" x-transition.opacity.duration.200ms class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                    <x-frontend.info-card icon="🚶" title="Walking" description="2 walks daily. Keep a consistent route and reward calm leash behavior." />
                    <x-frontend.info-card icon="🧼" title="Grooming" description="Brush weekly, check ears, trim nails. Bathe only when needed." />
                    <x-frontend.info-card icon="🏃" title="Exercise" description="Daily play and mental stimulation (sniff games, simple training)." />
                    <x-frontend.info-card icon="💉" title="Vaccination" description="Keep vaccines and deworming on schedule with a trusted vet." />
                </div>

                <div x-show="active === 'cats'" x-transition.opacity.duration.200ms class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <x-frontend.info-card icon="🧻" title="Litter Training" description="Place box in a quiet spot, clean daily, and use consistent litter type." />
                    <x-frontend.info-card icon="🪮" title="Grooming" description="Brush weekly (more for long coats). Check eyes/ears gently." />
                    <x-frontend.info-card icon="🧸" title="Indoor Play" description="Short play sessions 2–3x/day with wand toys and puzzles." />
                </div>

                <div x-show="active === 'birds'" x-transition.opacity.duration.200ms class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <x-frontend.info-card icon="🧽" title="Cage Cleaning" description="Spot clean daily, deep clean weekly. Keep food and water fresh." />
                    <x-frontend.info-card icon="🤝" title="Social Interaction" description="Talk daily and offer gentle handling. Birds need routine and attention." />
                    <x-frontend.info-card icon="🪀" title="Enrichment" description="Rotate safe toys and add foraging activities to prevent boredom." />
                </div>

                <div x-show="active === 'rabbits'" x-transition.opacity.duration.200ms class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <x-frontend.info-card icon="🌾" title="Hay Diet" description="Hay should be the main diet. Add leafy greens gradually." />
                    <x-frontend.info-card icon="✂️" title="Nail Trimming" description="Trim nails regularly to prevent injury; go slowly and gently." />
                    <x-frontend.info-card icon="🏡" title="Safe Space" description="Provide a quiet hide box and daily supervised hop time." />
                </div>
            </x-frontend.animal-tabs>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="bg-slate-50 py-14 sm:py-16" x-data="{ open: 0 }">
    <div class="container-shell">
        <div class="text-center">
            <h2 class="section-title">FAQ</h2>
            <p class="section-copy mx-auto max-w-2xl">Quick answers to common pet care questions.</p>
        </div>

        <div class="mx-auto mt-10 max-w-3xl space-y-4">
            @foreach($faq as $i => $f)
                <article class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:shadow-md">
                    <button type="button" class="flex w-full items-center justify-between gap-4 p-6 text-left" @click="open = (open === {{ $i }} ? -1 : {{ $i }})">
                        <h3 class="text-base font-semibold text-slate-900">{{ $f['q'] }}</h3>
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 shadow-sm"
                            :class="open === {{ $i }} ? 'bg-orange-50 border-orange-200 text-orange-700' : ''"
                        >
                            <span x-text="open === {{ $i }} ? '−' : '+'"></span>
                        </span>
                    </button>
                    <div x-show="open === {{ $i }}" x-transition.opacity.duration.200ms class="border-t border-slate-200 px-6 pb-6">
                        <p class="pt-5 text-sm leading-7 text-slate-600">{{ $f['a'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
