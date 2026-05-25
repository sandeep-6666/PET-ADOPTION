@extends('layouts.frontend')

@section('title', 'Welcome')

@section('content')

<style>
    @keyframes floaty { 0%,100% { transform: translateY(0) } 50% { transform: translateY(-10px) } }
    @keyframes floaty2 { 0%,100% { transform: translateY(0) } 50% { transform: translateY(12px) } }
    .floaty { animation: floaty 6s ease-in-out infinite; }
    .floaty2 { animation: floaty2 7s ease-in-out infinite; }
    .reveal { opacity: 0; transform: translateY(14px); transition: opacity 600ms ease, transform 600ms ease; }
    .reveal.is-in { opacity: 1; transform: translateY(0); }
    .hero-anim-bg {
        background: radial-gradient(900px circle at 10% 10%, rgba(249,115,22,.18), transparent 40%),
                    radial-gradient(900px circle at 90% 20%, rgba(249,115,22,.14), transparent 45%),
                    radial-gradient(800px circle at 50% 100%, rgba(251,146,60,.18), transparent 45%);
    }
    .wave-divider { display:block; width:100%; height:auto; }
</style>

<!-- HERO (premium, layered) -->
<section class="relative overflow-hidden bg-white">
    <div class="hero-anim-bg absolute inset-0"></div>
    <div class="pointer-events-none absolute -left-24 -top-24 h-72 w-72 rounded-full bg-orange-200/40 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-orange-100/70 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 left-1/2 h-96 w-96 -translate-x-1/2 rounded-full bg-orange-100/70 blur-3xl"></div>

    <!-- Floating paw prints -->
    <div class="pointer-events-none absolute left-10 top-24 hidden text-orange-300/40 lg:block floaty">
        <span class="text-5xl">🐾</span>
    </div>
    <div class="pointer-events-none absolute right-16 top-28 hidden text-orange-300/30 lg:block floaty2">
        <span class="text-6xl">🐾</span>
    </div>

    <div class="container-shell relative py-14 sm:py-16 lg:py-20">
        <div class="grid items-center gap-12 lg:grid-cols-2">
            <div class="reveal">
                <span class="inline-flex items-center gap-2 rounded-full border border-orange-200 bg-orange-50 px-4 py-1 text-xs font-semibold uppercase tracking-wide text-orange-700">
                    <span class="inline-flex h-2 w-2 rounded-full bg-orange-500"></span>
                    Verified adoption, simplified
                </span>
                <h1 class="mt-5 text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl lg:text-6xl">
                    Meet your new best friend — <span class="text-orange-600">today</span>.
                </h1>
                <p class="mt-6 max-w-xl text-base leading-7 text-slate-600 sm:text-lg">
                    PetPal helps you discover lovable pets from verified shelters, understand care basics, and adopt with confidence — all in one place.
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <a href="#featured-pets" class="btn-primary group relative overflow-hidden">
                        <span class="relative z-10">Explore Featured Pets</span>
                        <span class="pointer-events-none absolute inset-0 opacity-0 transition duration-300 group-hover:opacity-100"
                              style="background: radial-gradient(600px circle at 30% 20%, rgba(255,255,255,.25), transparent 40%);"></span>
                    </a>
                    <a href="{{ route('breeds.index') }}" class="btn-secondary group">
                        Browse Breeds
                        <span class="ml-1 transition group-hover:translate-x-0.5">→</span>
                    </a>
                </div>

                <!-- quick stats row -->
                <div class="mt-10 grid grid-cols-2 gap-4 sm:grid-cols-4">
                    <div class="rounded-2xl border border-slate-200 bg-white/70 p-4 shadow-sm backdrop-blur">
                        <p class="text-sm text-slate-500">Pets adopted</p>
                        <p class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900"><span class="counter" data-target="500">0</span>+</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white/70 p-4 shadow-sm backdrop-blur">
                        <p class="text-sm text-slate-500">Shelters</p>
                        <p class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900"><span class="counter" data-target="120">0</span>+</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white/70 p-4 shadow-sm backdrop-blur">
                        <p class="text-sm text-slate-500">Happy families</p>
                        <p class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900"><span class="counter" data-target="300">0</span>+</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white/70 p-4 shadow-sm backdrop-blur">
                        <p class="text-sm text-slate-500">Support</p>
                        <p class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900">24/7</p>
                    </div>
                </div>
            </div>

            <!-- floating pet imagery cluster -->
            <div class="relative reveal">
                <div class="absolute -left-6 -top-6 h-24 w-24 rounded-full bg-orange-200/50 blur-2xl"></div>
                <div class="absolute -bottom-10 -right-8 h-28 w-28 rounded-full bg-orange-100/60 blur-2xl"></div>

                <div class="relative rounded-[2rem] border border-slate-200 bg-white/70 p-3 shadow-[0_30px_60px_-40px_rgba(15,23,42,0.45)] backdrop-blur">
                    <img class="h-80 w-full rounded-[1.75rem] object-cover sm:h-[26rem]" src="https://images.unsplash.com/photo-1543466835-00a7907e9de1?auto=format&fit=crop&w=1600&q=80" alt="Happy dog waiting for adoption">
                </div>

                <div class="absolute -left-4 bottom-10 hidden w-52 rounded-2xl border border-slate-200 bg-white/80 p-3 shadow-lg backdrop-blur lg:block floaty">
                    <img class="h-28 w-full rounded-xl object-cover" src="https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?auto=format&fit=crop&w=800&q=80" alt="Cat">
                    <p class="mt-2 text-sm font-semibold text-slate-900">Calm companions</p>
                    <p class="text-xs text-slate-500">Perfect for cozy homes</p>
                </div>

                <div class="absolute -right-4 top-12 hidden w-56 rounded-2xl border border-slate-200 bg-white/80 p-3 shadow-lg backdrop-blur lg:block floaty2">
                    <img class="h-28 w-full rounded-xl object-cover" src="https://images.unsplash.com/photo-1452570053594-1b985d6ea890?auto=format&fit=crop&w=800&q=80" alt="Bird">
                    <p class="mt-2 text-sm font-semibold text-slate-900">Bright & social</p>
                    <p class="text-xs text-slate-500">Bird-friendly guides</p>
                </div>
            </div>
        </div>
    </div>

    <!-- wave divider -->
    <svg class="wave-divider text-slate-50" viewBox="0 0 1440 120" fill="currentColor" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="M0,64L60,58.7C120,53,240,43,360,48C480,53,600,75,720,85.3C840,96,960,96,1080,85.3C1200,75,1320,53,1380,42.7L1440,32L1440,120L1380,120C1320,120,1200,120,1080,120C960,120,840,120,720,120C600,120,480,120,360,120C240,120,120,120,60,120L0,120Z"></path>
    </svg>
</section>

<!-- CATEGORIES -->
<section class="bg-slate-50 py-14 sm:py-16">
    <div class="container-shell">
        <div class="flex flex-wrap items-end justify-between gap-4 reveal">
            <div>
                <h2 class="section-title">Browse by Category</h2>
                <p class="section-copy max-w-2xl">Quickly find the kind of companion you’re looking for — with curated care support.</p>
            </div>
            <a href="{{ route('pets.index') }}" class="btn-secondary">Browse All Pets</a>
        </div>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <x-frontend.category-card title="Dogs" description="Playful, loyal, and ready for adventures." image="https://images.unsplash.com/photo-1517849845537-4d257902454a?auto=format&fit=crop&w=900&q=80" />
            <x-frontend.category-card title="Cats" description="Calm companions for cozy, modern homes." image="https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?auto=format&fit=crop&w=900&q=80" />
            <x-frontend.category-card title="Birds" description="Bright energy with chirpy personalities." image="https://images.unsplash.com/photo-1452570053594-1b985d6ea890?auto=format&fit=crop&w=900&q=80" />
            <x-frontend.category-card title="Rabbits" description="Gentle friends for indoor families." image="https://images.unsplash.com/photo-1583301286816-f4f05e1e8b25?auto=format&fit=crop&w=900&q=80" />
        </div>
    </div>
</section>

<!-- FEATURED PETS CAROUSEL -->
<section id="featured-pets" class="bg-white py-14 sm:py-16">
    <div class="container-shell">
        <div class="flex flex-wrap items-end justify-between gap-4 reveal">
            <div>
                <h2 class="section-title">Featured Pets</h2>
                <p class="section-copy max-w-2xl">Handpicked profiles with lovable personalities — swipe through and meet your match.</p>
            </div>
            <div class="flex items-center gap-2">
                <button id="petsPrev" type="button" class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md" aria-label="Previous">
                    ←
                </button>
                <button id="petsNext" type="button" class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md" aria-label="Next">
                    →
                </button>
            </div>
        </div>

        <div id="petsCarousel" class="mt-10 flex snap-x snap-mandatory gap-6 overflow-x-auto pb-4 [-webkit-overflow-scrolling:touch]">
            @foreach($pets as $pet)
                <div class="min-w-[85%] snap-start sm:min-w-[45%] lg:min-w-[30%] xl:min-w-[24%] reveal">
                    <x-frontend.pet-card :pet="$pet" />
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ADOPTION PROCESS TIMELINE -->
<section class="relative bg-slate-50 py-14 sm:py-16">
    <div class="container-shell">
        <div class="text-center reveal">
            <h2 class="section-title">Adoption Process</h2>
            <p class="section-copy mx-auto max-w-2xl">A modern, guided flow — simple steps with full clarity at every stage.</p>
        </div>

        <div class="mt-12 grid gap-6 lg:grid-cols-4">
            @php
                $steps = [
                    ['n' => 1, 'icon' => '🔎', 'title' => 'Browse Pets', 'copy' => 'Filter by type, age, and temperament to find a perfect match.'],
                    ['n' => 2, 'icon' => '🤝', 'title' => 'Meet Your Pet', 'copy' => 'Review details and connect with shelters for a smooth intro.'],
                    ['n' => 3, 'icon' => '📝', 'title' => 'Submit Request', 'copy' => 'Send an adoption request and share basic info about your home.'],
                    ['n' => 4, 'icon' => '🏡', 'title' => 'Bring Home', 'copy' => 'Finalize details and welcome your friend with confidence.'],
                ];
            @endphp
            @foreach($steps as $step)
                <article class="reveal relative overflow-hidden rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <div class="absolute -right-10 -top-10 h-28 w-28 rounded-full bg-orange-100/80 blur-2xl"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between">
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-orange-100 text-xl">{{ $step['icon'] }}</span>
                            <span class="text-sm font-semibold text-orange-600">Step {{ $step['n'] }}</span>
                        </div>
                        <h3 class="mt-4 text-lg font-semibold text-slate-900">{{ $step['title'] }}</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ $step['copy'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<!-- TESTIMONIALS -->
<section class="bg-white py-14 sm:py-16" id="contact">
    <div class="container-shell">
        <div class="text-center reveal">
            <h2 class="section-title">Loved by Pet Parents</h2>
            <p class="section-copy mx-auto max-w-2xl">Trusted, warm, and beginner-friendly — here’s what families say.</p>
        </div>

        <div class="mt-12 grid gap-6 md:grid-cols-3">
            <article class="reveal rounded-3xl border border-slate-200 bg-orange-50/40 p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                <div class="flex items-center gap-3">
                    <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=200&q=80" class="h-12 w-12 rounded-full object-cover" alt="Aisha">
                    <div>
                        <p class="font-semibold text-slate-900">Aisha</p>
                        <p class="text-xs text-slate-500">Adopted Luna</p>
                    </div>
                </div>
                <p class="mt-4 text-amber-400">★★★★★</p>
                <p class="mt-2 text-sm leading-6 text-slate-700">“Everything was organized and easy. We felt supported from discovery to adoption day.”</p>
            </article>

            <article class="reveal rounded-3xl border border-slate-200 bg-orange-50/40 p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                <div class="flex items-center gap-3">
                    <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=200&q=80" class="h-12 w-12 rounded-full object-cover" alt="Rohit">
                    <div>
                        <p class="font-semibold text-slate-900">Rohit</p>
                        <p class="text-xs text-slate-500">Adopted Max</p>
                    </div>
                </div>
                <p class="mt-4 text-amber-400">★★★★★</p>
                <p class="mt-2 text-sm leading-6 text-slate-700">“Premium feel, clear steps, and lovely profiles. Max is now part of our family.”</p>
            </article>

            <article class="reveal rounded-3xl border border-slate-200 bg-orange-50/40 p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                <div class="flex items-center gap-3">
                    <img src="https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?auto=format&fit=crop&w=200&q=80" class="h-12 w-12 rounded-full object-cover" alt="Neha">
                    <div>
                        <p class="font-semibold text-slate-900">Neha</p>
                        <p class="text-xs text-slate-500">Adopted Daisy</p>
                    </div>
                </div>
                <p class="mt-4 text-amber-400">★★★★★</p>
                <p class="mt-2 text-sm leading-6 text-slate-700">“The care tips are a lifesaver for first-time rabbit parents. Highly recommend.”</p>
            </article>
        </div>
    </div>
</section>

<!-- CARE TIPS (editorial cards) -->
<section class="bg-slate-50 py-14 sm:py-16">
    <div class="container-shell">
        <div class="flex flex-wrap items-end justify-between gap-4 reveal">
            <div>
                <h2 class="section-title">Pet Care Tips</h2>
                <p class="section-copy max-w-2xl">Short reads that make daily care feel simple and achievable.</p>
            </div>
            <a href="{{ route('blogs.index') }}" class="btn-secondary">View All Articles</a>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-3">
            <article class="reveal overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                <img src="https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1200&q=80" class="h-44 w-full object-cover" alt="Puppy training tips">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-slate-900">Puppy Training Tips</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Build routines early with positive reinforcement and short daily sessions.</p>
                    <a href="{{ route('training') }}" class="mt-4 inline-flex text-sm font-semibold text-orange-600 hover:text-orange-700">Read more →</a>
                </div>
            </article>
            <article class="reveal overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                <img src="https://images.unsplash.com/photo-1513245543132-31f507417b26?auto=format&fit=crop&w=1200&q=80" class="h-44 w-full object-cover" alt="Foods toxic to cats">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-slate-900">Foods Toxic to Cats</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Know what to avoid, and keep your cat safe with simple nutrition rules.</p>
                    <a href="{{ route('feeding') }}" class="mt-4 inline-flex text-sm font-semibold text-orange-600 hover:text-orange-700">Read more →</a>
                </div>
            </article>
            <article class="reveal overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                <img src="https://images.unsplash.com/photo-1583301286816-f4f05e1e8b25?auto=format&fit=crop&w=1200&q=80" class="h-44 w-full object-cover" alt="Daily rabbit care">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-slate-900">Daily Rabbit Care</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Hay-first diet, clean habitat, and gentle bonding — made simple.</p>
                    <a href="{{ route('pet-care') }}" class="mt-4 inline-flex text-sm font-semibold text-orange-600 hover:text-orange-700">Read more →</a>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- FINAL CTA -->
<section class="py-14 sm:py-16">
    <div class="container-shell">
        <div class="reveal relative overflow-hidden rounded-[2rem] border border-slate-200 bg-gradient-to-r from-slate-900 to-slate-700 p-10 text-white shadow-[0_30px_80px_-60px_rgba(15,23,42,0.65)]">
            <div class="pointer-events-none absolute -right-20 -top-20 h-64 w-64 rounded-full bg-orange-400/20 blur-3xl"></div>
            <div class="pointer-events-none absolute -left-16 -bottom-16 h-64 w-64 rounded-full bg-orange-300/20 blur-3xl"></div>
            <div class="relative flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-center">
                <div>
                    <h2 class="text-3xl font-extrabold tracking-tight sm:text-4xl">Ready to adopt?</h2>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-200 sm:text-base">Start with featured pets or browse categories. PetPal guides you through each step with clarity.</p>
                </div>
                <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row">
                    <a href="#featured-pets" class="btn-primary">Explore Pets</a>
                    <a href="{{ route('breeds.index') }}" class="btn-secondary">Browse Breeds</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pet Details Modal -->
<div id="petModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/70 p-4">
    <div class="max-h-[90vh] w-full max-w-3xl overflow-y-auto rounded-2xl bg-white p-6 shadow-2xl">
        <div class="flex items-start justify-between">
            <h3 id="modalName" class="text-2xl font-bold text-slate-900"></h3>
            <button id="closeModalBtn" type="button" class="rounded-md px-3 py-1 text-slate-500 hover:bg-slate-100">✕</button>
        </div>
        <img id="modalImage" class="mt-4 h-72 w-full rounded-xl object-cover" src="" alt="Pet image">
        <div class="mt-5 grid gap-4 sm:grid-cols-2">
            <p class="text-sm text-slate-700"><span class="font-semibold">Type:</span> <span id="modalType"></span></p>
            <p class="text-sm text-slate-700"><span class="font-semibold">Age:</span> <span id="modalAge"></span></p>
            <p class="text-sm text-slate-700"><span class="font-semibold">Breed:</span> <span id="modalBreed"></span></p>
            <p class="text-sm text-slate-700"><span class="font-semibold">Location:</span> <span id="modalLocation"></span></p>
            <p class="text-sm text-slate-700 sm:col-span-2"><span class="font-semibold">Health:</span> <span id="modalHealth"></span></p>
        </div>
        <p id="modalDescription" class="mt-4 text-sm leading-7 text-slate-600"></p>
        <div class="mt-6">
            <a href="#contact" class="btn-primary">Contact & Adopt</a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Scroll reveal (lightweight)
    const revealEls = Array.from(document.querySelectorAll('.reveal'));
    const revealObs = new IntersectionObserver((entries) => {
        entries.forEach((e) => {
            if (e.isIntersecting) {
                e.target.classList.add('is-in');
                revealObs.unobserve(e.target);
            }
        });
    }, { threshold: 0.14 });
    revealEls.forEach((el) => revealObs.observe(el));

    // Animated counters (start when visible)
    const counters = Array.from(document.querySelectorAll('.counter'));
    const counterObs = new IntersectionObserver((entries) => {
        entries.forEach((e) => {
            if (!e.isIntersecting) return;
            const el = e.target;
            const target = Number(el.dataset.target || 0);
            const duration = 900;
            const start = performance.now();

            const tick = (now) => {
                const p = Math.min(1, (now - start) / duration);
                const val = Math.floor(target * (0.2 + 0.8 * p));
                el.textContent = String(val);
                if (p < 1) requestAnimationFrame(tick);
                else el.textContent = String(target);
            };
            requestAnimationFrame(tick);
            counterObs.unobserve(el);
        });
    }, { threshold: 0.35 });
    counters.forEach((c) => counterObs.observe(c));

    // Carousel controls
    const carousel = document.getElementById('petsCarousel');
    const prev = document.getElementById('petsPrev');
    const next = document.getElementById('petsNext');
    if (carousel && prev && next) {
        const scrollByCard = (dir) => {
            const firstCard = carousel.querySelector('div');
            const w = firstCard ? firstCard.getBoundingClientRect().width : 320;
            carousel.scrollBy({ left: dir * (w + 24), behavior: 'smooth' });
        };
        prev.addEventListener('click', () => scrollByCard(-1));
        next.addEventListener('click', () => scrollByCard(1));
    }

    // Simple modal for pet details
    const petModal = document.getElementById('petModal');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const modalName = document.getElementById('modalName');
    const modalImage = document.getElementById('modalImage');
    const modalType = document.getElementById('modalType');
    const modalAge = document.getElementById('modalAge');
    const modalBreed = document.getElementById('modalBreed');
    const modalLocation = document.getElementById('modalLocation');
    const modalHealth = document.getElementById('modalHealth');
    const modalDescription = document.getElementById('modalDescription');

    document.querySelectorAll('.open-modal').forEach((button) => {
        button.addEventListener('click', () => {
            modalName.textContent = button.dataset.name;
            modalImage.src = button.dataset.image;
            modalType.textContent = button.dataset.type;
            modalAge.textContent = button.dataset.age;
            modalBreed.textContent = button.dataset.breed;
            modalLocation.textContent = button.dataset.location;
            modalHealth.textContent = button.dataset.health;
            modalDescription.textContent = button.dataset.description;

            petModal.classList.remove('hidden');
            petModal.classList.add('flex');
        });
    });

    function closeModal() {
        petModal.classList.add('hidden');
        petModal.classList.remove('flex');
    }

    closeModalBtn.addEventListener('click', closeModal);
    petModal.addEventListener('click', (event) => {
        if (event.target === petModal) closeModal();
    });

    // Bonus: frontend-only favorite toggle
    document.querySelectorAll('.favorite-btn').forEach((button) => {
        button.addEventListener('click', () => {
            button.classList.toggle('text-red-500');
            button.classList.toggle('scale-110');
        });
    });
</script>
@endpush
@endsection