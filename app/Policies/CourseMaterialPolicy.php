<?php

namespace App\Policies;

use App\Models\CourseMaterial;
use App\Models\User;

class CourseMaterialPolicy
{
    public function view(User $user, CourseMaterial $material): bool
    {
        if ($user->hasRole(['super-admin', 'admin-prodi'])) {
            return true;
        }

        if ($user->hasRole('dosen')) {
            $teachingCourseIds = $user->teachingCourses()->pluck('courses.id');
            return $material->created_by === $user->id || $teachingCourseIds->contains($material->course_id);
        }

        if ($user->hasRole('mahasiswa')) {
            $enrolledCourseIds = $user->enrolledCourses()->pluck('courses.id');
            return $material->visibility === 'public' || $enrolledCourseIds->contains($material->course_id);
        }

        return $material->visibility === 'public';
    }

    public function update(User $user, CourseMaterial $material): bool
    {
        return $user->hasRole(['super-admin', 'admin-prodi']) || $material->created_by === $user->id;
    }

    public function delete(User $user, CourseMaterial $material): bool
    {
        return $user->hasRole(['super-admin', 'admin-prodi']) || $material->created_by === $user->id;
    }
}
