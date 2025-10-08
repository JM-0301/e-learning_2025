<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\ProgramStudy;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(): View
    {
        $courses = Course::with(['programStudy', 'lecturer'])->latest()->paginate(12);

        return view('courses.index', compact('courses'));
    }

    public function create(): View
    {
        $this->authorize('create', Course::class);

        return view('courses.create', [
            'programStudies' => ProgramStudy::orderBy('name')->get(),
            'lecturers' => User::role('dosen')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Course::class);

        $data = $request->validate([
            'program_study_id' => ['required', 'exists:program_studies,id'],
            'lecturer_id' => ['required', 'exists:users,id'],
            'code' => ['required', 'string', 'max:50', 'unique:courses,code'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'credit' => ['nullable', 'integer', 'min:1'],
        ]);

        if (empty($data['credit'])) {
            $data['credit'] = 3;
        }

        Course::create($data);

        return redirect()->route('courses.index')->with('status', 'Mata kuliah berhasil dibuat.');
    }

    public function show(Course $course): View
    {
        $course->load([
            'programStudy',
            'lecturer',
            'materials' => fn ($query) => $query->latest('published_at'),
        ]);

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course): View
    {
        $this->authorize('update', $course);

        return view('courses.edit', [
            'course' => $course,
            'programStudies' => ProgramStudy::orderBy('name')->get(),
            'lecturers' => User::role('dosen')->get(),
        ]);
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $this->authorize('update', $course);

        $data = $request->validate([
            'program_study_id' => ['required', 'exists:program_studies,id'],
            'lecturer_id' => ['required', 'exists:users,id'],
            'code' => ['required', 'string', 'max:50', 'unique:courses,code,'.$course->id],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'credit' => ['nullable', 'integer', 'min:1'],
        ]);

        if (empty($data['credit'])) {
            $data['credit'] = $course->credit ?? 3;
        }

        $course->update($data);

        return redirect()->route('courses.show', $course)->with('status', 'Mata kuliah berhasil diperbarui.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $this->authorize('delete', $course);

        $course->delete();

        return redirect()->route('courses.index')->with('status', 'Mata kuliah berhasil dihapus.');
    }
}
