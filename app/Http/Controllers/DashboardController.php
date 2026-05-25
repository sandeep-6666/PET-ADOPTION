<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pet;


class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            $stats = [
                'users' => \App\Models\User::count(),
                'pets' => Pet::count(),
                'requests' => \App\Models\AdoptionApplication::count(),
            ];
            $applications = \App\Models\AdoptionApplication::with(['user', 'pet'])->orderByDesc('submitted_at')->get();
            return view('dashboard.admin', compact('stats', 'applications'));
        } 
        
        if ($user->role === 'shelter') {
            $pets = $user->pets()->latest()->get();
            $requests = \App\Models\AdoptionApplication::whereHas('pet', function($query) use ($user) {
                $query->where('shelter_id', $user->id);
            })->with(['user', 'pet'])->latest()->get();
            return view('dashboard.shelter', compact('pets', 'requests'));
        }

        // Adopter (user)
        $applications = $user->adoptionApplications()->with(['pet', 'pet.shelter'])->latest()->get();
        $favorites = $user->favorites()->with(['pet', 'pet.shelter'])->latest()->get();
        
        $stats = [
            'total_applications' => $applications->count(),
            'approved_applications' => $applications->where('status', 'approved')->count(),
            'pending_applications' => $applications->whereIn('status', ['pending', 'processing'])->count(),
            'saved_pets' => $favorites->count(),
        ];

        return view('dashboard.user', compact('applications', 'favorites', 'stats'));
    }
}
