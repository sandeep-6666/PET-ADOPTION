<!-- resources/views/adoptions/index.blade.php -->
@extends('layouts.frontend')

@section('title', 'My Adoption Applications')

@section('content')
<div class="container-shell py-8">
    <h1 class="text-3xl font-bold text-slate-800 mb-6">My Adoption Applications</h1>
    @if($applications->isEmpty())
        <p class="text-slate-600">You have not submitted any adoption applications yet.</p>
    @else
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($applications as $application)
                <div class="rounded-xl bg-white shadow-sm overflow-hidden hover:shadow-md transition">
                    <img src="{{ $application->pet->imageUrl() }}" alt="{{ $application->pet->name }}" class="h-48 w-full object-cover">
                    <div class="p-4">
                        <h2 class="text-xl font-semibold text-slate-800">{{ $application->pet->name }}</h2>
                        <p class="text-sm text-slate-500 mt-1">Submitted: {{ $application->submitted_at->format('M d, Y') }}</p>
                        <span class="mt-2 inline-block px-3 py-1 text-xs font-medium rounded-full {{ $application->statusBadgeClass }}">
                            {{ ucfirst($application->status) }}
                        </span>
                        @if($application->admin_notes)
                            <p class="mt-2 text-sm text-slate-600">Admin notes: {{ $application->admin_notes }}</p>
                        @endif
                        <a href="{{ route('adoptions.show', $application) }}" class="mt-4 btn-primary block text-center">View Details</a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
