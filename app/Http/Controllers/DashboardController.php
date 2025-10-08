<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseMaterial;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $stats = [
            'totalUsers' => User::count(),
            'totalPrograms' => StudyProgram::count(),
            'totalCourses' => Course::count(),
            'totalMaterials' => CourseMaterial::count(),
        ];

        $recentMaterials = CourseMaterial::with('course', 'owner')
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard.index', compact('user', 'stats', 'recentMaterials'));
    }
}
