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

    <hr class="my-6" />

    <h2 class="text-2xl font-semibold mb-2">Update Status</h2>
    <form method="POST" action="{{ route('admin.adoptions.updateStatus', $application) }}" class="space-y-4 max-w-xl">
        @csrf
        <div>
            <label class="block font-medium mb-1" for="status">Status</label>
            <select name="status" id="status" class="w-full rounded-xl border-gray-300 shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 focus:ring-opacity-50">
                @php
                    $statuses = ['pending', 'approved', 'rejected'];
                    if (!in_array($application->status, $statuses)) {
                        $statuses[] = $application->status;
                    }
                @endphp
                @foreach($statuses as $s)
                    <option value="{{ $s }}" @if($application->status === $s) selected @endif>{{ $s === 'approved' ? 'Accepted' : ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block font-medium mb-1" for="admin_notes">Admin Notes (optional)</label>
            <textarea name="admin_notes" id="admin_notes" rows="3" class="w-full rounded-xl border-gray-300 shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 focus:ring-opacity-50">{{ old('admin_notes', $application->admin_notes) }}</textarea>
        </div>
        <button type="submit" class="btn-primary">Save Changes</button>
        <a href="{{ route('admin.adoptions.index') }}" class="btn-secondary ml-2">Back to List</a>
    </form>

    <form method="POST" action="{{ route('admin.adoptions.destroy', $application) }}" onsubmit="return confirm('Are you sure you want to permanently delete this adoption request? This will revert the pet status if accepted.');" class="mt-6 border-t border-slate-200 pt-6">
        @csrf
        @method('DELETE')
        <button type="submit" class="inline-flex justify-center rounded-xl bg-red-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
            Delete Application
        </button>
    </form>
</div>
@endsection
