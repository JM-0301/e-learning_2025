<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudyProgramController extends Controller
{
    public function index()
    {
        $this->authorizeAccess();
        $programs = $this->scopedQuery()->paginate(10);
        return view('study-programs.index', compact('programs'));
    }

    public function create()
    {
        $this->authorizeAccess();
        return view('study-programs.create');
    }

    public function store(Request $request)
    {
        $this->authorizeAccess();
        $data = $request->validate([
            'code' => ['required', 'string', 'max:10', 'unique:study_programs,code'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        StudyProgram::create($data);

        return redirect()->route('study-programs.index')->with('status', 'Program studi berhasil dibuat.');
    }

    public function edit(StudyProgram $studyProgram)
    {
        $this->authorizeAccess($studyProgram);
        return view('study-programs.edit', compact('studyProgram'));
    }

    public function update(Request $request, StudyProgram $studyProgram)
    {
        $this->authorizeAccess($studyProgram);
        $data = $request->validate([
            'code' => ['required', 'string', 'max:10', 'unique:study_programs,code,'.$studyProgram->id],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $studyProgram->update($data);

        return redirect()->route('study-programs.index')->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram)
    {
        $this->authorizeAccess($studyProgram);
        $studyProgram->delete();

        return redirect()->route('study-programs.index')->with('status', 'Program studi berhasil dihapus.');
    }

    protected function authorizeAccess(?StudyProgram $studyProgram = null): void
    {
        $user = Auth::user();
        abort_unless($user?->hasAnyRole(['super-admin', 'admin-prodi']), 403);

        if ($user->hasRole('admin-prodi') && is_null($user->study_program_id)) {
            abort(403, 'Akun admin prodi belum memiliki relasi program studi.');
        }

        if ($studyProgram && $user->hasRole('admin-prodi') && $user->study_program_id !== $studyProgram->id) {
            abort(403);
        }
    }

    protected function scopedQuery()
    {
        $user = Auth::user();
        if ($user->hasRole('admin-prodi') && $user->study_program_id) {
            return StudyProgram::where('id', $user->study_program_id);
        }

        return StudyProgram::query();
    }
}
