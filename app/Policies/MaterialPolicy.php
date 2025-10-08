<?php

namespace App\Policies;

use App\Models\Material;
use App\Models\User;

class MaterialPolicy
{
    public function delete(User $user, Material $material): bool
    {
        if ($user->hasRole('super-admin')) {
            return true;
        }

        return $user->id === $material->course->lecturer_id;
    }
}
