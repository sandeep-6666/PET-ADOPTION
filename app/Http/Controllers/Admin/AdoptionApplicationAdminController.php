<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdoptionApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\View;

class AdoptionApplicationAdminController extends Controller
{
    /**
     * Display a list of all adoption applications for admin.
     */
    public function index(Request $request)
    {
        $query = AdoptionApplication::with(['user', 'pet']);
        // Filter by status if provided
        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }
        // Search by user name or pet name
        if ($search = $request->query('search')) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhereHas('pet', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }
        $applications = $query->orderByDesc('submitted_at')->paginate(15);
        return view('admin.adoptions.index', compact('applications'));
    }

    /**
     * Show details of a single adoption application.
     */
    public function show(AdoptionApplication $application)
    {
        $application->load(['user', 'pet']);
        return view('admin.adoptions.show', compact('application'));
    }

    /**
     * Update the status of an adoption application.
     */
    public function updateStatus(Request $request, AdoptionApplication $application)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,accepted,rejected',
            'admin_notes' => 'nullable|string',
        ]);

        if ($validated['status'] === 'accepted') {
            $validated['status'] = 'approved';
        }

        $application->update($validated);

        // If approved/accepted, mark the pet's status accordingly
        if ($validated['status'] === 'approved') {
            $application->pet->update(['status' => 'Adopted']);
        }

        // Notify the user about status change
        $application->user->notify(new \App\Notifications\AdoptionStatusChanged($application));
        
        return Redirect::back()->with('success', 'Application status updated.');
    }

    /**
     * Delete an adoption application request.
     */
    public function destroy(Request $request, AdoptionApplication $application)
    {
        $pet = $application->pet;

        // If the pet was adopted through this application, revert status back to "Available"
        if ($pet && ($application->status === 'approved' || $application->status === 'completed')) {
            $pet->update(['status' => 'Available']);
        }

        $application->delete();

        // If the referrer is the details page of the deleted request, redirect to the index
        if (str_contains($request->header('referer', ''), 'adoptions/' . $application->id)) {
            return Redirect::route('admin.adoptions.index')->with('success', 'Adoption application deleted successfully.');
        }

        return Redirect::back()->with('success', 'Adoption application deleted successfully.');
    }
}
?>
