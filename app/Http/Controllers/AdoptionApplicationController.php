<?php

namespace App\Http\Controllers;

use App\Models\AdoptionApplication;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;

class AdoptionApplicationController extends Controller
{
    /**
     * Display a listing of the user's adoption applications.
     */
    public function index()
    {
        $applications = AdoptionApplication::with('pet')
            ->where('user_id', Auth::id())
            ->orderByDesc('submitted_at')
            ->get();
        return view('adoptions.index', compact('applications'));
    }

    /**
     * Store a new adoption application.
     */
    public function store(Request $request, Pet $pet)
    {
        // Prevent duplicate applications
        $exists = AdoptionApplication::where('user_id', Auth::id())
            ->where('pet_id', $pet->id)
            ->exists();
        if ($exists) {
            return Redirect::back()->with('error', 'You already submitted an application for this pet.');
        }

        $validated = $request->validate([
            'message' => 'nullable|string|max:2000',
        ]);

        $application = AdoptionApplication::create([
            'user_id' => Auth::id(),
            'pet_id' => $pet->id,
            'message' => $validated['message'] ?? null,
        ]);

        // Notify user of pending status (could fire a notification)
        $application->user->notify(new \App\Notifications\AdoptionStatusChanged($application));

        return Redirect::route('adoptions.index')->with('success', 'Your adoption application has been submitted.');
    }

    /**
     * Show a single application (user view).
     */
    public function show(AdoptionApplication $application)
    {
        // Ensure the user owns the application
        if ($application->user_id !== Auth::id()) {
            abort(403);
        }
        $application->load('pet');
        return view('adoptions.show', compact('application'));
    }

    /**
     * Cancel a pending adoption application.
     */
    public function cancel(AdoptionApplication $application)
    {
        // Ensure the user owns the application
        if ($application->user_id !== Auth::id()) {
            abort(403);
        }

        // Only allow cancelling if pending
        if ($application->status !== 'pending') {
            return Redirect::back()->with('error', 'You can only cancel pending applications.');
        }

        $application->delete();

        return Redirect::route('dashboard')->with('success', 'Your adoption application has been successfully cancelled.');
    }

    /**
     * Update application status (Shelter Action).
     */
    public function updateStatus(Request $request, AdoptionApplication $application)
    {
        // Ensure the logged-in shelter owns the pet
        if (Auth::user()->role !== 'shelter' || $application->pet->shelter_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,processing,approved,rejected,completed',
            'admin_notes' => 'nullable|string',
        ]);

        $application->update([
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'] ?? $application->admin_notes,
        ]);

        // If approved, mark the pet's status accordingly
        if ($validated['status'] === 'approved') {
            $application->pet->update(['status' => 'Adopted']);
        }

        // Send status change notification to user
        $application->user->notify(new \App\Notifications\AdoptionStatusChanged($application));

        return Redirect::back()->with('success', 'Application status updated successfully.');
    }
}

?>
