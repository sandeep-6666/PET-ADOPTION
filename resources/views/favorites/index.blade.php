<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Saved Pets') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 p-6 text-gray-900">
                    
                    @if($favorites->isEmpty())
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No saved pets</h3>
                            <p class="mt-1 text-sm text-gray-500">Get started by browsing and saving your favorite pets.</p>
                            <div class="mt-6">
                                <a href="{{ route('pets.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-orange-600 hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
                                    Browse Pets
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                            @foreach($favorites as $favorite)
                                <div class="group overflow-hidden rounded-2xl border border-slate-200 bg-white transition hover:-translate-y-1 hover:shadow-lg">
                                    <a href="{{ route('pets.show', $favorite->pet) }}" class="block">
                                        @if($favorite->pet->image_path)
                                            <img src="{{ asset('storage/' . $favorite->pet->image_path) }}" alt="{{ $favorite->pet->name }}" class="h-48 w-full object-cover group-hover:opacity-75 transition">
                                        @else
                                            <div class="h-48 w-full bg-gray-200 flex items-center justify-center group-hover:opacity-75 transition">
                                                <span class="text-gray-400">No Image</span>
                                            </div>
                                        @endif
                                        <div class="p-4">
                                            <div class="flex justify-between items-start">
                                                <h4 class="font-bold text-slate-900">{{ $favorite->pet->name }}</h4>
                                                <form action="{{ route('favorites.toggle', $favorite->pet) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="text-red-500 hover:text-red-700" title="Remove">
                                                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                                                    </button>
                                                </form>
                                            </div>
                                            <p class="text-sm text-gray-500 mt-1">{{ $favorite->pet->breed ?? 'Unknown' }}</p>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="mt-8">
                            {{ $favorites->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
