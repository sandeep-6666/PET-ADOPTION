<x-app-layout>
    
    <!-- Toast Notifications -->
    @if(session('success') || session('error'))
        <div class="fixed top-5 right-5 z-50 animate-bounce duration-500">
            @if(session('success'))
                <div class="flex items-center p-4 mb-4 text-emerald-800 rounded-2xl bg-emerald-50 border border-emerald-200/50 shadow-lg shadow-emerald-500/10">
                    <span class="mr-2 text-lg">✨</span>
                    <span class="text-sm font-semibold">{{ session('success') }}</span>
                </div>
            @else
                <div class="flex items-center p-4 mb-4 text-rose-800 rounded-2xl bg-rose-50 border border-rose-200/50 shadow-lg shadow-rose-500/10">
                    <span class="mr-2 text-lg">⚠️</span>
                    <span class="text-sm font-semibold">{{ session('error') }}</span>
                </div>
            @endif
        </div>
    @endif

    <!-- Hero Welcome Banner -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-orange-500 via-pink-500 to-purple-600 p-8 text-white shadow-xl shadow-orange-500/15">
        <!-- Floating bubbles for aesthetic depth -->
        <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/10 blur-xl"></div>
        <div class="absolute -bottom-10 right-20 h-48 w-48 rounded-full bg-white/10 blur-2xl"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight">
                    Welcome back, {{ Auth::user()->name }} 👋
                </h1>
                <p class="mt-2 text-orange-100 font-medium max-w-xl">
                    We're so glad you're here. Let's find your new perfect companion and complete their journey home! 🏡🐾
                </p>
            </div>
            <a href="{{ route('pets.index') }}" class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-white text-orange-600 hover:bg-orange-50 font-bold transition duration-300 transform hover:scale-[1.03] shadow-lg shadow-black/10">
                Explore Pets
                <svg class="ml-2 h-4 w-4 stroke-[3]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </a>
        </div>
    </div>

    <!-- Quick Statistics Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
        <!-- Card: Total Applications -->
        <div class="group relative overflow-hidden rounded-3xl bg-gradient-to-br from-purple-500 to-indigo-600 p-5 md:p-6 text-white shadow-lg shadow-indigo-500/10 hover:shadow-xl hover:shadow-indigo-500/20 transform hover:-translate-y-1 transition duration-300">
            <div class="absolute right-0 bottom-0 translate-x-4 translate-y-4 opacity-10 group-hover:scale-110 transition duration-300">
                <svg class="h-28 w-28" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
            </div>
            <p class="text-sm font-semibold uppercase tracking-wider text-purple-100">Total Applications</p>
            <p class="mt-2 text-3xl md:text-4xl font-extrabold">{{ $stats['total_applications'] }}</p>
        </div>

        <!-- Card: Approved -->
        <div class="group relative overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-400 to-teal-600 p-5 md:p-6 text-white shadow-lg shadow-teal-500/10 hover:shadow-xl hover:shadow-teal-500/20 transform hover:-translate-y-1 transition duration-300">
            <div class="absolute right-0 bottom-0 translate-x-4 translate-y-4 opacity-10 group-hover:scale-110 transition duration-300">
                <svg class="h-28 w-28" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
            </div>
            <p class="text-sm font-semibold uppercase tracking-wider text-emerald-50">Approved</p>
            <p class="mt-2 text-3xl md:text-4xl font-extrabold">{{ $stats['approved_applications'] }}</p>
        </div>

        <!-- Card: Pending -->
        <div class="group relative overflow-hidden rounded-3xl bg-gradient-to-br from-amber-400 to-orange-500 p-5 md:p-6 text-white shadow-lg shadow-orange-500/10 hover:shadow-xl hover:shadow-orange-500/20 transform hover:-translate-y-1 transition duration-300">
            <div class="absolute right-0 bottom-0 translate-x-4 translate-y-4 opacity-10 group-hover:scale-110 transition duration-300">
                <svg class="h-28 w-28" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
            </div>
            <p class="text-sm font-semibold uppercase tracking-wider text-amber-50">Pending / Review</p>
            <p class="mt-2 text-3xl md:text-4xl font-extrabold">{{ $stats['pending_applications'] }}</p>
        </div>

        <!-- Card: Saved Pets -->
        <div class="group relative overflow-hidden rounded-3xl bg-gradient-to-br from-rose-400 to-pink-600 p-5 md:p-6 text-white shadow-lg shadow-rose-500/10 hover:shadow-xl hover:shadow-rose-500/20 transform hover:-translate-y-1 transition duration-300">
            <div class="absolute right-0 bottom-0 translate-x-4 translate-y-4 opacity-10 group-hover:scale-110 transition duration-300">
                <svg class="h-28 w-28" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
            </div>
            <p class="text-sm font-semibold uppercase tracking-wider text-rose-50">Saved Pets</p>
            <p class="mt-2 text-3xl md:text-4xl font-extrabold">{{ $stats['saved_pets'] }}</p>
        </div>
    </div>

    <!-- Adoption Applications Section -->
    <div class="rounded-3xl border border-slate-200/50 bg-white/70 backdrop-blur-md p-6 shadow-xl shadow-slate-100/50">
        <div class="flex items-center space-x-3 mb-6">
            <span class="p-2 rounded-xl bg-orange-100 text-orange-600 text-xl font-bold">🗒️</span>
            <h2 class="text-xl font-bold text-slate-900">My Adoption Applications</h2>
        </div>

        @if($applications->isEmpty())
            <!-- Empty State UI -->
            <div class="flex flex-col items-center justify-center text-center py-14 px-6 border border-dashed border-slate-200 rounded-2xl bg-slate-50/50">
                <span class="text-5xl mb-4 animate-bounce">🐾</span>
                <h3 class="text-lg font-bold text-slate-800">No applications yet</h3>
                <p class="mt-1 text-sm text-slate-500 max-w-sm">
                    You haven't submitted any adoption applications yet. Let's find some cute pets waiting for a home!
                </p>
                <a href="{{ route('pets.index') }}" class="mt-6 inline-flex items-center justify-center px-6 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-bold text-sm shadow-md transition duration-200">
                    Explore Pets
                </a>
            </div>
        @else
            <!-- Applications Cards Stack -->
            <div class="space-y-6">
                @foreach($applications as $application)
                    <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm hover:shadow-md transition duration-300">
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                            
                            <!-- Pet Info & Photo -->
                            <div class="flex items-center space-x-4">
                                <div class="relative h-20 w-20 flex-shrink-0 rounded-2xl overflow-hidden shadow-sm border border-slate-100 bg-slate-50">
                                    <img 
                                        src="{{ $application->pet->imageUrl() ?? $application->pet->getFallbackImage() }}" 
                                        alt="{{ $application->pet->name }}" 
                                        class="h-full w-full object-cover"
                                        loading="lazy"
                                        onerror="this.src='{{ $application->pet->getFallbackImage() }}'"
                                    >
                                </div>
                                <div>
                                    <h3 class="font-extrabold text-lg text-slate-900">
                                        <a href="{{ route('pets.show', $application->pet) }}" class="hover:text-orange-600 transition">
                                            {{ $application->pet->name }}
                                        </a>
                                    </h3>
                                    <p class="text-xs font-semibold text-slate-400 mt-0.5">
                                        {{ $application->pet->breed ?? 'Mixed Breed' }} • {{ $application->pet->gender }}
                                    </p>
                                    <p class="text-xs text-slate-400 mt-1">
                                        Applied on {{ $application->submitted_at->format('M d, Y') }}
                                    </p>
                                </div>
                            </div>

                            <!-- Progress Timeline Section -->
                            <div class="flex-1 max-w-md lg:mx-8">
                                <div class="flex items-center justify-between text-xxs font-bold text-slate-400 mb-2.5 px-1">
                                    <span>Submitted</span>
                                    <span class="{{ in_array($application->status, ['processing', 'approved', 'rejected', 'completed']) ? 'text-blue-500' : '' }}">Under Review</span>
                                    @if($application->status === 'rejected')
                                        <span class="text-red-500">Rejected</span>
                                    @elseif($application->status === 'approved' || $application->status === 'completed')
                                        <span class="text-emerald-500">Approved</span>
                                    @else
                                        <span>Decision</span>
                                    @endif
                                </div>
                                <div class="relative flex items-center justify-between">
                                    <!-- Connecting Line -->
                                    <div class="absolute left-0 right-0 h-1 bg-slate-100 -z-10 rounded-full"></div>
                                    <div class="absolute left-0 h-1 bg-gradient-to-r {{ in_array($application->status, ['approved', 'completed']) ? 'from-orange-500 to-emerald-500 w-full' : ($application->status === 'rejected' ? 'from-orange-500 to-red-500 w-full' : (in_array($application->status, ['processing']) ? 'from-orange-500 to-blue-500 w-1/2' : 'w-0')) }} -z-10 rounded-full transition-all duration-500"></div>

                                    <!-- Step 1: Submitted -->
                                    <div class="flex h-6 w-6 items-center justify-center rounded-full bg-orange-500 text-white text-xs font-bold shadow-md shadow-orange-500/20">
                                        ✓
                                    </div>

                                    <!-- Step 2: Under Review -->
                                    @if(in_array($application->status, ['processing', 'approved', 'rejected', 'completed']))
                                        <div class="flex h-6 w-6 items-center justify-center rounded-full bg-blue-500 text-white text-xs font-bold shadow-md shadow-blue-500/20">
                                            ✓
                                        </div>
                                    @else
                                        <div class="flex h-6 w-6 items-center justify-center rounded-full bg-slate-200 text-slate-500 text-xs font-bold">
                                            2
                                        </div>
                                    @endif

                                    <!-- Step 3: Decision -->
                                    @if($application->status === 'approved' || $application->status === 'completed')
                                        <div class="flex h-6 w-6 items-center justify-center rounded-full bg-emerald-500 text-white text-xs font-bold shadow-md shadow-emerald-500/20">
                                            ✓
                                        </div>
                                    @elseif($application->status === 'rejected')
                                        <div class="flex h-6 w-6 items-center justify-center rounded-full bg-red-500 text-white text-xs font-bold shadow-md shadow-red-500/20">
                                            ✕
                                        </div>
                                    @else
                                        <div class="flex h-6 w-6 items-center justify-center rounded-full bg-slate-200 text-slate-500 text-xs font-bold">
                                            3
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Actions & Status Badges -->
                            <div class="flex flex-row lg:flex-col items-center lg:items-end justify-between lg:justify-center gap-4 border-t lg:border-t-0 pt-4 lg:pt-0 border-slate-100">
                                <!-- Status Glassmorphic Badge -->
                                <div>
                                    @if($application->status === 'pending')
                                        <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200/50">
                                            ⌛ Pending
                                        </span>
                                    @elseif($application->status === 'processing')
                                        <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-bold bg-sky-50 text-sky-800 border border-sky-200/50">
                                            ⚙️ Processing
                                        </span>
                                    @elseif($application->status === 'approved')
                                        <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200/50">
                                            🎉 Approved
                                        </span>
                                    @elseif($application->status === 'rejected')
                                        <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-bold bg-rose-50 text-rose-800 border border-rose-200/50">
                                            ✕ Rejected
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-800 border border-indigo-200/50">
                                            🏠 Completed
                                        </span>
                                    @endif
                                </div>

                                <!-- Action Buttons Row -->
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('adoptions.show', $application) }}" class="inline-flex items-center justify-center text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200/80 px-4 py-2.5 rounded-xl transition duration-200">
                                        View Details
                                    </a>

                                    @if($application->status === 'pending')
                                        <form action="{{ route('adoptions.cancel', $application) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this application?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center justify-center text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 px-4 py-2.5 rounded-xl transition duration-200">
                                                Cancel Application
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                            
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Saved Pets Section -->
    <div class="rounded-3xl border border-slate-200/50 bg-white/70 backdrop-blur-md p-6 shadow-xl shadow-slate-100/50">
        <div class="flex justify-between items-center mb-6">
            <div class="flex items-center space-x-3">
                <span class="p-2 rounded-xl bg-rose-100 text-rose-600 text-xl font-bold">❤️</span>
                <h2 class="text-xl font-bold text-slate-900">Saved Pets</h2>
            </div>
            <a href="{{ route('favorites.index') }}" class="text-sm font-bold text-orange-600 hover:text-orange-700 transition">
                View All →
            </a>
        </div>

        @if($favorites->isEmpty())
            <!-- Empty State UI -->
            <div class="flex flex-col items-center justify-center text-center py-12 px-6 border border-dashed border-slate-200 rounded-2xl bg-slate-50/50">
                <span class="text-4xl mb-3">❤️</span>
                <h3 class="text-md font-bold text-slate-800">No saved pets yet</h3>
                <p class="mt-1 text-xs text-slate-500 max-w-sm">
                    Save pets while browsing to see them here and compare your favorites easily.
                </p>
                <a href="{{ route('pets.index') }}" class="mt-4 text-xs font-bold text-orange-600 hover:underline">
                    Browse pets now
                </a>
            </div>
        @else
            <!-- Responsive Grid Layout (Desktop: 4, Tablet: 2, Mobile: 1) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($favorites->take(4) as $favorite)
                    <div class="group overflow-hidden rounded-2xl border border-slate-200/40 bg-white shadow-sm hover:shadow-lg transition duration-300 transform hover:-translate-y-1">
                        
                        <!-- Large Pet Photo -->
                        <div class="relative h-48 w-full overflow-hidden bg-slate-100">
                            <img 
                                src="{{ $favorite->pet->imageUrl() ?? $favorite->pet->getFallbackImage() }}" 
                                alt="{{ $favorite->pet->name }}" 
                                class="h-full w-full object-cover group-hover:scale-105 transition duration-500"
                                loading="lazy"
                                onerror="this.src='{{ $favorite->pet->getFallbackImage() }}'"
                            >
                            <!-- Mini Gender Tag overlay -->
                            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-xxs font-extrabold uppercase {{ $favorite->pet->gender === 'Male' ? 'bg-blue-500/80 text-white' : ($favorite->pet->gender === 'Female' ? 'bg-pink-500/80 text-white' : 'bg-slate-500/80 text-white') }} backdrop-blur-sm">
                                {{ $favorite->pet->gender }}
                            </span>
                        </div>

                        <!-- Pet Attributes -->
                        <div class="p-4">
                            <h3 class="font-extrabold text-slate-900 text-lg truncate">
                                {{ $favorite->pet->name }}
                            </h3>
                            <p class="text-xs text-slate-400 font-semibold truncate mt-0.5">
                                {{ $favorite->pet->breed ?? 'Mixed Breed' }}
                            </p>
                            
                            <!-- Extra Pet Metadata Row -->
                            <div class="flex items-center justify-between border-t border-slate-100 pt-3 mt-3 text-xxs font-bold text-slate-500">
                                <span>Age: {{ $favorite->pet->age ? $favorite->pet->age . ' mos' : 'Unknown' }}</span>
                                <span class="max-w-[120px] truncate" title="{{ $favorite->pet->shelter->name }}">
                                    📍 {{ $favorite->pet->shelter->name }}
                                </span>
                            </div>

                            <!-- "Adopt Now" Call-To-Action (No Save button as requested) -->
                            <a href="{{ route('pets.show', $favorite->pet) }}" class="mt-4 inline-flex items-center justify-center w-full px-4 py-2 rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-bold text-xs shadow-md shadow-orange-500/10 transition duration-200">
                                Adopt Now
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</x-app-layout>
