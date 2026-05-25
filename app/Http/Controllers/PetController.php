<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pet;

class PetController extends Controller
{
    public function home()
    {
        $pets = Pet::latest()->take(6)->get();
        return view('home', compact('pets'));
    }

    public function index(Request $request)
    {
        $query = Pet::query()->where('status', 'Available');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('breed', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        if ($request->filled('vaccination_status')) {
            $query->where('vaccination_status', filter_var($request->vaccination_status, FILTER_VALIDATE_BOOLEAN));
        }

        $pets = $query->latest()->paginate(12);

        if ($request->ajax()) {
            return view('pets._list', compact('pets'))->render();
        }

        return view('pets.index', compact('pets'));
    }

    public function show(Pet $pet)
    {
        return view('pets.show', compact('pet'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'shelter') {
            abort(403, 'Only shelters can list pets.');
        }

        return view('pets.create');
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'shelter') {
            abort(403, 'Only shelters can list pets.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'breed' => 'nullable|string|max:255',
            'age' => 'nullable|integer',
            'gender' => 'required|in:Male,Female,Unknown',
            'description' => 'nullable|string',
            'vaccination_status' => 'boolean',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('pets', 'public');
        }

        $validated['shelter_id'] = auth()->id();
        $validated['vaccination_status'] = $request->has('vaccination_status');
        $validated['status'] = 'Available';

        Pet::create($validated);

        return redirect()->route('dashboard')->with('success', 'Pet listed successfully.');
    }

    public function edit(Pet $pet)
    {
        if (auth()->id() !== $pet->shelter_id) {
            abort(403);
        }
        return view('pets.edit', compact('pet'));
    }

    public function update(Request $request, Pet $pet)
    {
        if (auth()->id() !== $pet->shelter_id) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'breed' => 'nullable|string|max:255',
            'age' => 'nullable|integer',
            'gender' => 'required|in:Male,Female,Unknown',
            'description' => 'nullable|string',
            'vaccination_status' => 'boolean',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('pets', 'public');
        }

        $validated['vaccination_status'] = $request->has('vaccination_status');

        $pet->update($validated);

        return redirect()->route('dashboard')->with('success', 'Pet updated successfully.');
    }

    public function destroy(Pet $pet)
    {
        if (auth()->id() !== $pet->shelter_id) {
            abort(403);
        }
        $pet->delete();
        return redirect()->route('dashboard')->with('success', 'Pet deleted successfully.');
    }
}
