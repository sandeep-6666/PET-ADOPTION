@extends('layouts.frontend')

@section('title', $blog->title)

@section('content')
<section class="py-12 sm:py-16">
    <div class="container-shell">
        <div class="mx-auto max-w-4xl rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10">
            <h1>
                <span class="block text-center text-sm font-semibold uppercase tracking-wide text-orange-600">Pet Care Guide</span>
                <span class="mt-3 block text-center text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">{{ $blog->title }}</span>
            </h1>
            <p class="mt-4 text-center text-sm text-slate-500">Published on {{ $blog->created_at->format('F d, Y') }} by {{ $blog->admin->name }}</p>
        
            @if($blog->image_path)
                <div class="mt-8">
                    <img class="w-full rounded-2xl object-cover shadow-lg" src="{{ asset('storage/' . $blog->image_path) }}" alt="{{ $blog->title }}">
                </div>
            @endif

            <div class="prose prose-lg prose-slate mt-8 max-w-none leading-8">
                {!! nl2br(e($blog->content)) !!}
            </div>
        </div>
    </div>
</section>
@endsection
