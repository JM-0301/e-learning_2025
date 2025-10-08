<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Material;
use App\Models\ProgramStudy;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = Auth::user();

        $stats = [
            'programStudies' => ProgramStudy::count(),
            'courses' => Course::count(),
            'materials' => Material::count(),
        ];

        return view('dashboard', compact('user', 'stats'));
    }
}
