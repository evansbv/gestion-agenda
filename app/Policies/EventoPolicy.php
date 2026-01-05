<?php

namespace App\Policies;

use App\Models\Evento;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class EventoPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Evento $evento): bool
    {
        return $evento->user_id === $user->id
            || $evento->participantes->contains($user->id);
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Evento $evento): bool
    {
        return $evento->user_id === $user->id;
    }

    public function delete(User $user, Evento $evento): bool
    {
        return $evento->user_id === $user->id;
    }

    public function restore(User $user, Evento $evento): bool
    {
        return $evento->user_id === $user->id;
    }

    public function forceDelete(User $user, Evento $evento): bool
    {
        return $evento->user_id === $user->id;
    }
}
