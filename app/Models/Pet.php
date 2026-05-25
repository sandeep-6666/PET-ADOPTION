<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Support\Facades\Storage;

use App\Models\User;
use App\Models\Favorite;
use App\Models\AdoptionApplication;
#[Fillable([
    'shelter_id', 'name', 'breed', 'age', 'gender', 
    'description', 'vaccination_status', 'image_path', 'status'
])]
class Pet extends Model
{
    public function imageUrl(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
            return $this->image_path;
        }

        $imagePath = preg_replace('#^/+#', '', $this->image_path);
        if (str_starts_with($imagePath, 'storage/')) {
            $imagePath = substr($imagePath, 8);
        }

        if (Storage::disk('public')->exists($imagePath)) {
            return asset('storage/' . $imagePath);
        }

        return null;
    }

    public function getImageAttribute()
    {
        return $this->image_path;
    }

    public function getFallbackImage(): string
    {
        $breed = strtolower($this->breed ?? '');
        $description = strtolower($this->description ?? '');
        $name = strtolower($this->name ?? '');

        // Keywords for cats
        $catKeywords = ['cat', 'kitten', 'feline', 'siamese', 'persian', 'shorthair', 'bengal', 'ragdoll', 'maine coon', 'tabby', 'calico', 'sphynx'];
        foreach ($catKeywords as $keyword) {
            if (str_contains($breed, $keyword) || str_contains($description, $keyword) || str_contains($name, $keyword)) {
                return asset('images/default-cat.svg');
            }
        }

        // Keywords for dogs
        $dogKeywords = ['dog', 'puppy', 'canine', 'retriever', 'shepherd', 'beagle', 'husky', 'pomeranian', 'doberman', 'rottweiler', 'collie', 'dalmatian', 'pug', 'boxer'];
        foreach ($dogKeywords as $keyword) {
            if (str_contains($breed, $keyword) || str_contains($description, $keyword) || str_contains($name, $keyword)) {
                return asset('images/default-dog.svg');
            }
        }

        return asset('images/default-pet.svg');
    }

    public function shelter()
    {
        return $this->belongsTo(User::class, 'shelter_id');
    }

    public function adoptionApplications()
    {
        return $this->hasMany(AdoptionApplication::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }
}
