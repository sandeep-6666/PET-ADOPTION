<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Pet;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@petpal.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $shelter = User::create([
            'name' => 'Happy Paws Shelter',
            'email' => 'shelter@petpal.com',
            'password' => bcrypt('password'),
            'role' => 'shelter',
            'phone' => '123-456-7890',
        ]);

        User::create([
            'name' => 'John Doe',
            'email' => 'user@petpal.com',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        $pets = [
            [
                'shelter_id' => $shelter->id,
                'name' => 'Buddy',
                'breed' => 'Golden Retriever',
                'age' => 24,
                'gender' => 'Male',
                'description' => 'Buddy is a friendly and energetic Golden Retriever who loves to play fetch.',
                'vaccination_status' => true,
                'status' => 'Available',
                'image_path' => 'https://images.unsplash.com/photo-1552053831-71594a27632d?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'shelter_id' => $shelter->id,
                'name' => 'Luna',
                'breed' => 'Siamese Cat',
                'age' => 12,
                'gender' => 'Female',
                'description' => 'Luna is a beautiful, vocal Siamese cat who enjoys sunbathing.',
                'vaccination_status' => true,
                'status' => 'Available',
                'image_path' => 'https://images.unsplash.com/photo-1513360371669-4adf3dd7dff8?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'shelter_id' => $shelter->id,
                'name' => 'Max',
                'breed' => 'German Shepherd Mix',
                'age' => 36,
                'gender' => 'Male',
                'description' => 'Max is a loyal protector looking for a family with a big yard.',
                'vaccination_status' => false,
                'status' => 'Available',
                'image_path' => 'https://images.unsplash.com/photo-1589941013453-ec89f33b5e95?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'shelter_id' => $shelter->id,
                'name' => 'Bella',
                'breed' => 'Labrador Retriever',
                'age' => 18,
                'gender' => 'Female',
                'description' => 'Bella is playful, gentle with kids, and ready for weekend adventures.',
                'vaccination_status' => true,
                'status' => 'Available',
                'image_path' => 'https://images.unsplash.com/photo-1518717758536-85ae29035b6d?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'shelter_id' => $shelter->id,
                'name' => 'Milo',
                'breed' => 'Domestic Shorthair',
                'age' => 8,
                'gender' => 'Male',
                'description' => 'Milo is a curious indoor cat who loves window watching and chin scratches.',
                'vaccination_status' => true,
                'status' => 'Available',
                'image_path' => 'https://images.unsplash.com/photo-1574158622682-e40e69881006?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'shelter_id' => $shelter->id,
                'name' => 'Daisy',
                'breed' => 'Beagle',
                'age' => 30,
                'gender' => 'Female',
                'description' => 'Daisy has a great nose for treats and an even better heart for families.',
                'vaccination_status' => false,
                'status' => 'Available',
                'image_path' => 'https://images.unsplash.com/photo-1477884213360-7e9d7dcc1e48?auto=format&fit=crop&w=800&q=80',
            ],
        ];

        foreach ($pets as $pet) {
            Pet::create($pet);
        }

        Blog::create([
            'admin_id' => $admin->id,
            'title' => 'Top 10 Tips for New Dog Owners',
            'content' => "Welcoming a new dog into your home is an exciting and rewarding experience. Here are 10 tips to ensure a smooth transition:\n\n1. Prepare your home before they arrive.\n2. Establish a routine early on.\n3. Find a good veterinarian.\n4. Start training immediately.\n5. Socialize your dog safely.",
        ]);
    }
}
