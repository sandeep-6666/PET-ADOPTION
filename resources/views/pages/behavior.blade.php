@extends('layouts.frontend')

@section('title', 'Pet Behavior')

@section('content')
@php
    $dogBehaviors = [
        [
            'icon' => '🗣️',
            'title' => 'Barking',
            'mood' => ['Alert', 'Excited', 'Stressed'],
            'why' => 'Dogs bark to communicate. It can be a warning, excitement, boredom, or anxiety.',
            'tips' => 'Look for triggers (doorbell, strangers). Reward silence, increase exercise, and teach a “quiet” cue.',
            'dos' => ['Reward calm/quiet moments', 'Give daily exercise + sniff time', 'Use a consistent routine'],
            'donts' => ['Don’t yell (it sounds like joining in)', 'Don’t punish fear barking', 'Don’t ignore boredom needs'],
            'correction' => 'Redirect to a task (sit + treat), reward silence, and desensitize triggers gradually.',
        ],
        [
            'icon' => '⚠️',
            'title' => 'Aggression',
            'mood' => ['Fearful', 'Protective', 'Overstimulated'],
            'why' => 'Aggression often comes from fear, guarding resources, pain, or lack of socialization.',
            'tips' => 'Prioritize safety: avoid triggers, use distance, and consult a trainer or vet for sudden changes.',
            'dos' => ['Create space and reduce pressure', 'Use a muzzle if advised', 'Reward calm disengagement'],
            'donts' => ['Don’t force greetings', 'Don’t punish growling (it’s a warning)', 'Don’t corner the dog'],
            'correction' => 'Management + counterconditioning: pair triggers with high-value treats at a safe distance.',
        ],
        [
            'icon' => '🐕',
            'title' => 'Tail Wagging',
            'mood' => ['Happy', 'Uncertain', 'Aroused'],
            'why' => 'Wagging means arousal—not always friendliness. Whole-body posture matters.',
            'tips' => 'Check ears, body stiffness, and facial tension. A loose body usually means friendly.',
            'dos' => ['Approach calmly', 'Let the dog choose to interact', 'Use gentle voice and space'],
            'donts' => ['Don’t assume wag = safe', 'Don’t rush face-to-face greetings', 'Don’t stare directly'],
            'correction' => 'If unsure, pause and create distance. Ask for a simple cue like “sit” to reset.',
        ],
        [
            'icon' => '⛏️',
            'title' => 'Digging',
            'mood' => ['Bored', 'Playful', 'Hot/Seeking comfort'],
            'why' => 'Digging is instinct. Dogs dig for fun, to cool down, or due to excess energy.',
            'tips' => 'Add exercise and mental games. Provide a “dig box” zone if possible.',
            'dos' => ['Increase walks/play', 'Give puzzle toys', 'Redirect to approved digging spot'],
            'donts' => ['Don’t leave dogs understimulated', 'Don’t punish after the fact', 'Don’t remove all outlets'],
            'correction' => 'Interrupt gently, redirect to toy, and reward. Prevent access to garden areas if needed.',
        ],
        [
            'icon' => '⬆️',
            'title' => 'Jumping',
            'mood' => ['Excited', 'Seeking attention'],
            'why' => 'Jumping is often a greeting behavior reinforced by attention.',
            'tips' => 'Teach an alternative greeting: “sit” for attention. Reward paws-on-floor.',
            'dos' => ['Reward calm greetings', 'Turn away when jumped on', 'Practice with visitors'],
            'donts' => ['Don’t knee the chest', 'Don’t push them off (still attention)', 'Don’t reward jumping with petting'],
            'correction' => 'Ignore jumping, reward sitting. Use a leash indoors during training sessions.',
        ],
        [
            'icon' => '💨',
            'title' => 'Zoomies',
            'mood' => ['Playful', 'Overexcited'],
            'why' => 'Sudden bursts of energy happen after baths, play, or pent-up energy.',
            'tips' => 'It’s usually normal. Ensure the environment is safe and provide daily exercise.',
            'dos' => ['Give safe space', 'Redirect to play outside', 'Maintain routine exercise'],
            'donts' => ['Don’t chase (can escalate)', 'Don’t punish normal play', 'Don’t allow near fragile items'],
            'correction' => 'Use a calm cue after the burst. Offer a chew/toy to settle.',
        ],
        [
            'icon' => '🏠',
            'title' => 'Separation Anxiety',
            'mood' => ['Anxious', 'Distressed'],
            'why' => 'Some dogs panic when left alone. It can show as barking, destruction, or accidents.',
            'tips' => 'Build alone-time gradually. Use calm departures, enrichment toys, and predictable routines.',
            'dos' => ['Practice short absences', 'Use food puzzles', 'Consult a trainer for severe cases'],
            'donts' => ['Don’t do dramatic goodbyes', 'Don’t punish anxiety behaviors', 'Don’t jump to long absences'],
            'correction' => 'Desensitization plan: start with seconds, increase slowly, reward calm alone-time.',
        ],
    ];

    $catBehaviors = [
        [
            'icon' => '😺',
            'title' => 'Purring',
            'mood' => ['Content', 'Self-soothing'],
            'why' => 'Purring often means comfort, but cats may also purr when stressed or in pain.',
            'tips' => 'Check context: relaxed posture and eating normally is a good sign.',
            'dos' => ['Offer calm affection', 'Keep routine stable', 'Watch appetite/energy'],
            'donts' => ['Don’t ignore sudden behavior changes', 'Don’t force handling'],
            'correction' => 'If purring comes with hiding or appetite loss, schedule a vet check.',
        ],
        [
            'icon' => '🥐',
            'title' => 'Kneading',
            'mood' => ['Comforted', 'Affectionate'],
            'why' => 'Kneading is a kittenhood comfort habit and a sign of relaxation.',
            'tips' => 'Provide soft blankets and keep nails trimmed.',
            'dos' => ['Use a blanket barrier', 'Trim nails regularly', 'Reward calm cuddles'],
            'donts' => ['Don’t punish comfort behaviors', 'Don’t pull paws away sharply'],
            'correction' => 'Redirect to a blanket or toy if kneading becomes too intense.',
        ],
        [
            'icon' => '🫣',
            'title' => 'Hiding',
            'mood' => ['Stressed', 'Overwhelmed'],
            'why' => 'Cats hide to feel safe—especially in new environments or after loud events.',
            'tips' => 'Offer safe hiding spots and let the cat approach on their own.',
            'dos' => ['Create quiet zones', 'Use pheromone diffusers if needed', 'Offer treats nearby'],
            'donts' => ['Don’t pull them out', 'Don’t force interaction', 'Don’t block all hiding places'],
            'correction' => 'Reduce stressors, add vertical space, and increase predictability.',
        ],
        [
            'icon' => '🛋️',
            'title' => 'Scratching',
            'mood' => ['Natural maintenance', 'Territory marking'],
            'why' => 'Scratching keeps claws healthy and marks territory with scent glands.',
            'tips' => 'Provide multiple scratchers (vertical and horizontal) near key areas.',
            'dos' => ['Place scratch posts near sleeping areas', 'Reward using the post', 'Use catnip on scratchers'],
            'donts' => ['Don’t declaw', 'Don’t spray water (creates fear)', 'Don’t punish after the fact'],
            'correction' => 'Redirect to scratch post, cover target areas temporarily, keep nails trimmed.',
        ],
        [
            'icon' => '😽',
            'title' => 'Slow Blinking',
            'mood' => ['Trusting', 'Relaxed'],
            'why' => 'Slow blinking is a cat “smile”—a sign of comfort and trust.',
            'tips' => 'Slow blink back and keep body language soft.',
            'dos' => ['Speak softly', 'Give space', 'Offer gentle play'],
            'donts' => ['Don’t stare intensely', 'Don’t rush interaction'],
            'correction' => 'If cat seems unsure, increase distance and let them approach.',
        ],
    ];

    $birdBehaviors = [
        [
            'icon' => '🎵',
            'title' => 'Singing',
            'mood' => ['Happy', 'Communicative'],
            'why' => 'Birds sing to communicate, bond, and express comfort.',
            'tips' => 'Keep routines consistent. Provide natural light and enrichment.',
            'dos' => ['Offer foraging toys', 'Maintain day/night rhythm', 'Talk daily'],
            'donts' => ['Don’t overstimulate with constant noise', 'Don’t ignore sleep needs'],
            'correction' => 'If singing becomes screaming, reduce triggers and reward quiet moments.',
        ],
        [
            'icon' => '🗣️',
            'title' => 'Mimicking',
            'mood' => ['Engaged', 'Social'],
            'why' => 'Many birds mimic sounds to bond with their flock (you!).',
            'tips' => 'Repeat simple words daily and reward attention—not volume.',
            'dos' => ['Practice short sessions', 'Reward calm behavior', 'Use clear cues'],
            'donts' => ['Don’t reward screaming', 'Don’t force interaction'],
            'correction' => 'Redirect to toys and only respond when the bird is calm.',
        ],
        [
            'icon' => '🪶',
            'title' => 'Feather Plucking',
            'mood' => ['Stressed', 'Bored', 'Unwell'],
            'why' => 'Plucking can be caused by stress, boredom, skin issues, or poor diet.',
            'tips' => 'Vet check first. Increase enrichment and reduce stressors.',
            'dos' => ['Consult an avian vet', 'Add enrichment/foraging', 'Improve diet quality'],
            'donts' => ['Don’t punish', 'Don’t change everything at once', 'Don’t ignore health causes'],
            'correction' => 'Create a calm routine, increase stimulation, and follow a vet-guided plan.',
        ],
    ];
@endphp

<style>
    @keyframes floatSoft { 0%,100% { transform: translateY(0) } 50% { transform: translateY(-10px) } }
    @keyframes glowPulse { 0%,100% { opacity: .55 } 50% { opacity: .9 } }
    .float-soft { animation: floatSoft 7s ease-in-out infinite; }
    .glow-pulse { animation: glowPulse 5.5s ease-in-out infinite; }
</style>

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
                    Pet Behavior Academy
                </span>
                <h1 class="mt-5 text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl">
                    Learn behaviors, moods, and owner responses — <span class="text-orange-600">the right way</span>.
                </h1>
                <p class="mt-6 max-w-xl text-base leading-7 text-slate-600 sm:text-lg">
                    Explore interactive behavior cards with mood indicators, do’s & don’ts, and gentle correction techniques.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="#behavior-browser" class="btn-primary">Start Learning</a>
                    <a href="{{ route('pet-care') }}" class="btn-secondary">Go to Care Guide</a>
                </div>
            </div>

            <div class="relative">
                <div class="rounded-[2rem] border border-slate-200 bg-white/70 p-4 shadow-[0_30px_60px_-45px_rgba(15,23,42,0.5)] backdrop-blur">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl border border-slate-200 bg-orange-50/40 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-orange-700">Mood indicator</p>
                            <p class="mt-2 text-sm text-slate-700">Look for context: posture, eyes, tail/ears, and environment.</p>
                        </div>
                        <div class="rounded-2xl border border-slate-200 bg-orange-50/40 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-orange-700">Owner action</p>
                            <p class="mt-2 text-sm text-slate-700">Use calm redirection + rewards. Avoid fear-based punishment.</p>
                        </div>
                        <div class="rounded-2xl border border-slate-200 bg-white p-4 sm:col-span-2">
                            <p class="text-sm font-semibold text-slate-900">Quick tip</p>
                            <p class="mt-2 text-sm text-slate-600">If a behavior appears suddenly (especially aggression or plucking), rule out medical causes first.</p>
                        </div>
                    </div>
                </div>

                <div class="pointer-events-none absolute -left-4 -bottom-6 hidden rounded-2xl border border-slate-200 bg-white/80 p-3 shadow-lg backdrop-blur lg:block float-soft">
                    <p class="text-xs font-semibold text-slate-500">Try this</p>
                    <p class="mt-1 text-sm font-semibold text-slate-900">Reward calm</p>
                    <p class="mt-1 text-xs text-slate-600">Catch quiet moments and reinforce them.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="behavior-browser" class="bg-slate-50 py-14 sm:py-16">
    <div class="container-shell space-y-10">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="section-title">Behavior Library</h2>
                <p class="section-copy max-w-2xl">Pick a category and expand cards for explanations, do’s & don’ts, and correction techniques.</p>
            </div>
        </div>

        <x-frontend.animal-tabs>
            <!-- Dogs -->
            <div x-show="active === 'dogs'" x-transition.opacity.duration.200ms x-data="{ openIdx: 0 }" class="space-y-6">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900">Dogs</h2>
                        <p class="mt-1 text-sm text-slate-600">Barking, zoomies, anxiety, and more — explained clearly.</p>
                    </div>
                </div>

                <div class="space-y-4">
                    @foreach($dogBehaviors as $i => $b)
                        <article class="group overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:shadow-lg">
                            <button type="button"
                                class="flex w-full items-start justify-between gap-4 p-6 text-left"
                                @click="openIdx = (openIdx === {{ $i }} ? -1 : {{ $i }})"
                            >
                                <div class="flex items-start gap-4">
                                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-orange-100 text-2xl transition group-hover:-translate-y-0.5">
                                        {{ $b['icon'] }}
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-semibold text-slate-900">{{ $b['title'] }}</h3>
                                        <div class="mt-2 flex flex-wrap gap-2">
                                            @foreach($b['mood'] as $m)
                                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">Mood: {{ $m }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                <span class="mt-1 inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 shadow-sm transition group-hover:-translate-y-0.5"
                                    :class="openIdx === {{ $i }} ? 'bg-orange-50 border-orange-200 text-orange-700' : ''"
                                >
                                    <span x-text="openIdx === {{ $i }} ? '−' : '+'"></span>
                                </span>
                            </button>

                            <div x-show="openIdx === {{ $i }}" x-transition.opacity.duration.200ms class="border-t border-slate-200 px-6 pb-6">
                                <div class="grid gap-6 pt-6 lg:grid-cols-3">
                                    <div class="lg:col-span-1">
                                        <p class="text-sm font-semibold text-slate-900">Explanation</p>
                                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ $b['why'] }}</p>
                                        <p class="mt-4 text-sm font-semibold text-slate-900">Owner tip</p>
                                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ $b['tips'] }}</p>
                                    </div>

                                    <div class="lg:col-span-1 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                        <p class="text-sm font-semibold text-slate-900">Do’s</p>
                                        <ul class="mt-3 space-y-2 text-sm text-slate-700">
                                            @foreach($b['dos'] as $d)
                                                <li>✓ {{ $d }}</li>
                                            @endforeach
                                        </ul>
                                        <p class="mt-5 text-sm font-semibold text-slate-900">Don’ts</p>
                                        <ul class="mt-3 space-y-2 text-sm text-slate-700">
                                            @foreach($b['donts'] as $d)
                                                <li>• {{ $d }}</li>
                                            @endforeach
                                        </ul>
                                    </div>

                                    <div class="lg:col-span-1 rounded-2xl border border-orange-200 bg-orange-50/40 p-4">
                                        <p class="text-sm font-semibold text-orange-700">Correction technique</p>
                                        <p class="mt-2 text-sm leading-6 text-slate-700">{{ $b['correction'] }}</p>
                                        <div class="mt-4 rounded-xl bg-white p-3 text-xs text-slate-600">
                                            Gentle rule: <span class="font-semibold text-slate-900">manage + redirect + reward</span>.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            <!-- Cats -->
            <div x-show="active === 'cats'" x-transition.opacity.duration.200ms x-data="{ openIdx: 0 }" class="space-y-6">
                <div>
                    <h2 class="text-2xl font-bold text-slate-900">Cats</h2>
                    <p class="mt-1 text-sm text-slate-600">Body language and comfort signals, simplified.</p>
                </div>

                <div class="space-y-4">
                    @foreach($catBehaviors as $i => $b)
                        <article class="group overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:shadow-lg">
                            <button type="button"
                                class="flex w-full items-start justify-between gap-4 p-6 text-left"
                                @click="openIdx = (openIdx === {{ $i }} ? -1 : {{ $i }})"
                            >
                                <div class="flex items-start gap-4">
                                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-orange-100 text-2xl transition group-hover:-translate-y-0.5">
                                        {{ $b['icon'] }}
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-semibold text-slate-900">{{ $b['title'] }}</h3>
                                        <div class="mt-2 flex flex-wrap gap-2">
                                            @foreach($b['mood'] as $m)
                                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">Mood: {{ $m }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                <span class="mt-1 inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 shadow-sm transition group-hover:-translate-y-0.5"
                                    :class="openIdx === {{ $i }} ? 'bg-orange-50 border-orange-200 text-orange-700' : ''"
                                >
                                    <span x-text="openIdx === {{ $i }} ? '−' : '+'"></span>
                                </span>
                            </button>

                            <div x-show="openIdx === {{ $i }}" x-transition.opacity.duration.200ms class="border-t border-slate-200 px-6 pb-6">
                                <div class="grid gap-6 pt-6 lg:grid-cols-3">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-900">Explanation</p>
                                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ $b['why'] }}</p>
                                        <p class="mt-4 text-sm font-semibold text-slate-900">Owner tip</p>
                                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ $b['tips'] }}</p>
                                    </div>
                                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                        <p class="text-sm font-semibold text-slate-900">Do’s</p>
                                        <ul class="mt-3 space-y-2 text-sm text-slate-700">
                                            @foreach($b['dos'] as $d)
                                                <li>✓ {{ $d }}</li>
                                            @endforeach
                                        </ul>
                                        <p class="mt-5 text-sm font-semibold text-slate-900">Don’ts</p>
                                        <ul class="mt-3 space-y-2 text-sm text-slate-700">
                                            @foreach($b['donts'] as $d)
                                                <li>• {{ $d }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div class="rounded-2xl border border-orange-200 bg-orange-50/40 p-4">
                                        <p class="text-sm font-semibold text-orange-700">Correction technique</p>
                                        <p class="mt-2 text-sm leading-6 text-slate-700">{{ $b['correction'] }}</p>
                                        <div class="mt-4 rounded-xl bg-white p-3 text-xs text-slate-600">
                                            Tip: prioritize <span class="font-semibold text-slate-900">environment</span> over punishment.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            <!-- Birds -->
            <div x-show="active === 'birds'" x-transition.opacity.duration.200ms x-data="{ openIdx: 0 }" class="space-y-6">
                <div>
                    <h2 class="text-2xl font-bold text-slate-900">Birds</h2>
                    <p class="mt-1 text-sm text-slate-600">Bird behavior is deeply tied to routine, light, and enrichment.</p>
                </div>

                <div class="space-y-4">
                    @foreach($birdBehaviors as $i => $b)
                        <article class="group overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:shadow-lg">
                            <button type="button"
                                class="flex w-full items-start justify-between gap-4 p-6 text-left"
                                @click="openIdx = (openIdx === {{ $i }} ? -1 : {{ $i }})"
                            >
                                <div class="flex items-start gap-4">
                                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-orange-100 text-2xl transition group-hover:-translate-y-0.5">
                                        {{ $b['icon'] }}
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-semibold text-slate-900">{{ $b['title'] }}</h3>
                                        <div class="mt-2 flex flex-wrap gap-2">
                                            @foreach($b['mood'] as $m)
                                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">Mood: {{ $m }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                <span class="mt-1 inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 shadow-sm transition group-hover:-translate-y-0.5"
                                    :class="openIdx === {{ $i }} ? 'bg-orange-50 border-orange-200 text-orange-700' : ''"
                                >
                                    <span x-text="openIdx === {{ $i }} ? '−' : '+'"></span>
                                </span>
                            </button>

                            <div x-show="openIdx === {{ $i }}" x-transition.opacity.duration.200ms class="border-t border-slate-200 px-6 pb-6">
                                <div class="grid gap-6 pt-6 lg:grid-cols-3">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-900">Explanation</p>
                                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ $b['why'] }}</p>
                                        <p class="mt-4 text-sm font-semibold text-slate-900">Owner tip</p>
                                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ $b['tips'] }}</p>
                                    </div>
                                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                        <p class="text-sm font-semibold text-slate-900">Do’s</p>
                                        <ul class="mt-3 space-y-2 text-sm text-slate-700">
                                            @foreach($b['dos'] as $d)
                                                <li>✓ {{ $d }}</li>
                                            @endforeach
                                        </ul>
                                        <p class="mt-5 text-sm font-semibold text-slate-900">Don’ts</p>
                                        <ul class="mt-3 space-y-2 text-sm text-slate-700">
                                            @foreach($b['donts'] as $d)
                                                <li>• {{ $d }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div class="rounded-2xl border border-orange-200 bg-orange-50/40 p-4">
                                        <p class="text-sm font-semibold text-orange-700">Correction technique</p>
                                        <p class="mt-2 text-sm leading-6 text-slate-700">{{ $b['correction'] }}</p>
                                        <div class="mt-4 rounded-xl bg-white p-3 text-xs text-slate-600">
                                            Bird rule: reinforce <span class="font-semibold text-slate-900">quiet</span>, ignore <span class="font-semibold text-slate-900">screaming</span>.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            <!-- Rabbits (kept simple / optional) -->
            <div x-show="active === 'rabbits'" x-transition.opacity.duration.200ms class="space-y-6">
                <div>
                    <h2 class="text-2xl font-bold text-slate-900">Rabbits</h2>
                    <p class="mt-1 text-sm text-slate-600">Rabbit behaviors are subtle—watch ears, posture, and movement.</p>
                </div>
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <x-frontend.info-card icon="🥁" title="Thumping" description="Mood: fearful/alert. Tip: reduce noise and offer a safe hide box." />
                    <x-frontend.info-card icon="✨" title="Binkying" description="Mood: joyful. Tip: keep floors safe and provide daily hop time." />
                    <x-frontend.info-card icon="⛏️" title="Digging" description="Mood: instinct. Tip: use a dig box with paper/hay to redirect." />
                </div>
            </div>
        </x-frontend.animal-tabs>
    </div>
</section>
@endsection
