@extends('layouts.frontend')

@section('title', $breed['name'])

@section('content')
<section class="py-12 sm:py-16">
    <div class="container-shell">
        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm lg:grid lg:grid-cols-2">
            <img src="{{ $breed['image'] }}" alt="{{ $breed['name'] }}" class="h-80 w-full object-cover lg:h-full">

            <div class="p-8 sm:p-10">
                <p class="text-sm font-semibold uppercase tracking-wide text-orange-600">{{ $breed['animal'] }} Breed</p>
                <h1 class="mt-2 text-4xl font-extrabold tracking-tight text-slate-900">{{ $breed['name'] }}</h1>
                <p class="mt-4 text-base leading-7 text-slate-600">{{ $breed['description'] }}</p>

                <div class="mt-8 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-sm font-medium text-slate-500">Lifespan</p>
                        <p class="mt-1 text-slate-900">{{ $breed['lifespan'] }}</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-sm font-medium text-slate-500">Temperament</p>
                        <p class="mt-1 text-slate-900">{{ $breed['temperament'] }}</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-sm font-medium text-slate-500">Energy Level</p>
                        <p class="mt-1 text-slate-900">{{ $breed['energy'] }}</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-sm font-medium text-slate-500">Good with kids</p>
                        <p class="mt-1 text-slate-900">{{ $breed['good_with_kids'] }}</p>
                    </div>
                </div>

                <div class="mt-6 space-y-3 rounded-xl border border-slate-200 p-4">
                    <p class="text-sm"><span class="font-semibold text-slate-900">Care Needs:</span> <span class="text-slate-600">{{ $breed['care_needs'] }}</span></p>
                    <p class="text-sm"><span class="font-semibold text-slate-900">Grooming Needs:</span> <span class="text-slate-600">{{ $breed['grooming'] }}</span></p>
                </div>

                <a href="{{ route('breeds.index') }}" class="btn-secondary mt-6">Back to Breeds</a>
            </div>
        </div>
    </div>
</section>
@endsection
