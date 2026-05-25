<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'PetPal') }} - @yield('title', 'Find Your Best Friend')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Tailwind CDN fallback so UI always renders -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .container-shell { max-width: 80rem; margin-left: auto; margin-right: auto; padding-left: 1rem; padding-right: 1rem; }
        @media (min-width: 640px) { .container-shell { padding-left: 1.5rem; padding-right: 1.5rem; } }
        @media (min-width: 1024px) { .container-shell { padding-left: 2rem; padding-right: 2rem; } }
        .btn-primary { display: inline-flex; align-items: center; justify-content: center; border-radius: .75rem; background: linear-gradient(135deg, #fb923c, #f97316); color: #fff; padding: .75rem 1.5rem; font-weight: 600; transition: all .25s ease; box-shadow: 0 14px 30px -16px rgba(249, 115, 22, .75); }
        .btn-primary:hover { transform: translateY(-2px); filter: brightness(1.03); box-shadow: 0 20px 38px -20px rgba(249, 115, 22, .85); }
        .btn-secondary { display: inline-flex; align-items: center; justify-content: center; border-radius: .75rem; border: 1px solid #cbd5e1; background: #fff; color: #334155; padding: .75rem 1.5rem; font-weight: 600; transition: all .25s ease; }
        .btn-secondary:hover { transform: translateY(-2px); border-color: #94a3b8; color: #0f172a; box-shadow: 0 12px 26px -16px rgba(15, 23, 42, .45); }
        .fx-reveal { opacity: 0; transform: translateY(12px); transition: opacity .65s ease, transform .65s ease; }
        .fx-reveal.is-visible { opacity: 1; transform: translateY(0); }
        .fx-parallax { transform: translateY(var(--pp-parallax, 0px)); transition: transform .14s linear; }
        body.pp-loading main { opacity: 0; transform: translateY(6px); }
        body main { transition: opacity .45s ease, transform .45s ease; }
    </style>
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

</head>
<body class="font-sans antialiased pp-loading">
    <!-- Global decorative layers -->
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        <div class="fx-parallax absolute -left-24 top-24 h-80 w-80 rounded-full bg-orange-200/30 blur-3xl" data-parallax-speed="0.06"></div>
        <div class="fx-parallax absolute right-[-6rem] top-40 h-96 w-96 rounded-full bg-orange-100/40 blur-3xl" data-parallax-speed="0.1"></div>
        <div class="fx-parallax absolute left-1/2 top-[60%] h-[28rem] w-[28rem] -translate-x-1/2 rounded-full bg-amber-100/35 blur-3xl" data-parallax-speed="0.04"></div>
        <div class="fx-parallax absolute left-16 top-[35%] text-orange-300/20" data-parallax-speed="0.12"><span class="text-7xl">🐾</span></div>
        <div class="fx-parallax absolute right-20 top-[55%] text-orange-300/20" data-parallax-speed="0.08"><span class="text-7xl">🐾</span></div>
    </div>
    <!-- Navbar -->
    <nav
        x-data="{
            open: false,
            scrolled: false,
            init() {
                const onScroll = () => this.scrolled = window.scrollY > 8;
                onScroll();
                window.addEventListener('scroll', onScroll, { passive: true });
            }
        }"
        class="sticky top-0 z-50"
    >
        <div
            class="transition-all duration-300"
            :class="scrolled ? 'bg-white/70 backdrop-blur-xl shadow-[0_12px_30px_-20px_rgba(15,23,42,0.35)] border-b border-slate-200' : 'bg-white border-b border-slate-200'"
        >
            <div class="container-shell">
                <div class="flex h-20 items-center justify-between">
                    <div class="flex items-center gap-6">
                        <!-- Logo -->
                        <a href="{{ route('home') }}" class="group flex items-center gap-2">
                            <span class="relative inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-orange-100 text-orange-600 transition group-hover:-translate-y-0.5 group-hover:shadow-md">
                                <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm-2.5-4c.83 0 1.5-.67 1.5-1.5S10.33 13 9.5 13 8 13.67 8 14.5 8.67 16 9.5 16zm5 0c.83 0 1.5-.67 1.5-1.5S15.33 13 14.5 13 13 13.67 13 14.5 13.67 16 14.5 16zM12 6c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/></svg>
                            </span>
                            <span class="text-xl font-extrabold tracking-tight text-slate-900">
                                PetPal
                            </span>
                        </a>

                        <!-- Navigation Links (desktop) -->
                        <div class="hidden lg:flex lg:items-center lg:gap-1">
                            @php
                                $navItems = [
                                    ['label' => 'Home', 'route' => 'home', 'match' => 'home'],
                                    ['label' => 'Adopt', 'route' => 'pets.index', 'match' => 'pets.*'],
                                    ['label' => 'Breeds', 'route' => 'breeds.index', 'match' => 'breeds.*'],
                                    ['label' => 'Behavior', 'route' => 'behavior', 'match' => 'behavior'],
                                    ['label' => 'Pet Care', 'route' => 'pet-care', 'match' => 'pet-care'],
                                    ['label' => 'Feeding', 'route' => 'feeding', 'match' => 'feeding'],
                                    ['label' => 'Training', 'route' => 'training', 'match' => 'training'],
                                    ['label' => 'My Applications', 'route' => 'adoptions.index', 'match' => 'adoptions.*'],
                                ];
                            @endphp

                            @foreach($navItems as $item)
                                @php $isActive = request()->routeIs($item['match']); @endphp
                                <a
                                    href="{{ route($item['route']) }}"
                                    class="relative rounded-xl px-3 py-2 text-sm font-semibold transition"
                                    @class([
                                        'text-slate-900' => $isActive,
                                        'text-slate-600 hover:text-slate-900 hover:bg-slate-100' => !$isActive,
                                    ])
                                >
                                    <span class="relative z-10">{{ $item['label'] }}</span>
                                    <span
                                        aria-hidden="true"
                                        class="pointer-events-none absolute inset-x-3 bottom-1 h-0.5 origin-left rounded-full bg-gradient-to-r from-orange-400 to-orange-600 transition"
                                        @class([$isActive ? 'scale-x-100 opacity-100' : 'scale-x-0 opacity-0 group-hover:scale-x-100 group-hover:opacity-100'])
                                    ></span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="hidden lg:flex lg:items-center lg:gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">Log in</a>
                            <a href="{{ route('register') }}" class="btn-secondary">Register</a>
                        @endauth
                        <a href="{{ route('pets.index') }}" class="btn-primary relative overflow-hidden">
                            <span class="relative z-10">Adopt Now</span>
                        </a>
                    </div>

                    <!-- Mobile button -->
                    <div class="lg:hidden">
                        <button
                            type="button"
                            @click="open = !open"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white p-2 text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
                            aria-label="Open menu"
                        >
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path :class="{'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                <path :class="{'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile menu -->
        <div x-show="open" x-transition.opacity.duration.150ms class="lg:hidden">
            <div class="border-b border-slate-200 bg-white/90 backdrop-blur-xl">
                <div class="container-shell py-4">
                    <div class="grid gap-2">
                        @foreach($navItems as $item)
                            <a
                                href="{{ route($item['route']) }}"
                                class="flex items-center justify-between rounded-xl px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100"
                            >
                                <span>{{ $item['label'] }}</span>
                                <span class="text-slate-400">→</span>
                            </a>
                        @endforeach
                    </div>
                    <div class="mt-4 grid gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn-secondary w-full">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="btn-secondary w-full">Log in</a>
                            <a href="{{ route('register') }}" class="btn-secondary w-full">Register</a>
                        @endauth
                        <a href="{{ route('pets.index') }}" class="btn-primary w-full">Adopt Now</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="mt-16 border-t border-slate-200 bg-white">
        <div class="relative overflow-hidden">
            <!-- Decorative pet-themed background -->
            <div class="pointer-events-none absolute -left-24 -top-24 h-72 w-72 rounded-full bg-orange-200/40 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-28 -right-24 h-80 w-80 rounded-full bg-orange-100/60 blur-3xl"></div>
            <svg class="pointer-events-none absolute left-1/2 top-10 h-56 w-56 -translate-x-1/2 opacity-[0.06]" viewBox="0 0 200 200" fill="none" aria-hidden="true">
                <path fill="currentColor" class="text-orange-600" d="M70 120c-8 0-14 7-14 15 0 7 6 13 14 13s14-6 14-13c0-8-6-15-14-15zm60 0c-8 0-14 7-14 15 0 7 6 13 14 13s14-6 14-13c0-8-6-15-14-15zM100 40c-10 0-18 8-18 18s8 18 18 18 18-8 18-18-8-18-18-18zm-34 42c-9 0-16 8-16 17s7 16 16 16 16-7 16-16-7-17-16-17zm68 0c-9 0-16 8-16 17s7 16 16 16 16-7 16-16-7-17-16-17z"/>
            </svg>

            <div class="container-shell py-14">
                <div class="grid gap-10 lg:grid-cols-12">
                    <!-- Brand -->
                    <div class="space-y-4 lg:col-span-4">
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-2">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-orange-100 text-orange-600">
                                <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/></svg>
                            </span>
                            <span class="text-xl font-extrabold tracking-tight text-slate-900">PetPal</span>
                        </a>
                        <p class="text-sm leading-6 text-slate-600">
                            A friendly adoption platform built on trust. Discover pets, learn care basics, and bring home a lifelong companion.
                        </p>

                        <div class="flex items-center gap-3">
                            <a href="#" class="group inline-flex h-11 w-11 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 shadow-sm transition hover:-translate-y-0.5 hover:border-orange-200 hover:bg-orange-50 hover:text-orange-700 hover:shadow-md" aria-label="Facebook">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.5 22v-8h2.7l.4-3H13.5V9.1c0-.9.2-1.5 1.6-1.5h1.6V5c-.8-.1-1.8-.2-2.8-.2-2.8 0-4.7 1.7-4.7 4.9V11H7v3h2.6v8h3.9z"/></svg>
                            </a>
                            <a href="#" class="group inline-flex h-11 w-11 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 shadow-sm transition hover:-translate-y-0.5 hover:border-orange-200 hover:bg-orange-50 hover:text-orange-700 hover:shadow-md" aria-label="Instagram">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 2h10a5 5 0 015 5v10a5 5 0 01-5 5H7a5 5 0 01-5-5V7a5 5 0 015-5zm10 2H7a3 3 0 00-3 3v10a3 3 0 003 3h10a3 3 0 003-3V7a3 3 0 00-3-3zm-5 4.5A5.5 5.5 0 1112 19.5 5.5 5.5 0 0112 8.5zm0 2A3.5 3.5 0 1015.5 14 3.5 3.5 0 0012 10.5zM18 6.8a1.2 1.2 0 11-1.2 1.2A1.2 1.2 0 0118 6.8z"/></svg>
                            </a>
                            <a href="#" class="group inline-flex h-11 w-11 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 shadow-sm transition hover:-translate-y-0.5 hover:border-orange-200 hover:bg-orange-50 hover:text-orange-700 hover:shadow-md" aria-label="Twitter">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.9 2H22l-6.7 7.6L23 22h-6.2l-4.9-6.3L6.3 22H2l7.2-8.2L1 2h6.4l4.4 5.7L18.9 2zm-1.1 18h1.7L6.5 3.9H4.7L17.8 20z"/></svg>
                            </a>
                        </div>
                    </div>

                    <!-- Newsletter -->
                    <div class="rounded-3xl border border-slate-200 bg-white/70 p-6 shadow-sm backdrop-blur lg:col-span-4">
                        <h3 class="text-lg font-semibold text-slate-900">Get pet care tips</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">Monthly bite-sized guides for feeding, training, and new pet parent routines.</p>
                        <form class="mt-4 flex flex-col gap-3 sm:flex-row">
                            <input
                                type="email"
                                placeholder="Enter your email"
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-orange-500 focus:outline-none"
                            />
                            <button type="button" class="btn-primary whitespace-nowrap">
                                Subscribe
                            </button>
                        </form>
                        <p class="mt-3 text-xs text-slate-500">No spam. Unsubscribe anytime.</p>
                    </div>

                    <!-- Links -->
                    <div class="grid gap-10 sm:grid-cols-2 lg:col-span-4">
                        <div>
                            <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-900">Explore</h3>
                            <ul class="mt-4 space-y-2 text-sm text-slate-600">
                                <li><a class="transition hover:text-orange-600" href="{{ route('pets.index') }}">Find a Pet</a></li>
                                <li><a class="transition hover:text-orange-600" href="{{ route('breeds.index') }}">Breeds</a></li>
                                <li><a class="transition hover:text-orange-600" href="{{ route('behavior') }}">Behavior</a></li>
                                <li><a class="transition hover:text-orange-600" href="{{ route('pet-care') }}">Pet Care</a></li>
                            </ul>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-900">Contact</h3>
                            <ul class="mt-4 space-y-2 text-sm text-slate-600">
                                <li><span class="font-semibold text-slate-800">Email:</span> support@petpal.com</li>
                                <li><span class="font-semibold text-slate-800">Phone:</span> +1 234 567 890</li>
                                <li><a class="transition hover:text-orange-600" href="{{ route('blogs.index') }}">Pet Care Blog</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-slate-200 pt-8 text-sm text-slate-500 sm:flex-row">
                    <p>&copy; {{ date('Y') }} PetPal. All rights reserved.</p>
                    <div class="flex items-center gap-4">
                        <a href="#" class="transition hover:text-orange-600">Privacy</a>
                        <span class="text-slate-300">•</span>
                        <a href="#" class="transition hover:text-orange-600">Terms</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.body.classList.remove('pp-loading');

            const sections = Array.from(document.querySelectorAll('main section'));
            sections.forEach((el, i) => {
                if (!el.classList.contains('fx-reveal')) {
                    el.classList.add('fx-reveal');
                    el.style.transitionDelay = `${Math.min(i * 35, 180)}ms`;
                }
            });

            const revealNodes = Array.from(document.querySelectorAll('.fx-reveal'));
            const revealObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('is-visible');
                    revealObserver.unobserve(entry.target);
                });
            }, { threshold: 0.14 });
            revealNodes.forEach((n) => revealObserver.observe(n));

            const parallaxNodes = Array.from(document.querySelectorAll('[data-parallax-speed]'));
            const onScroll = () => {
                const y = window.scrollY || 0;
                parallaxNodes.forEach((el) => {
                    const speed = Number(el.getAttribute('data-parallax-speed') || 0);
                    el.style.setProperty('--pp-parallax', `${Math.round(y * speed)}px`);
                });
            };
            onScroll();
            window.addEventListener('scroll', onScroll, { passive: true });
        });
    </script>
</body>
</html>
