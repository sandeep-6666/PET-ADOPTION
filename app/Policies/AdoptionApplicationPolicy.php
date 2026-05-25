<?php

namespace App\Policies;

use App\Models\AdoptionApplication;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class AdoptionApplicationPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any adoption applications (admin).
     */
    public function viewAny(User $user)
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can view the adoption application.
     */
    public function view(User $user, AdoptionApplication $application)
    {
        // Users can view their own applications; admins can view all.
        return $user->id === $application->user_id || $user->role === 'admin';
    }

    /**
     * Determine whether the user can update the status (admin only).
     */
    public function updateStatus(User $user, AdoptionApplication $application)
    {
        return $user->role === 'admin';
    }
}
?>
