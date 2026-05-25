@extends('layouts.frontend')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6" style="background: linear-gradient(90deg, #ff7e5f, #feb47b); -webkit-background-clip: text; color: transparent;">All Adoption Applications</h1>

    <form method="GET" action="{{ route('admin.adoptions.index') }}" class="mb-6 flex flex-wrap gap-4 items-center">
        <select name="status" class="rounded-xl border-gray-300 shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 focus:ring-opacity-50">
            <option value="">All Statuses</option>
            @foreach(['pending','processing','approved','rejected','completed'] as $s)
                <option value="{{ $s }}" @if(request('status')=== $s) selected @endif>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <input type="text" name="search" placeholder="Search user or pet" value="{{ request('search') }}" class="rounded-xl border-gray-300 shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 focus:ring-opacity-50" />
        <button type="submit" class="btn-primary">Filter</button>
        <a href="{{ route('admin.adoptions.index') }}" class="btn-secondary">Reset</a>
    </form>

    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @foreach($applications as $app)
            <div class="p-4 rounded-xl bg-white bg-opacity-30 backdrop-filter backdrop-blur-lg shadow-lg transition transform hover:scale-105">
                <img src="{{ $app->pet->imageUrl() }}" alt="{{ $app->pet->name }}" class="w-full h-48 object-cover rounded" />
                <h2 class="mt-2 font-semibold text-xl">{{ $app->pet->name }}</h2>
                <p class="text-sm text-gray-700">Applicant: {{ $app->user->name }}</p>
                <p class="text-sm text-gray-700">Submitted: {{ $app->submitted_at->format('M d, Y') }}</p>
                <p class="mt-1">
                    @php
                        $colors = ['pending' => 'gray','processing' => 'orange','approved' => 'green','rejected' => 'red','completed' => 'blue'];
                    @endphp
                    <span class="inline-block px-2 py-1 rounded" style="background-color: {{ $colors[$app->status] ?? 'gray' }}; color: white;">
                        {{ ucfirst($app->status) }}
                    </span>
                </p>
                @if($app->admin_notes)
                    <p class="mt-2 text-sm">Notes: {{ $app->admin_notes }}</p>
                @endif
                <a href="{{ route('admin.adoptions.show', $app) }}" class="mt-3 inline-block bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700 transition">Review</a>
                <form method="POST" action="{{ route('admin.adoptions.destroy', $app) }}" onsubmit="return confirm('Are you sure you want to permanently delete this adoption request? This will revert the pet status if accepted.');" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="mt-3 inline-block bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 transition ml-2">Delete</button>
                </form>
            </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $applications->withQueryString()->links() }}
    </div>
</div>
@endsection
