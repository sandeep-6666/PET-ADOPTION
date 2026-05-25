<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                <!-- Stat Cards -->
                <div class="flex items-center rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-500 mr-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <div>
                        <p class="mb-2 text-sm font-medium text-gray-600">Total Users</p>
                        <p class="text-lg font-semibold text-gray-700">{{ $stats['users'] }}</p>
                    </div>
                </div>

                <div class="flex items-center rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="p-3 rounded-full bg-orange-100 text-orange-500 mr-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    </div>
                    <div>
                        <p class="mb-2 text-sm font-medium text-gray-600">Total Pets</p>
                        <p class="text-lg font-semibold text-gray-700">{{ $stats['pets'] }}</p>
                    </div>
                </div>

                <div class="flex items-center rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="p-3 rounded-full bg-green-100 text-green-500 mr-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <p class="mb-2 text-sm font-medium text-gray-600">Adoption Requests</p>
                        <p class="text-lg font-semibold text-gray-700">{{ $stats['requests'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Adoption Requests Management Section -->
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center space-x-3">
                        <span class="p-2 rounded-xl bg-orange-100 text-orange-600 text-xl font-bold">🗒️</span>
                        <h3 class="text-lg font-bold text-gray-900">Adoption Requests Management</h3>
                    </div>
                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-slate-100 text-slate-600">
                        Total: {{ $applications->count() }}
                    </span>
                </div>

                @if($applications->isEmpty())
                    <!-- Empty State -->
                    <div class="flex flex-col items-center justify-center text-center py-12 px-4 border border-dashed border-slate-200 rounded-xl bg-slate-50/50">
                        <span class="text-4xl mb-3">🐾</span>
                        <h4 class="text-md font-bold text-slate-800">No adoption requests yet</h4>
                        <p class="text-xs text-slate-500 max-w-sm mt-1">
                            When users submit adoption applications for pets, they will appear here for your review and decision.
                        </p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-100">
                            <thead>
                                <tr class="text-left text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    <th class="py-3.5 px-4">Pet Image</th>
                                    <th class="py-3.5 px-4">Pet Name</th>
                                    <th class="py-3.5 px-4">Applicant</th>
                                    <th class="py-3.5 px-4">Email</th>
                                    <th class="py-3.5 px-4">Date Applied</th>
                                    <th class="py-3.5 px-4">Status</th>
                                    <th class="py-3.5 px-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm">
                                @foreach($applications as $app)
                                    <tr class="hover:bg-slate-50/50 transition">
                                        <!-- Pet Image -->
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            <div class="h-12 w-12 rounded-xl overflow-hidden border border-slate-150 shadow-sm bg-slate-50">
                                                <img 
                                                    src="{{ $app->pet->imageUrl() }}" 
                                                    alt="{{ $app->pet->name }}" 
                                                    class="h-full w-full object-cover"
                                                    onerror="this.src='{{ $app->pet->getFallbackImage() }}'"
                                                >
                                            </div>
                                        </td>
                                        <!-- Pet Name -->
                                        <td class="py-3.5 px-4 font-bold text-slate-900 whitespace-nowrap">
                                            {{ $app->pet->name }}
                                        </td>
                                        <!-- Applicant -->
                                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap font-medium">
                                            {{ $app->user->name }}
                                        </td>
                                        <!-- Email -->
                                        <td class="py-3.5 px-4 text-slate-500 whitespace-nowrap">
                                            {{ $app->user->email }}
                                        </td>
                                        <!-- Date Applied -->
                                        <td class="py-3.5 px-4 text-slate-500 whitespace-nowrap">
                                            {{ $app->submitted_at->format('M d, Y') }}
                                        </td>
                                        <!-- Status Badge -->
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            @if($app->status === 'pending')
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200/50">
                                                    ⌛ Pending
                                                </span>
                                            @elseif($app->status === 'processing')
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-sky-50 text-sky-800 border border-sky-200/50">
                                                    ⚙️ Processing
                                                </span>
                                            @elseif($app->status === 'approved' || $app->status === 'completed')
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200/50">
                                                    🎉 Accepted
                                                </span>
                                            @elseif($app->status === 'rejected')
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-800 border border-rose-200/50">
                                                    ✕ Rejected
                                                </span>
                                            @endif
                                        </td>
                                        <!-- Actions -->
                                        <td class="py-3.5 px-4 whitespace-nowrap text-right text-xs font-semibold">
                                            <div class="flex items-center justify-end gap-2">
                                                <!-- Accept Form -->
                                                @if($app->status !== 'approved' && $app->status !== 'completed' && $app->status !== 'accepted')
                                                    <form action="{{ route('admin.adoptions.updateStatus', $app) }}" method="POST" class="inline">
                                                        @csrf
                                                        <input type="hidden" name="status" value="approved">
                                                        <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white transition duration-200">
                                                            Accept
                                                        </button>
                                                    </form>
                                                @endif

                                                <!-- Reject Form -->
                                                @if($app->status !== 'rejected')
                                                    <form action="{{ route('admin.adoptions.updateStatus', $app) }}" method="POST" onsubmit="return confirm('Are you sure you want to reject this adoption application?');" class="inline">
                                                        @csrf
                                                        <input type="hidden" name="status" value="rejected">
                                                        <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-rose-500 hover:bg-rose-600 text-white transition duration-200">
                                                            Reject
                                                        </button>
                                                    </form>
                                                @endif

                                                <!-- View Details -->
                                                <a href="{{ route('admin.adoptions.show', $app) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition duration-200">
                                                    View Details
                                                </a>

                                                <!-- Delete Form -->
                                                <form action="{{ route('admin.adoptions.destroy', $app) }}" method="POST" onsubmit="return confirm('Are you sure you want to permanently delete this adoption request? This will revert the pet status if accepted.');" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-red-600 hover:bg-red-700 text-white transition duration-200">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- Admin Actions -->
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Admin Actions</h3>
                <div class="flex gap-4">
                    <a href="{{ route('admin.blogs.create') }}" class="inline-flex items-center rounded-xl bg-orange-500 px-5 py-2.5 text-xs font-semibold uppercase tracking-widest text-white transition hover:bg-orange-600">
                        Create New Blog Post
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
