<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
            ]
        );
        $superAdmin->assignRole('super-admin');

        $studyProgram = StudyProgram::first();

        $adminProdi = User::firstOrCreate(
            ['email' => 'adminprodi@example.com'],
            [
                'name' => 'Admin Prodi',
                'study_program_id' => $studyProgram?->id,
                'password' => Hash::make('password'),
            ]
        );
        $adminProdi->assignRole('admin-prodi');

        $lecturer = User::firstOrCreate(
            ['email' => 'dosen@example.com'],
            [
                'name' => 'Dosen Pengajar',
                'study_program_id' => $studyProgram?->id,
                'password' => Hash::make('password'),
            ]
        );
        $lecturer->assignRole('dosen');

        $student = User::firstOrCreate(
            ['email' => 'mahasiswa@example.com'],
            [
                'name' => 'Mahasiswa Aktif',
                'study_program_id' => $studyProgram?->id,
                'password' => Hash::make('password'),
            ]
        );
        $student->assignRole('mahasiswa');
    }
}
