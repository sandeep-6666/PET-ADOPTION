@extends('layouts.frontend')

@section('title', 'Adopt a Pet')

@section('content')
<section class="container-shell py-10 sm:py-12">
    <div class="mb-8">
        <h1 class="section-title">Find a Pet to Adopt</h1>
        <p class="section-copy">Filter by breed, gender, and vaccination status to discover your future companion.</p>
    </div>

    <div class="flex flex-col gap-8 lg:flex-row">
        <!-- Sidebar Filter -->
        <aside class="w-full self-start rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:sticky lg:top-28 lg:w-1/4">
            <h2 class="mb-5 text-lg font-semibold text-slate-900">Filter Pets</h2>
            <form id="filter-form" class="space-y-6">
                <!-- Search -->
                <div>
                    <label for="search" class="block text-sm font-medium text-slate-700">Search</label>
                    <input type="text" name="search" id="search" placeholder="Name or breed" class="mt-2 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500">
                </div>

                <!-- Gender -->
                <div>
                    <label for="gender" class="block text-sm font-medium text-slate-700">Gender</label>
                    <select name="gender" id="gender" class="mt-2 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500">
                        <option value="">Any Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Unknown">Unknown</option>
                    </select>
                </div>

                <!-- Vaccination Status -->
                <div>
                    <label for="vaccination_status" class="block text-sm font-medium text-slate-700">Vaccinated?</label>
                    <select name="vaccination_status" id="vaccination_status" class="mt-2 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500">
                        <option value="">Any Status</option>
                        <option value="1">Yes</option>
                        <option value="0">No</option>
                    </select>
                </div>

                <div>
                    <button type="submit" class="btn-primary w-full">
                        Apply Filters
                    </button>
                    <button type="button" id="reset-filters" class="btn-secondary mt-3 w-full">
                        Reset
                    </button>
                </div>
            </form>
        </aside>

        <!-- Pet Grid -->
        <div class="w-full lg:w-3/4">
            <div id="pets-container" class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-3">
                @include('pets._list')
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('filter-form');
        const container = document.getElementById('pets-container');
        const resetBtn = document.getElementById('reset-filters');

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            fetchPets();
        });

        resetBtn.addEventListener('click', function() {
            form.reset();
            fetchPets();
        });

        function fetchPets() {
            const formData = new FormData(form);
            const params = new URLSearchParams(formData).toString();

            fetch(`{{ route('pets.index') }}?${params}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.text())
            .then(html => {
                container.innerHTML = html;
            });
        }
    });
</script>
@endpush
