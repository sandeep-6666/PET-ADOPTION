@extends('layouts.frontend')

@section('title', 'Application Details')

@section('content')
<div class="container-shell py-8">
    <h1 class="text-3xl font-bold mb-4">Application for {{ $application->pet->name }}</h1>
    <div class="grid gap-6 md:grid-cols-2">
        <div>
            <img src="{{ $application->pet->imageUrl() }}" alt="{{ $application->pet->name }}" class="w-full h-64 object-cover rounded-lg" />
        </div>
        <div class="space-y-4">
            <p><strong>Applicant:</strong> {{ $application->user->name }} ({{ $application->user->email }})</p>
            <p><strong>Submitted:</strong> {{ $application->submitted_at->format('M d, Y H:i') }}</p>
            <p><strong>Message:</strong> {{ $application->message ?? 'N/A' }}</p>
            <p><strong>Status:</strong> <span class="inline-block px-2 py-1 rounded" style="background-color: {{ ['pending' => 'gray','processing' => 'orange','approved' => 'green','rejected' => 'red','completed' => 'blue'][$application->status] ?? 'gray' }}; color: white;">{{ ucfirst($application->status) }}</span></p>
            @if($application->admin_notes)
                <p><strong>Admin Notes:</strong> {{ $application->admin_notes }}</p>
            @endif
        </div>
    </div>
    <a href="{{ route('adoptions.index') }}" class="mt-6 btn-secondary inline-block">Back to My Applications</a>
</div>
@endsection
