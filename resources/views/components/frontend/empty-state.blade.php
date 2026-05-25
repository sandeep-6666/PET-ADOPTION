@props([
    'title' => 'Nothing here yet',
    'description' => 'Please check back soon.',
    'buttonLabel' => null,
    'buttonHref' => null,
])

<div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center shadow-sm">
    <div class="mx-auto mb-5 flex h-14 w-14 items-center justify-center rounded-full bg-orange-100">
        <svg class="h-7 w-7 text-orange-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75A2.25 2.25 0 016.75 10.5h10.5a2.25 2.25 0 012.25 2.25v5.25a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 18V12.75zm2.25-4.5l1.8-2.4A2.25 2.25 0 0110.35 5h3.3a2.25 2.25 0 011.8.9l1.8 2.4M9.75 14.25h.008v.008H9.75v-.008zm4.5 0h.008v.008h-.008v-.008z" />
        </svg>
    </div>
    <h3 class="text-xl font-semibold text-slate-900">{{ $title }}</h3>
    <p class="mx-auto mt-2 max-w-xl text-sm leading-6 text-slate-600">{{ $description }}</p>
    @if($buttonLabel && $buttonHref)
        <a href="{{ $buttonHref }}" class="btn-secondary mt-6">
            {{ $buttonLabel }}
        </a>
    @endif
</div>
