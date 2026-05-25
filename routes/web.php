<?php


use App\Http\Controllers\BlogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdoptionApplicationController;
use App\Http\Controllers\Admin\AdoptionApplicationAdminController;

Route::get('/', [PetController::class, 'home'])->name('home');
Route::get('/pets', [PetController::class, 'index'])->name('pets.index');
Route::get('/pets/{pet}', [PetController::class, 'show'])->name('pets.show');
Route::get('/blogs', [BlogController::class, 'index'])->name('blogs.index');
Route::get('/blogs/{blog}', [BlogController::class, 'show'])->name('blogs.show');

$breeds = [
    'golden-retriever' => [
        'name' => 'Golden Retriever',
        'animal' => 'Dog',
        'lifespan' => '10-12 years',
        'temperament' => 'Friendly',
        'energy' => 'High',
        'good_with_kids' => 'Yes',
        'best_for' => ['Family', 'Kids'],
        'grooming_level' => 4, // 1-5
        'personality' => ['Gentle', 'Smart', 'Affectionate'],
        'grooming' => 'High - weekly brushing required',
        'care_needs' => 'Daily walks, mental stimulation, and social interaction.',
        'description' => 'Golden Retrievers are affectionate and intelligent family dogs. They are easy to train and enjoy active homes.',
        'image' => 'https://images.unsplash.com/photo-1552053831-71594a27632d?auto=format&fit=crop&w=1200&q=80',
    ],
    'labrador-retriever' => [
        'name' => 'Labrador Retriever',
        'animal' => 'Dog',
        'lifespan' => '10-12 years',
        'temperament' => 'Friendly',
        'energy' => 'High',
        'good_with_kids' => 'Yes',
        'best_for' => ['Family', 'Kids'],
        'grooming_level' => 3,
        'personality' => ['Playful', 'Loyal', 'Trainable'],
        'grooming' => 'Medium - weekly brushing',
        'care_needs' => 'Exercise, training, and interactive play.',
        'description' => 'Labs are eager-to-please, social dogs that thrive with daily activity and family time.',
        'image' => 'https://images.unsplash.com/photo-1518717758536-85ae29035b6d?auto=format&fit=crop&w=1200&q=80',
    ],
    'persian-cat' => [
        'name' => 'Persian Cat',
        'animal' => 'Cat',
        'lifespan' => '12-16 years',
        'temperament' => 'Calm',
        'energy' => 'Low',
        'good_with_kids' => 'Yes',
        'best_for' => ['Apartment', 'Family'],
        'grooming_level' => 5,
        'personality' => ['Quiet', 'Gentle', 'Cuddly'],
        'grooming' => 'High - daily coat care needed',
        'care_needs' => 'Indoor environment, clean litter area, and regular grooming.',
        'description' => 'Persian cats are quiet, gentle companions. They love comfortable indoor spaces and a predictable daily routine.',
        'image' => 'https://images.unsplash.com/photo-1592194996308-7b43878e84a6?auto=format&fit=crop&w=1200&q=80',
    ],
    'cockatiel' => [
        'name' => 'Cockatiel',
        'animal' => 'Bird',
        'lifespan' => '15-20 years',
        'temperament' => 'Friendly',
        'energy' => 'Medium',
        'good_with_kids' => 'No',
        'best_for' => ['Beginner', 'Apartment'],
        'grooming_level' => 2,
        'personality' => ['Social', 'Curious', 'Vocal'],
        'grooming' => 'Low - regular cage and feather hygiene',
        'care_needs' => 'Spacious cage, social time, and nutrient-rich seed/pellet mix.',
        'description' => 'Cockatiels are social birds known for whistles and bonding behavior. They do best with daily human interaction.',
        'image' => 'https://images.unsplash.com/photo-1522858547137-f1dcec554f55?auto=format&fit=crop&w=1200&q=80',
    ],
    'beagle' => [
        'name' => 'Beagle',
        'animal' => 'Dog',
        'lifespan' => '12-15 years',
        'temperament' => 'Friendly',
        'energy' => 'High',
        'good_with_kids' => 'Yes',
        'best_for' => ['Family', 'Kids'],
        'grooming_level' => 2,
        'personality' => ['Curious', 'Playful', 'Food-motivated'],
        'grooming' => 'Low - occasional brushing',
        'care_needs' => 'Daily exercise, scent games, and consistent training.',
        'description' => 'Beagles are cheerful scent hounds. They are curious and playful, making them great family pets when exercised well.',
        'image' => 'https://images.unsplash.com/photo-1505628346881-b72b27e84530?auto=format&fit=crop&w=1200&q=80',
    ],
    'husky' => [
        'name' => 'Siberian Husky',
        'animal' => 'Dog',
        'lifespan' => '12-14 years',
        'temperament' => 'Calm',
        'energy' => 'High',
        'good_with_kids' => 'Yes',
        'best_for' => ['Active Home', 'Family'],
        'grooming_level' => 5,
        'personality' => ['Independent', 'Athletic', 'Talkative'],
        'grooming' => 'High - seasonal shedding',
        'care_needs' => 'Long walks, cool environment, and consistent training.',
        'description' => 'Huskies are athletic and independent dogs that love running and structured routines.',
        'image' => 'https://images.unsplash.com/photo-1517423440428-a5a00ad493e8?auto=format&fit=crop&w=1200&q=80',
    ],
    'pomeranian' => [
        'name' => 'Pomeranian',
        'animal' => 'Dog',
        'lifespan' => '12-16 years',
        'temperament' => 'Friendly',
        'energy' => 'Medium',
        'good_with_kids' => 'Yes',
        'best_for' => ['Apartment', 'Family'],
        'grooming_level' => 4,
        'personality' => ['Confident', 'Alert', 'Cuddly'],
        'grooming' => 'High - frequent brushing',
        'care_needs' => 'Gentle exercise, coat care, and socialization.',
        'description' => 'Pomeranians are confident little companions with fluffy coats and bright personalities.',
        'image' => 'https://images.unsplash.com/photo-1612536057832-2ff7ead58194?auto=format&fit=crop&w=1200&q=80',
    ],
    'german-shepherd' => [
        'name' => 'German Shepherd',
        'animal' => 'Dog',
        'lifespan' => '9-13 years',
        'temperament' => 'Friendly',
        'energy' => 'High',
        'good_with_kids' => 'Yes',
        'best_for' => ['Family', 'Guard'],
        'grooming_level' => 4,
        'personality' => ['Protective', 'Smart', 'Loyal'],
        'grooming' => 'Medium - regular brushing',
        'care_needs' => 'Training, mental work, and daily exercise.',
        'description' => 'German Shepherds are intelligent working dogs known for loyalty, trainability, and strong bonds with families.',
        'image' => 'https://images.unsplash.com/photo-1589941013453-ec89f33b5e95?auto=format&fit=crop&w=1200&q=80',
    ],
    'shih-tzu' => [
        'name' => 'Shih Tzu',
        'animal' => 'Dog',
        'lifespan' => '10-16 years',
        'temperament' => 'Calm',
        'energy' => 'Low',
        'good_with_kids' => 'Yes',
        'best_for' => ['Apartment', 'Family'],
        'grooming_level' => 5,
        'personality' => ['Affectionate', 'Gentle', 'Adaptable'],
        'grooming' => 'High - frequent grooming',
        'care_needs' => 'Coat care, short walks, and comfortable indoor time.',
        'description' => 'Shih Tzus are affectionate lap dogs with a calm temperament, ideal for apartments and relaxed routines.',
        'image' => 'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1200&q=80',
    ],
    'doberman' => [
        'name' => 'Doberman',
        'animal' => 'Dog',
        'lifespan' => '10-13 years',
        'temperament' => 'Aggressive',
        'energy' => 'High',
        'good_with_kids' => 'Yes',
        'best_for' => ['Guard', 'Active Home'],
        'grooming_level' => 2,
        'personality' => ['Alert', 'Loyal', 'Athletic'],
        'grooming' => 'Low - short coat',
        'care_needs' => 'Training, daily exercise, and mental stimulation.',
        'description' => 'Dobermans are confident, athletic dogs that thrive with consistent training and an active lifestyle.',
        'image' => 'https://images.unsplash.com/photo-1552053831-71594a27632d?auto=format&fit=crop&w=1400&q=70',
    ],
    'rottweiler' => [
        'name' => 'Rottweiler',
        'animal' => 'Dog',
        'lifespan' => '9-10 years',
        'temperament' => 'Aggressive',
        'energy' => 'Medium',
        'good_with_kids' => 'Yes',
        'best_for' => ['Guard', 'Family'],
        'grooming_level' => 2,
        'personality' => ['Protective', 'Steady', 'Confident'],
        'grooming' => 'Low - short coat',
        'care_needs' => 'Early socialization, training, and structured routines.',
        'description' => 'Rottweilers are strong, loyal dogs that bond deeply with families when trained and socialized well.',
        'image' => 'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=1200&q=80',
    ],
    'border-collie' => [
        'name' => 'Border Collie',
        'animal' => 'Dog',
        'lifespan' => '12-15 years',
        'temperament' => 'Friendly',
        'energy' => 'High',
        'good_with_kids' => 'Yes',
        'best_for' => ['Active Home', 'Training'],
        'grooming_level' => 3,
        'personality' => ['Brilliant', 'Energetic', 'Focused'],
        'grooming' => 'Medium - regular brushing',
        'care_needs' => 'High daily exercise and mental work (tricks, agility).',
        'description' => 'Border Collies are among the smartest dog breeds—best for active families and training-focused homes.',
        'image' => 'https://images.unsplash.com/photo-1558788353-f76d92427f16?auto=format&fit=crop&w=1200&q=80',
    ],
    'dalmatian' => [
        'name' => 'Dalmatian',
        'animal' => 'Dog',
        'lifespan' => '11-13 years',
        'temperament' => 'Friendly',
        'energy' => 'High',
        'good_with_kids' => 'Yes',
        'best_for' => ['Active Home', 'Family'],
        'grooming_level' => 3,
        'personality' => ['Playful', 'Outgoing', 'Athletic'],
        'grooming' => 'Medium - regular brushing',
        'care_needs' => 'Daily activity and consistent training.',
        'description' => 'Dalmatians are energetic dogs with a unique spotted coat and a love for movement and play.',
        'image' => 'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1400&q=60',
    ],
    'pug' => [
        'name' => 'Pug',
        'animal' => 'Dog',
        'lifespan' => '12-15 years',
        'temperament' => 'Calm',
        'energy' => 'Low',
        'good_with_kids' => 'Yes',
        'best_for' => ['Apartment', 'Family'],
        'grooming_level' => 3,
        'personality' => ['Charming', 'Cuddly', 'Goofy'],
        'grooming' => 'Medium - shedding management',
        'care_needs' => 'Short walks, weight management, and cool environment.',
        'description' => 'Pugs are lovable companion dogs known for their funny personalities and apartment-friendly routines.',
        'image' => 'https://images.unsplash.com/photo-1525253086316-d0c936c814f8?auto=format&fit=crop&w=1200&q=80',
    ],
    'boxer' => [
        'name' => 'Boxer',
        'animal' => 'Dog',
        'lifespan' => '10-12 years',
        'temperament' => 'Friendly',
        'energy' => 'High',
        'good_with_kids' => 'Yes',
        'best_for' => ['Family', 'Active Home'],
        'grooming_level' => 2,
        'personality' => ['Playful', 'Protective', 'Social'],
        'grooming' => 'Low - short coat',
        'care_needs' => 'Exercise, training, and play-based bonding.',
        'description' => 'Boxers are energetic, family-friendly dogs that love playtime and thrive with daily activity.',
        'image' => 'https://images.unsplash.com/photo-1537151625747-768eb6cf92b2?auto=format&fit=crop&w=1200&q=80',
    ],
    'siamese-cat' => [
        'name' => 'Siamese Cat',
        'animal' => 'Cat',
        'lifespan' => '12-18 years',
        'temperament' => 'Friendly',
        'energy' => 'High',
        'good_with_kids' => 'Yes',
        'grooming' => 'Low - short coat',
        'care_needs' => 'Interactive toys, active play sessions, and social company.',
        'description' => 'Siamese cats are vocal and highly intelligent. They crave attention and may become loud if left alone for long periods.',
        'image' => 'https://images.unsplash.com/photo-1511044568932-338cba0ad803?auto=format&fit=crop&w=1200&q=80',
    ],
    'maine-coon' => [
        'name' => 'Maine Coon',
        'animal' => 'Cat',
        'lifespan' => '12-15 years',
        'temperament' => 'Calm',
        'energy' => 'Medium',
        'good_with_kids' => 'Yes',
        'grooming' => 'Medium - regular brushing',
        'care_needs' => 'Large litter box, brushing, and interactive play.',
        'description' => 'Maine Coons are gentle “gentle giants” known for their friendly nature and fluffy coats.',
        'image' => 'https://images.unsplash.com/photo-1518791841217-8f162f1e1131?auto=format&fit=crop&w=1200&q=80',
    ],
    'british-shorthair' => [
        'name' => 'British Shorthair',
        'animal' => 'Cat',
        'lifespan' => '12-17 years',
        'temperament' => 'Calm',
        'energy' => 'Low',
        'good_with_kids' => 'Yes',
        'grooming' => 'Low - weekly brushing',
        'care_needs' => 'Balanced diet and indoor enrichment.',
        'description' => 'British Shorthairs are easygoing and independent, ideal for calm households.',
        'image' => 'https://images.unsplash.com/photo-1543852786-1cf6624b9987?auto=format&fit=crop&w=1200&q=80',
    ],
    'bengal-cat' => [
        'name' => 'Bengal',
        'animal' => 'Cat',
        'lifespan' => '12-16 years',
        'temperament' => 'Friendly',
        'energy' => 'High',
        'good_with_kids' => 'Yes',
        'best_for' => ['Active Home'],
        'grooming_level' => 2,
        'personality' => ['Energetic', 'Curious', 'Playful'],
        'grooming' => 'Low - short coat',
        'care_needs' => 'Daily play, climbing spaces, puzzle toys.',
        'description' => 'Bengals are active, athletic cats with a striking coat and a love for interactive play.',
        'image' => 'https://images.unsplash.com/photo-1543852786-1cf6624b9987?auto=format&fit=crop&w=1200&q=70',
    ],
    'ragdoll' => [
        'name' => 'Ragdoll',
        'animal' => 'Cat',
        'lifespan' => '12-17 years',
        'temperament' => 'Calm',
        'energy' => 'Low',
        'good_with_kids' => 'Yes',
        'best_for' => ['Family', 'Apartment'],
        'grooming_level' => 3,
        'personality' => ['Gentle', 'Affectionate', 'Relaxed'],
        'grooming' => 'Medium - regular brushing',
        'care_needs' => 'Indoor play, brushing, calm routines.',
        'description' => 'Ragdolls are gentle, affectionate cats known for their relaxed nature and family-friendly temperament.',
        'image' => 'https://images.unsplash.com/photo-1518791841217-8f162f1e1131?auto=format&fit=crop&w=1200&q=70',
    ],
    'budgerigar' => [
        'name' => 'Budgerigar',
        'animal' => 'Bird',
        'lifespan' => '8-12 years',
        'temperament' => 'Calm',
        'energy' => 'Medium',
        'good_with_kids' => 'Yes',
        'grooming' => 'Low - simple grooming and cage cleaning',
        'care_needs' => 'Fresh food, social enrichment, and regular cage maintenance.',
        'description' => 'Budgies are beginner-friendly birds. They are playful, social, and can learn basic sounds with daily attention.',
        'image' => 'https://images.unsplash.com/photo-1444464666168-49d633b86797?auto=format&fit=crop&w=1200&q=80',
    ],
    'lovebird' => [
        'name' => 'Lovebird',
        'animal' => 'Bird',
        'lifespan' => '10-15 years',
        'temperament' => 'Friendly',
        'energy' => 'High',
        'good_with_kids' => 'Yes',
        'grooming' => 'Low - cage hygiene',
        'care_needs' => 'Daily interaction, foraging toys, and a balanced pellet diet.',
        'description' => 'Lovebirds are playful parrots that bond strongly and enjoy interactive toys and routines.',
        'image' => 'https://images.unsplash.com/photo-1552728089-57bdde30beb3?auto=format&fit=crop&w=1200&q=80',
    ],
    'parrot' => [
        'name' => 'Parrot',
        'animal' => 'Bird',
        'lifespan' => '20-50 years',
        'temperament' => 'Friendly',
        'energy' => 'High',
        'good_with_kids' => 'Yes',
        'best_for' => ['Experienced'],
        'grooming_level' => 3,
        'personality' => ['Smart', 'Social', 'Vocal'],
        'grooming' => 'Medium - enrichment and hygiene',
        'care_needs' => 'Daily interaction, large cage, enrichment, balanced diet.',
        'description' => 'Parrots are intelligent, social birds that thrive with routine, enrichment, and consistent handling.',
        'image' => 'https://images.unsplash.com/photo-1552728089-57bdde30beb3?auto=format&fit=crop&w=1200&q=80',
    ],
    'macaw' => [
        'name' => 'Macaw',
        'animal' => 'Bird',
        'lifespan' => '30-60 years',
        'temperament' => 'Friendly',
        'energy' => 'High',
        'good_with_kids' => 'No',
        'best_for' => ['Experienced'],
        'grooming_level' => 3,
        'personality' => ['Bold', 'Vocal', 'Intelligent'],
        'grooming' => 'Medium - enrichment and hygiene',
        'care_needs' => 'Very large space, strong enrichment routine, consistent social time.',
        'description' => 'Macaws are large parrots with vibrant colors and strong personalities, best for experienced owners.',
        'image' => 'https://images.unsplash.com/photo-1522858547137-f1dcec554f55?auto=format&fit=crop&w=1400&q=60',
    ],
    'canary' => [
        'name' => 'Canary',
        'animal' => 'Bird',
        'lifespan' => '10-15 years',
        'temperament' => 'Calm',
        'energy' => 'Medium',
        'good_with_kids' => 'Yes',
        'best_for' => ['Beginner', 'Apartment'],
        'grooming_level' => 2,
        'personality' => ['Cheerful', 'Gentle', 'Independent'],
        'grooming' => 'Low - cage hygiene',
        'care_needs' => 'Clean cage, fresh water, balanced seed/pellet mix.',
        'description' => 'Canaries are gentle singing birds that do well with simple routines and clean habitat care.',
        'image' => 'https://images.unsplash.com/photo-1452570053594-1b985d6ea890?auto=format&fit=crop&w=1200&q=80',
    ],
    'holland-lop' => [
        'name' => 'Holland Lop',
        'animal' => 'Rabbit',
        'lifespan' => '7-12 years',
        'temperament' => 'Calm',
        'energy' => 'Medium',
        'good_with_kids' => 'Yes',
        'grooming' => 'Low - regular brushing',
        'care_needs' => 'Hay-first diet, safe indoor space, and gentle handling.',
        'description' => 'Holland Lops are friendly rabbits known for their floppy ears and gentle temperament.',
        'image' => 'https://images.unsplash.com/photo-1585110396000-c9ffd4e4b308?auto=format&fit=crop&w=1200&q=80',
    ],
    'mini-rex' => [
        'name' => 'Mini Rex',
        'animal' => 'Rabbit',
        'lifespan' => '7-10 years',
        'temperament' => 'Friendly',
        'energy' => 'Medium',
        'good_with_kids' => 'Yes',
        'grooming' => 'Low - short plush coat',
        'care_needs' => 'Hay diet, supervised exercise time, and enrichment toys.',
        'description' => 'Mini Rex rabbits have a soft plush coat and do well in calm homes with regular play.',
        'image' => 'https://images.unsplash.com/photo-1591561582301-7ce6588cc286?auto=format&fit=crop&w=1200&q=80',
    ],
    'lionhead' => [
        'name' => 'Lionhead',
        'animal' => 'Rabbit',
        'lifespan' => '7-9 years',
        'temperament' => 'Calm',
        'energy' => 'Medium',
        'good_with_kids' => 'Yes',
        'grooming' => 'High - mane brushing',
        'care_needs' => 'Hay-first diet, gentle grooming, and quiet safe space.',
        'description' => 'Lionhead rabbits have a fluffy mane and thrive with gentle handling and grooming care.',
        'image' => 'https://images.unsplash.com/photo-1583301286816-f4f05e1e8b25?auto=format&fit=crop&w=1200&q=80',
    ],
    'dutch-rabbit' => [
        'name' => 'Dutch Rabbit',
        'animal' => 'Rabbit',
        'lifespan' => '5-8 years',
        'temperament' => 'Friendly',
        'energy' => 'Medium',
        'good_with_kids' => 'Yes',
        'best_for' => ['Family', 'Beginner'],
        'grooming_level' => 2,
        'personality' => ['Social', 'Curious', 'Gentle'],
        'grooming' => 'Low - regular brushing',
        'care_needs' => 'Hay-first diet, safe play area, gentle handling.',
        'description' => 'Dutch rabbits are friendly and social, known for their distinctive coat pattern and gentle nature.',
        'image' => 'https://images.unsplash.com/photo-1591561582301-7ce6588cc286?auto=format&fit=crop&w=1200&q=70',
    ],
];

Route::get('/breeds', function () use ($breeds) {
    return view('breeds.index', ['breeds' => $breeds]);
})->name('breeds.index');

Route::get('/breeds/{slug}', function (string $slug) use ($breeds) {
    abort_unless(array_key_exists($slug, $breeds), 404);
    return view('breeds.show', ['breed' => $breeds[$slug]]);
})->name('breeds.show');

Route::view('/behavior', 'pages.behavior')->name('behavior');
Route::view('/pet-care', 'pages.pet-care')->name('pet-care');
Route::view('/feeding', 'pages.feeding')->name('feeding');
Route::view('/training', 'pages.training')->name('training');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/pets/{pet}/favorite', [FavoriteController::class, 'toggle'])->name('favorites.toggle');



    // User adoption application routes
    Route::get('/my-applications', [AdoptionApplicationController::class, 'index'])->name('adoptions.index');
    Route::post('/pets/{pet}/apply', [AdoptionApplicationController::class, 'store'])->name('adoptions.store');
    Route::post('/pets/{pet}/apply-singular', [AdoptionApplicationController::class, 'store'])->name('adoption.store'); // Alias singular route
    Route::get('/adoptions/{application}', [AdoptionApplicationController::class, 'show'])->name('adoptions.show');
    Route::delete('/adoptions/{application}/cancel', [AdoptionApplicationController::class, 'cancel'])->name('adoptions.cancel');

    // Shelter routes
    Route::get('/shelter/pets/create', [PetController::class, 'create'])->name('shelter.pets.create');
    Route::post('/shelter/pets', [PetController::class, 'store'])->name('shelter.pets.store');
    Route::get('/shelter/pets/{pet}/edit', [PetController::class, 'edit'])->name('shelter.pets.edit');
    Route::put('/shelter/pets/{pet}', [PetController::class, 'update'])->name('shelter.pets.update');
    Route::delete('/shelter/pets/{pet}', [PetController::class, 'destroy'])->name('shelter.pets.destroy');
    Route::patch('/shelter/requests/{application}', [AdoptionApplicationController::class, 'updateStatus'])->name('shelter.requests.update');

    // Admin routes (adoption applications and blogs) protected by role:admin middleware
    Route::middleware('role:admin')->group(function () {
        // Admin adoption application routes
        Route::get('/admin/adoptions', [AdoptionApplicationAdminController::class, 'index'])->name('admin.adoptions.index');
        Route::post('/admin/adoptions/{application}/status', [AdoptionApplicationAdminController::class, 'updateStatus'])->name('admin.adoptions.updateStatus');
        Route::get('/admin/adoptions/{application}', [AdoptionApplicationAdminController::class, 'show'])->name('admin.adoptions.show');
        Route::delete('/admin/adoptions/{application}', [AdoptionApplicationAdminController::class, 'destroy'])->name('admin.adoptions.destroy');

        // Admin blog routes
        Route::get('/admin/blogs/create', [BlogController::class, 'create'])->name('admin.blogs.create');
        Route::post('/admin/blogs', [BlogController::class, 'store'])->name('admin.blogs.store');
        Route::get('/admin/blogs/{blog}/edit', [BlogController::class, 'edit'])->name('admin.blogs.edit');
        Route::put('/admin/blogs/{blog}', [BlogController::class, 'update'])->name('admin.blogs.update');
        Route::delete('/admin/blogs/{blog}', [BlogController::class, 'destroy'])->name('admin.blogs.destroy');
    });
});

require __DIR__.'/auth.php';
