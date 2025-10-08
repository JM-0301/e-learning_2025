<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseUserRole;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $this->authorizeAdmin();
        $users = User::with('studyProgram', 'roles')->paginate(15);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $this->authorizeAdmin();
        $programs = StudyProgram::orderBy('name')->get();
        $roles = ['super-admin', 'admin-prodi', 'dosen', 'mahasiswa'];
        return view('users.create', compact('programs', 'roles'));
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'study_program_id' => ['nullable', 'exists:study_programs,id'],
            'role' => ['required', 'in:super-admin,admin-prodi,dosen,mahasiswa'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'study_program_id' => $data['study_program_id'] ?? null,
        ]);
        $user->assignRole($data['role']);

        return redirect()->route('users.index')->with('status', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $this->authorizeAdmin();
        $programs = StudyProgram::orderBy('name')->get();
        $roles = ['super-admin', 'admin-prodi', 'dosen', 'mahasiswa'];
        return view('users.edit', compact('user', 'programs', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $this->authorizeAdmin();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'study_program_id' => ['nullable', 'exists:study_programs,id'],
            'role' => ['required', 'in:super-admin,admin-prodi,dosen,mahasiswa'],
        ]);

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'study_program_id' => $data['study_program_id'] ?? null,
            'password' => $data['password'] ? Hash::make($data['password']) : $user->password,
        ]);

        $user->syncRoles([$data['role']]);

        return redirect()->route('users.index')->with('status', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $this->authorizeAdmin();
        abort_if(Auth::id() === $user->id, 400, 'Tidak dapat menghapus akun sendiri.');
        $user->delete();

        return redirect()->route('users.index')->with('status', 'Pengguna berhasil dihapus.');
    }

    public function enrollments(User $user)
    {
        $this->authorizeAdmin();
        $user->load('enrolledCourses');
        $courses = Course::with('studyProgram')->orderBy('name')->get();
        return view('users.enrollments', [
            'user' => $user,
            'courses' => $courses,
        ]);
    }

    public function updateEnrollments(Request $request, User $user)
    {
        $this->authorizeAdmin();
        $data = $request->validate([
            'courses' => ['nullable', 'array'],
            'courses.*' => ['exists:courses,id'],
        ]);

        $syncData = [];
        foreach ($data['courses'] ?? [] as $courseId) {
            $syncData[$courseId] = ['role' => CourseUserRole::STUDENT->value];
        }

        $user->courses()->sync($syncData);

        return redirect()->route('users.index')->with('status', 'KRS mahasiswa berhasil diperbarui.');
    }

    protected function authorizeAdmin(): void
    {
        abort_unless(Auth::user()?->hasRole('super-admin'), 403);
    }
}
