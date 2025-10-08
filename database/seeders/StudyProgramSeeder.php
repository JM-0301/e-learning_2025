<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            ['code' => 'IF', 'name' => 'Informatika', 'description' => 'Program studi Informatika'],
            ['code' => 'SI', 'name' => 'Sistem Informasi', 'description' => 'Program studi Sistem Informasi'],
        ];

        foreach ($programs as $program) {
            StudyProgram::firstOrCreate(
                ['code' => $program['code']],
                $program
            );
        }
    }
}
