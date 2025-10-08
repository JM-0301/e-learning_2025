<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Material;
use App\Models\ProgramStudy;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $superAdminRole = Role::firstOrCreate(['name' => 'super-admin']);
        $adminProdiRole = Role::firstOrCreate(['name' => 'admin-prodi']);
        $lecturerRole = Role::firstOrCreate(['name' => 'dosen']);
        $studentRole = Role::firstOrCreate(['name' => 'mahasiswa']);

        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@elearning.test'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
            ]
        );
        $superAdmin->assignRole($superAdminRole);

        $programStudy = ProgramStudy::firstOrCreate(['name' => 'Teknik Informatika']);

        $adminProdi = User::firstOrCreate(
            ['email' => 'adminprodi@elearning.test'],
            [
                'name' => 'Admin Prodi',
                'password' => Hash::make('password'),
            ]
        );
        $adminProdi->assignRole($adminProdiRole);

        $lecturer = User::firstOrCreate(
            ['email' => 'dosen@elearning.test'],
            [
                'name' => 'Dosen Contoh',
                'password' => Hash::make('password'),
            ]
        );
        $lecturer->assignRole($lecturerRole);

        $course = Course::firstOrCreate(
            ['code' => 'IF101'],
            [
                'name' => 'Pemrograman Web',
                'program_study_id' => $programStudy->id,
                'lecturer_id' => $lecturer->id,
                'description' => 'Pengantar pengembangan aplikasi web modern.',
            ]
        );

        Material::firstOrCreate(
            ['course_id' => $course->id, 'title' => 'Silabus'],
            [
                'file_path' => 'materials/if101/silabus.pdf',
                'file_type' => 'pdf',
                'description' => 'Silabus perkuliahan semester genap.',
                'published_at' => now(),
            ]
        );

        $student = User::firstOrCreate(
            ['email' => 'mahasiswa@elearning.test'],
            [
                'name' => 'Mahasiswa Contoh',
                'password' => Hash::make('password'),
            ]
        );
        $student->assignRole($studentRole);
    }
}
