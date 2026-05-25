<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorite;
use App\Models\Pet;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = auth()->user()->favorites()->with('pet')->latest()->paginate(12);
        return view('favorites.index', compact('favorites'));
    }

    public function toggle(Pet $pet)
    {
        $user = auth()->user();
        $favorite = Favorite::where('user_id', $user->id)->where('pet_id', $pet->id)->first();

        if ($favorite) {
            $favorite->delete();
            return back()->with('success', 'Removed from favorites.');
        } else {
            Favorite::create([
                'user_id' => $user->id,
                'pet_id' => $pet->id,
            ]);
            return back()->with('success', 'Added to favorites.');
        }
    }
}
