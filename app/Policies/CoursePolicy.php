<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;

class CoursePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['super-admin', 'admin-prodi', 'dosen', 'mahasiswa']);
    }

    public function view(User $user, Course $course): bool
    {
        if ($user->hasRole('super-admin')) {
            return true;
        }

        if ($user->hasRole('admin-prodi')) {
            return true;
        }

        if ($user->hasRole('dosen')) {
            return $course->lecturer_id === $user->id;
        }

        return $user->hasRole('mahasiswa');
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['super-admin', 'admin-prodi']);
    }

    public function update(User $user, Course $course): bool
    {
        if ($user->hasRole('super-admin')) {
            return true;
        }

        if ($user->hasRole('admin-prodi')) {
            return true;
        }

        if ($user->hasRole('dosen')) {
            return $course->lecturer_id === $user->id;
        }

        return false;
    }

    public function delete(User $user, Course $course): bool
    {
        return $user->hasAnyRole(['super-admin', 'admin-prodi']);
    }

    public function uploadMaterial(User $user, Course $course): bool
    {
        return $user->hasRole('super-admin') || $course->lecturer_id === $user->id;
    }
}
