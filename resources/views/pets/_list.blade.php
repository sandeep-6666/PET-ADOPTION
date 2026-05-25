@forelse($pets as $pet)
    <x-frontend.pet-card :pet="$pet" />
@empty
    <x-frontend.empty-state
        title="No pets match your filters"
        description="Try changing your search terms or clear the filters to see more adorable pets."
    />
@endforelse

@if($pets->hasPages())
<div class="col-span-full mt-6">
    {{ $pets->links() }}
</div>
@endif
