<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseUserRole;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class CourseController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $query = Course::with('studyProgram');
        if ($user->hasRole('admin-prodi') && $user->study_program_id) {
            $query->where('study_program_id', $user->study_program_id);
        }
        $courses = $query->paginate(10);
        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        $this->authorizeManage();
        $programs = $this->programOptionsOrFail();
        return view('courses.create', compact('programs'));
    }

    public function store(Request $request)
    {
        $this->authorizeManage();
        $programIds = $this->programOptionsOrFail()->pluck('id')->all();
        $data = $request->validate([
            'study_program_id' => ['required', 'in:'.implode(',', $programIds)],
            'code' => ['required', 'string', 'max:20', 'unique:courses,code'],
            'name' => ['required', 'string', 'max:255'],
            'credit' => ['required', 'integer', 'between:1,6'],
            'description' => ['nullable', 'string'],
            'lecturer_id' => ['nullable', 'exists:users,id'],
        ]);

        $course = Course::create($data);

        if (! empty($data['lecturer_id'])) {
            $course->users()->attach($data['lecturer_id'], ['role' => CourseUserRole::LECTURER->value]);
        }

        return redirect()->route('courses.index')->with('status', 'Mata kuliah berhasil dibuat.');
    }

    public function edit(Course $course)
    {
        $this->authorizeManage($course);
        $programs = $this->programOptionsOrFail();
        $lecturers = User::role('dosen')->orderBy('name')->get();
        $currentLecturerId = $course->users()->wherePivot('role', CourseUserRole::LECTURER->value)->value('users.id');
        return view('courses.edit', compact('course', 'programs', 'lecturers', 'currentLecturerId'));
    }

    public function update(Request $request, Course $course)
    {
        $this->authorizeManage($course);
        $programIds = $this->programOptionsOrFail()->pluck('id')->all();
        $data = $request->validate([
            'study_program_id' => ['required', 'in:'.implode(',', $programIds)],
            'code' => ['required', 'string', 'max:20', 'unique:courses,code,'.$course->id],
            'name' => ['required', 'string', 'max:255'],
            'credit' => ['required', 'integer', 'between:1,6'],
            'description' => ['nullable', 'string'],
            'lecturer_id' => ['nullable', 'exists:users,id'],
        ]);

        $course->update($data);

        if (! empty($data['lecturer_id'])) {
            $course->users()->syncWithoutDetaching([
                $data['lecturer_id'] => ['role' => CourseUserRole::LECTURER->value],
            ]);
        }

        return redirect()->route('courses.index')->with('status', 'Mata kuliah berhasil diperbarui.');
    }

    public function destroy(Course $course)
    {
        $this->authorizeManage($course);
        $course->delete();

        return redirect()->route('courses.index')->with('status', 'Mata kuliah berhasil dihapus.');
    }

    protected function authorizeManage(?Course $course = null): void
    {
        $user = Auth::user();
        abort_unless($user?->hasAnyRole(['super-admin', 'admin-prodi']), 403);

        if ($course && $user->hasRole('admin-prodi') && $user->study_program_id !== $course->study_program_id) {
            abort(403);
        }
    }

    protected function programOptions()
    {
        $user = Auth::user();
        if ($user->hasRole('admin-prodi') && $user->study_program_id) {
            return StudyProgram::where('id', $user->study_program_id)->get();
        }

        return StudyProgram::orderBy('name')->get();
    }

    protected function programOptionsOrFail()
    {
        $programs = $this->programOptions();
        if ($programs->isEmpty()) {
            if (request()->isMethod('get')) {
                abort(403, 'Tidak ada program studi yang dapat digunakan.');
            }

            throw ValidationException::withMessages([
                'study_program_id' => 'Tidak ada program studi yang dapat dipilih.',
            ]);
        }

        return $programs;
    }
}
