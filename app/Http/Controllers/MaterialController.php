<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Material;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MaterialController extends Controller
{
    public function create(Course $course): View
    {
        $this->authorize('uploadMaterial', $course);

        return view('materials.create', compact('course'));
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        $this->authorize('uploadMaterial', $course);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'file' => ['required', 'file', 'mimes:pdf,ppt,pptx', 'max:20480'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('materials/'.$course->code, 'public');
            $data['file_path'] = $path;
            $data['file_type'] = $request->file('file')->getClientOriginalExtension();
        }

        $data['is_active'] = $request->boolean('is_active', true);
        $data['published_at'] = now();

        $course->materials()->create($data);

        return redirect()->route('courses.show', $course)
            ->with('status', 'Materi berhasil diunggah.');
    }

    public function destroy(Course $course, Material $material): RedirectResponse
    {
        if ($material->course_id !== $course->id) {
            abort(404);
        }

        $this->authorize('delete', $material);

        if ($material->file_path && Storage::disk('public')->exists($material->file_path)) {
            Storage::disk('public')->delete($material->file_path);
        }

        $material->delete();

        return redirect()->route('courses.show', $course)
            ->with('status', 'Materi berhasil dihapus.');
    }
}
