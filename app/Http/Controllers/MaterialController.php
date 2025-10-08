<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseMaterial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class MaterialController extends Controller
{
    protected function ensureUploader(): void
    {
        abort_unless(Auth::user()?->hasAnyRole(['super-admin', 'admin-prodi', 'dosen']), 403);
    }

    public function index()
    {
        $user = Auth::user();
        $query = CourseMaterial::with('course', 'owner')->latest();

        if ($user->hasRole('super-admin')) {
            // full access
        } elseif ($user->hasRole('admin-prodi')) {
            if ($user->study_program_id) {
                $query->whereHas('course', function ($builder) use ($user) {
                    $builder->where('study_program_id', $user->study_program_id);
                });
            } else {
                $query->whereRaw('1 = 0');
            }
        } elseif ($user->hasRole('dosen')) {
            $teachingCourseIds = $user->teachingCourses()->pluck('courses.id');
            $query->where(function ($builder) use ($user, $teachingCourseIds) {
                $builder->where('created_by', $user->id)
                    ->orWhereIn('course_id', $teachingCourseIds);
            });
        } else {
            $enrolledCourseIds = $user->enrolledCourses()->pluck('courses.id');
            $query->where(function ($builder) use ($enrolledCourseIds) {
                $builder->where('visibility', 'public')
                    ->orWhereIn('course_id', $enrolledCourseIds);
            });
        }

        $materials = $query->paginate(10);
        return view('materials.index', compact('materials'));
    }

    public function create()
    {
        $this->ensureUploader();
        $courses = $this->availableCourses();
        return view('materials.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $this->ensureUploader();
        $allowedCourseIds = $this->courseIdsOrFail();
        $data = $request->validate([
            'course_id' => ['required', 'in:'.implode(',', $allowedCourseIds)],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'file' => ['required', 'file', 'mimes:pdf,ppt,pptx'],
            'visibility' => ['required', 'in:public,enrolled'],
            'published_at' => ['nullable', 'date'],
        ]);

        $file = $data['file'];
        $path = $file->store('materials', 'public');

        CourseMaterial::create([
            'course_id' => $data['course_id'],
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'file_path' => $path,
            'file_type' => $file->getClientOriginalExtension(),
            'visibility' => $data['visibility'],
            'published_at' => $data['published_at'] ?? now(),
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('materials.index')->with('status', 'Materi berhasil diunggah.');
    }

    public function show(CourseMaterial $material)
    {
        $this->authorize('view', $material);
        return view('materials.show', compact('material'));
    }

    public function edit(CourseMaterial $material)
    {
        $this->authorize('update', $material);
        $courses = $this->availableCourses();
        return view('materials.edit', compact('material', 'courses'));
    }

    public function update(Request $request, CourseMaterial $material)
    {
        $this->authorize('update', $material);
        $allowedCourseIds = $this->courseIdsOrFail();
        $data = $request->validate([
            'course_id' => ['required', 'in:'.implode(',', $allowedCourseIds)],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'mimes:pdf,ppt,pptx'],
            'visibility' => ['required', 'in:public,enrolled'],
            'published_at' => ['nullable', 'date'],
        ]);

        if (isset($data['file'])) {
            Storage::disk('public')->delete($material->file_path);
            $path = $data['file']->store('materials', 'public');
            $material->file_path = $path;
            $material->file_type = $data['file']->getClientOriginalExtension();
        }

        $material->fill([
            'course_id' => $data['course_id'],
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'visibility' => $data['visibility'],
            'published_at' => $data['published_at'] ?? $material->published_at,
        ])->save();

        return redirect()->route('materials.index')->with('status', 'Materi berhasil diperbarui.');
    }

    public function destroy(CourseMaterial $material)
    {
        $this->authorize('delete', $material);
        Storage::disk('public')->delete($material->file_path);
        $material->delete();

        return redirect()->route('materials.index')->with('status', 'Materi berhasil dihapus.');
    }

    public function download(CourseMaterial $material)
    {
        $this->authorize('view', $material);
        return Storage::disk('public')->download($material->file_path, $material->title.'.'.$material->file_type);
    }

    protected function availableCourses()
    {
        $user = Auth::user();
        if ($user->hasRole('super-admin')) {
            return Course::orderBy('name')->get();
        }

        if ($user->hasRole('admin-prodi') && $user->study_program_id) {
            return Course::where('study_program_id', $user->study_program_id)->orderBy('name')->get();
        }

        return $user->teachingCourses()->orderBy('name')->get();
    }

    protected function courseIdsOrFail(): array
    {
        $courseIds = $this->availableCourses()->pluck('id')->all();
        if (empty($courseIds)) {
            throw ValidationException::withMessages([
                'course_id' => 'Tidak ada mata kuliah yang dapat dipilih untuk mengunggah materi.',
            ]);
        }

        return $courseIds;
    }
}
