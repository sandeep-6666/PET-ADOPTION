@extends('layouts.frontend')

@section('title', 'Feeding Guide')

@section('content')
<style>
    @keyframes floatSoft { 0%,100% { transform: translateY(0) } 50% { transform: translateY(-10px) } }
    @keyframes fillBar { from { width: 0% } to { width: var(--target) } }
    .float-soft { animation: floatSoft 7s ease-in-out infinite; }
    .progress-fill { animation: fillBar 900ms ease-out both; }
</style>

<section class="relative overflow-hidden bg-white">
    <div class="pointer-events-none absolute -left-24 -top-24 h-72 w-72 rounded-full bg-orange-200/40 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-orange-100/70 blur-3xl"></div>
    <div class="pointer-events-none absolute left-12 top-24 hidden text-orange-300/40 lg:block float-soft"><span class="text-6xl">🍖</span></div>
    <div class="pointer-events-none absolute right-14 top-24 hidden text-orange-300/40 lg:block float-soft" style="animation-delay: 1.2s;"><span class="text-6xl">🥕</span></div>

    <div class="container-shell relative py-14 sm:py-16">
        <div class="grid items-center gap-10 lg:grid-cols-2">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-orange-200 bg-orange-50 px-4 py-1 text-xs font-semibold uppercase tracking-wide text-orange-700">
                    <span class="inline-flex h-2 w-2 rounded-full bg-orange-500"></span>
                    Nutrition center
                </span>
                <h1 class="mt-5 text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl">Feeding guide for every life stage and species.</h1>
                <p class="mt-6 max-w-xl text-base leading-7 text-slate-600 sm:text-lg">Modern meal timelines, healthy vs unhealthy choices, hydration visuals, and practical nutrition tips.</p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="#feeding-library" class="btn-primary">Explore Nutrition</a>
                    <a href="#food-warnings" class="btn-secondary">View Food Warnings</a>
                </div>
            </div>
            <div class="rounded-[2rem] border border-slate-200 bg-white/70 p-3 shadow-[0_30px_60px_-45px_rgba(15,23,42,0.5)] backdrop-blur">
                <img class="h-72 w-full rounded-[1.75rem] object-cover sm:h-96" src="https://images.unsplash.com/photo-1586671267731-da2cf3ceeb80?auto=format&fit=crop&w=1600&q=80" alt="Pet food bowls">
            </div>
        </div>
    </div>
</section>

<section id="feeding-library" class="bg-slate-50 py-14 sm:py-16">
    <div class="container-shell space-y-10">
        <div class="text-center">
            <h2 class="section-title">Feeding Library</h2>
            <p class="section-copy mx-auto max-w-2xl">Choose an animal type to see age-based diet plans, meal timing, and nutrition charts.</p>
        </div>

        <x-frontend.animal-tabs>
            <!-- DOGS -->
            <div x-show="active === 'dogs'" x-transition.opacity.duration.200ms class="space-y-8">
                <div class="grid gap-6 lg:grid-cols-3">
                    <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <p class="text-sm font-semibold text-orange-700">Puppies</p>
                        <h3 class="mt-2 text-lg font-semibold text-slate-900">Growth-focused meals</h3>
                        <p class="mt-2 text-sm text-slate-600">3–4 meals/day, high protein, calcium-balanced puppy formula.</p>
                        <div class="mt-4 rounded-2xl bg-slate-50 p-4">
                            <p class="text-xs font-semibold text-slate-500">Meal timeline</p>
                            <p class="mt-2 text-sm text-slate-700">7:00 AM • 12:00 PM • 5:00 PM • 9:00 PM</p>
                        </div>
                    </article>

                    <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <p class="text-sm font-semibold text-orange-700">Adult Dogs</p>
                        <h3 class="mt-2 text-lg font-semibold text-slate-900">Balanced maintenance</h3>
                        <p class="mt-2 text-sm text-slate-600">2 meals/day with stable portions based on activity and weight.</p>
                        <div class="mt-4 rounded-2xl bg-slate-50 p-4">
                            <p class="text-xs font-semibold text-slate-500">Meal timeline</p>
                            <p class="mt-2 text-sm text-slate-700">8:00 AM • 7:00 PM</p>
                        </div>
                    </article>

                    <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <p class="text-sm font-semibold text-orange-700">Senior Dogs</p>
                        <h3 class="mt-2 text-lg font-semibold text-slate-900">Gentle digestion plan</h3>
                        <p class="mt-2 text-sm text-slate-600">2 smaller meals/day, joint-support formula, easy-to-digest ingredients.</p>
                        <div class="mt-4 rounded-2xl bg-slate-50 p-4">
                            <p class="text-xs font-semibold text-slate-500">Meal timeline</p>
                            <p class="mt-2 text-sm text-slate-700">8:30 AM • 6:30 PM</p>
                        </div>
                    </article>
                </div>

                <div class="grid gap-6 lg:grid-cols-2">
                    <article class="rounded-3xl border border-emerald-200 bg-emerald-50/40 p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-emerald-800">Healthy foods</h3>
                        <ul class="mt-4 space-y-2 text-sm text-emerald-800">
                            <li>✓ Lean chicken / fish</li>
                            <li>✓ Pumpkin, carrot, green beans</li>
                            <li>✓ Plain rice (for temporary upset tummy)</li>
                        </ul>
                    </article>
                    <article class="rounded-3xl border border-red-200 bg-red-50/40 p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-red-800">Unhealthy choices</h3>
                        <ul class="mt-4 space-y-2 text-sm text-red-800">
                            <li>• Spicy/oily leftovers</li>
                            <li>• Sugary snacks</li>
                            <li>• Highly processed meat products</li>
                        </ul>
                    </article>
                </div>

                <!-- Nutrition + water visuals -->
                <div class="grid gap-6 lg:grid-cols-2">
                    <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-slate-900">Dog nutrition chart</h3>
                        <p class="mt-2 text-sm text-slate-600">Approximate balanced plate guide.</p>
                        <div class="mt-5 space-y-4">
                            <div>
                                <div class="mb-1 flex items-center justify-between text-xs font-semibold text-slate-600"><span>Protein</span><span>40%</span></div>
                                <div class="h-2 rounded-full bg-slate-100"><div class="progress-fill h-2 rounded-full bg-orange-500" style="--target:40%; width:40%;"></div></div>
                            </div>
                            <div>
                                <div class="mb-1 flex items-center justify-between text-xs font-semibold text-slate-600"><span>Carbs</span><span>30%</span></div>
                                <div class="h-2 rounded-full bg-slate-100"><div class="progress-fill h-2 rounded-full bg-orange-400" style="--target:30%; width:30%;"></div></div>
                            </div>
                            <div>
                                <div class="mb-1 flex items-center justify-between text-xs font-semibold text-slate-600"><span>Fats</span><span>20%</span></div>
                                <div class="h-2 rounded-full bg-slate-100"><div class="progress-fill h-2 rounded-full bg-amber-400" style="--target:20%; width:20%;"></div></div>
                            </div>
                            <div>
                                <div class="mb-1 flex items-center justify-between text-xs font-semibold text-slate-600"><span>Fiber</span><span>10%</span></div>
                                <div class="h-2 rounded-full bg-slate-100"><div class="progress-fill h-2 rounded-full bg-lime-500" style="--target:10%; width:10%;"></div></div>
                            </div>
                        </div>
                    </article>

                    <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-slate-900">Water intake visual</h3>
                        <p class="mt-2 text-sm text-slate-600">General guideline: 50–70 ml/kg/day (depends on food and weather).</p>
                        <div class="mt-6">
                            <div class="relative h-40 w-24 rounded-b-3xl rounded-t-xl border border-slate-200 bg-slate-50 p-2">
                                <div class="absolute inset-x-2 bottom-2 h-[68%] rounded-b-2xl rounded-t-md bg-gradient-to-t from-cyan-500 to-cyan-300"></div>
                            </div>
                            <p class="mt-3 text-sm text-slate-600">Target hydration zone: <span class="font-semibold text-slate-900">~70%</span></p>
                        </div>
                    </article>
                </div>
            </div>

            <!-- CATS -->
            <div x-show="active === 'cats'" x-transition.opacity.duration.200ms class="space-y-6">
                <div class="grid gap-6 lg:grid-cols-2">
                    <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <h3 class="text-lg font-semibold text-slate-900">Wet vs Dry food balance</h3>
                        <p class="mt-2 text-sm text-slate-600">Wet food supports hydration; dry food supports convenience and dental texture.</p>
                        <div class="mt-5 space-y-4">
                            <div>
                                <div class="mb-1 flex items-center justify-between text-xs font-semibold text-slate-600"><span>Wet Food</span><span>60%</span></div>
                                <div class="h-2 rounded-full bg-slate-100"><div class="progress-fill h-2 rounded-full bg-orange-500" style="--target:60%; width:60%;"></div></div>
                            </div>
                            <div>
                                <div class="mb-1 flex items-center justify-between text-xs font-semibold text-slate-600"><span>Dry Food</span><span>40%</span></div>
                                <div class="h-2 rounded-full bg-slate-100"><div class="progress-fill h-2 rounded-full bg-orange-300" style="--target:40%; width:40%;"></div></div>
                            </div>
                        </div>
                    </article>
                    <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <h3 class="text-lg font-semibold text-slate-900">Portion control timeline</h3>
                        <ul class="mt-4 space-y-2 text-sm text-slate-700">
                            <li>✓ Morning: protein-rich meal</li>
                            <li>✓ Evening: measured second meal</li>
                            <li>✓ Treats: max 10% of calories</li>
                            <li>✓ Fresh water all day</li>
                        </ul>
                    </article>
                </div>
            </div>

            <!-- BIRDS -->
            <div x-show="active === 'birds'" x-transition.opacity.duration.200ms class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                <x-frontend.info-card icon="🫘" title="Seeds vs Pellets" description="Pellets should be main diet; seeds are limited treats." />
                <x-frontend.info-card icon="🍎" title="Fruits Allowed" description="Apple, banana, berries in small amounts. Avoid pits/seeds." />
                <x-frontend.info-card icon="💧" title="Water Hygiene" description="Change daily; wash bowls to prevent bacterial growth." />
            </div>

            <!-- RABBITS -->
            <div x-show="active === 'rabbits'" x-transition.opacity.duration.200ms class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                <x-frontend.info-card icon="🌾" title="Hay Priority" description="70–80% of diet should be quality hay for digestion and teeth." />
                <x-frontend.info-card icon="🥬" title="Vegetable List" description="Romaine, parsley, cilantro. Introduce slowly and monitor stool." />
                <x-frontend.info-card icon="⚖️" title="Pellet Control" description="Small measured pellets; avoid sugary mixes and excess fruit." />
            </div>
        </x-frontend.animal-tabs>

        <!-- WARNING CARDS -->
        <div id="food-warnings" class="rounded-3xl border border-red-200 bg-red-50 p-6 sm:p-8">
            <h2 class="text-2xl font-bold text-red-800">Food Warning Cards</h2>
            <p class="mt-2 text-sm text-red-800/80">These can be dangerous for many pets. Contact a vet immediately if ingested.</p>

            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                <article class="rounded-2xl bg-white p-4 shadow-sm border border-red-100">
                    <p class="text-sm font-semibold text-slate-900">🍫 Chocolate</p>
                    <p class="mt-1 text-xs text-slate-600">Toxic compounds can affect heart and nervous system.</p>
                </article>
                <article class="rounded-2xl bg-white p-4 shadow-sm border border-red-100">
                    <p class="text-sm font-semibold text-slate-900">🍇 Grapes</p>
                    <p class="mt-1 text-xs text-slate-600">Can trigger kidney issues in dogs.</p>
                </article>
                <article class="rounded-2xl bg-white p-4 shadow-sm border border-red-100">
                    <p class="text-sm font-semibold text-slate-900">🧅 Onion</p>
                    <p class="mt-1 text-xs text-slate-600">Damages red blood cells in dogs/cats.</p>
                </article>
                <article class="rounded-2xl bg-white p-4 shadow-sm border border-red-100">
                    <p class="text-sm font-semibold text-slate-900">🧂 Excess Salt</p>
                    <p class="mt-1 text-xs text-slate-600">May cause dehydration and electrolyte imbalance.</p>
                </article>
                <article class="rounded-2xl bg-white p-4 shadow-sm border border-red-100">
                    <p class="text-sm font-semibold text-slate-900">🥫 Processed Food</p>
                    <p class="mt-1 text-xs text-slate-600">Too much sodium, fat, and additives for pets.</p>
                </article>
            </div>
        </div>
    </div>
</section>
@endsection
