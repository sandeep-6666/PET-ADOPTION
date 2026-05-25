@extends('layouts.frontend')

@section('title', $pet->name)

@section('content')
<div class="container-shell py-10 sm:py-12">
    <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xl">
        <div class="md:flex">
            <div class="md:w-1/2">
                @if($pet->imageUrl())
                    <img class="w-full h-96 md:h-full object-cover" src="{{ $pet->imageUrl() }}" alt="{{ $pet->name }}">
                @else
                    <div class="flex h-96 w-full items-center justify-center bg-slate-100 md:h-full">
                        <span class="text-xl text-slate-500">No Image Available</span>
                    </div>
                @endif
            </div>
            <div class="flex flex-col justify-between p-8 md:w-1/2 md:p-12">
                <div>
                    <div class="flex justify-between items-start">
                        <div>
                            <h1 class="text-3xl font-extrabold text-slate-900 sm:text-4xl">{{ $pet->name }}</h1>
                            <p class="mt-2 text-xl text-slate-500">{{ $pet->breed ?? 'Unknown Breed' }}</p>
                        </div>
                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full {{ $pet->status == 'Available' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $pet->status }}
                        </span>
                    </div>

                    <div class="mt-8 grid grid-cols-2 gap-4">
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-center">
                            <span class="block text-sm uppercase tracking-wide text-slate-500">Age</span>
                            <span class="block text-lg font-semibold text-slate-900">{{ $pet->age ? $pet->age . ' months' : 'Unknown' }}</span>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-center">
                            <span class="block text-sm uppercase tracking-wide text-slate-500">Gender</span>
                            <span class="block text-lg font-semibold text-slate-900">{{ $pet->gender }}</span>
                        </div>
                        <div class="col-span-2 rounded-xl border border-slate-200 bg-slate-50 p-4 text-center">
                            <span class="block text-sm uppercase tracking-wide text-slate-500">Vaccination</span>
                            <span class="block text-lg font-semibold text-slate-900">{{ $pet->vaccination_status ? 'Vaccinated' : 'Not Vaccinated' }}</span>
                        </div>
                    </div>

                    <div class="mt-8">
                        <h2 class="mb-2 text-xl font-bold text-slate-900">About {{ $pet->name }}</h2>
                        <p class="leading-relaxed text-slate-600">{{ $pet->description ?: 'No description provided.' }}</p>
                    </div>

                    <div class="mt-6">
                        <h2 class="mb-2 text-lg font-bold text-slate-900">Shelter Information</h2>
                        <p class="text-slate-600">{{ $pet->shelter->name }}</p>
                        <p class="text-slate-600">{{ $pet->shelter->email }}</p>
                        @if($pet->shelter->phone)
                            <p class="text-slate-600">{{ $pet->shelter->phone }}</p>
                        @endif
                    </div>
                </div>

                <div class="mt-10 border-t border-slate-200 pt-6 space-y-4">
                    @if(session('success'))
                        <div class="rounded-xl bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-800">{{ session('error') }}</div>
                    @endif

                    @auth
                        @if($pet->status === 'Available')
                            <form action="{{ route('adoption.store', $pet) }}" method="POST" class="space-y-3">
                                @csrf
                                <label for="message" class="block text-sm font-semibold text-slate-700">Apply to adopt {{ $pet->name }}</label>
                                <textarea id="message" name="message" rows="3" placeholder="Tell the shelter why {{ $pet->name }} would be a great fit..." class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500">{{ old('message') }}</textarea>
                                @error('message') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                                <button type="submit" class="btn-primary w-full">Submit Adoption Request</button>
                            </form>

                            <form action="{{ route('favorites.toggle', $pet) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-secondary w-full">Save to Favorites</button>
                            </form>
                        @endif
                    @else
                        <div class="rounded-xl bg-slate-50 p-4 text-center">
                            <p class="mb-3 font-semibold text-slate-800">Interested in adopting {{ $pet->name }}?</p>
                            <a href="{{ route('register') }}" class="btn-primary inline-block">Create an account to apply</a>
                            <p class="mt-2 text-sm text-slate-500">Already registered? <a href="{{ route('login') }}" class="text-orange-600 hover:underline">Log in</a></p>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
