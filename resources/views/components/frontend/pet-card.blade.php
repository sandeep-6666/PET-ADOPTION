@props(['pet'])

@if($pet)
@php
    $petImage = null;
    if (method_exists($pet, 'imageUrl')) {
        $petImage = $pet->imageUrl();
    } elseif (isset($pet->image_path) && $pet->image_path) {
        if (str_starts_with($pet->image_path, 'http')) {
            $petImage = $pet->image_path;
        } else {
            $imagePath = preg_replace('#^/+#', '', $pet->image_path);
            if (str_starts_with($imagePath, 'storage/')) {
                $imagePath = substr($imagePath, 8);
            }
            $petImage = asset('storage/' . $imagePath);
        }
    } elseif (isset($pet->image) && $pet->image) {
        $petImage = $pet->image;
    }

    if (! $petImage && method_exists($pet, 'getFallbackImage')) {
        $petImage = $pet->getFallbackImage();
    }

    if (! $petImage) {
        $petImage = asset('images/default-pet.svg');
    }

    // Support both Eloquent models and plain objects used for dummy homepage data.
    $petRouteParam = $pet->id ?? $pet;
@endphp
<article class="card-premium group overflow-hidden rounded-2xl">
    <div class="relative">
        @if($petImage)
            <img 
                class="h-56 w-full object-cover transition duration-500 group-hover:scale-105"
                src="{{ $petImage }}"
                alt="{{ $pet->name ?? 'Pet Image' }}"
            >
        @else
            <div class="flex h-56 w-full items-center justify-center bg-slate-100">
                <span class="text-sm font-medium text-slate-500">
                    Image Coming Soon
                </span>
            </div>
        @endif

        <span class="absolute right-3 top-3 inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ ($pet->status ?? '') === 'Available' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-800 text-slate-100' }}">
            {{ $pet->status ?? 'Unknown' }}
        </span>
    </div>

    <div class="space-y-4 p-5">
        <div>
            <h3 class="text-xl font-semibold text-slate-900">
                {{ $pet->name ?? 'Unnamed Pet' }}
            </h3>

            <p class="mt-1 text-sm text-slate-500">
                {{ $pet->breed ?? 'Unknown Breed' }}
                &middot;
                {{ $pet->gender ?? 'Unknown Gender' }}
            </p>
        </div>

        <p class="line-clamp-2 text-sm leading-6 text-slate-600">
            {{ $pet->description ?? 'This pet is waiting for a loving home.' }}
        </p>

        <a href="{{ route('pets.show', $petRouteParam) }}" class="btn-primary w-full">
            Meet {{ $pet->name ?? 'Pet' }}
        </a>
    </div>
</article>
@endif