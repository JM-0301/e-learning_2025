<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProgramStudy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgramStudyController extends Controller
{
    public function index(): View
    {
        $programStudies = ProgramStudy::latest()->paginate(10);

        return view('admin.program-studies.index', compact('programStudies'));
    }

    public function create(): View
    {
        return view('admin.program-studies.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        ProgramStudy::create($data);

        return redirect()->route('admin.program-studies.index')
            ->with('status', 'Program studi berhasil ditambahkan.');
    }

    public function edit(ProgramStudy $programStudy): View
    {
        return view('admin.program-studies.edit', compact('programStudy'));
    }

    public function update(Request $request, ProgramStudy $programStudy): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $programStudy->update($data);

        return redirect()->route('admin.program-studies.index')
            ->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(ProgramStudy $programStudy): RedirectResponse
    {
        $programStudy->delete();

        return redirect()->route('admin.program-studies.index')
            ->with('status', 'Program studi berhasil dihapus.');
    }
}
