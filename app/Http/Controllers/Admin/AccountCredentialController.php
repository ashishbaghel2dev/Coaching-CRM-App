<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AccountCredentialController extends Controller
{
    public function index(Request $request)
    {
        $studentSearch = $request->get('student_search');
        $teacherSearch = $request->get('teacher_search');

        $students = Student::with(['class', 'user'])
            ->when($studentSearch, function ($query) use ($studentSearch) {
                $query->where(function ($q) use ($studentSearch) {
                    $q->where('first_name', 'like', '%'.$studentSearch.'%')
                        ->orWhere('last_name', 'like', '%'.$studentSearch.'%')
                        ->orWhere('admission_number', 'like', '%'.$studentSearch.'%')
                        ->orWhere('student_id', 'like', '%'.$studentSearch.'%')
                        ->orWhere('username', 'like', '%'.$studentSearch.'%')
                        ->orWhereHas('user', fn ($userQuery) => $userQuery->where('username', 'like', '%'.$studentSearch.'%'));
                });
            })
            ->latest()
            ->paginate(10, ['*'], 'students_page')
            ->withQueryString();

        $teachers = Teacher::with('user')
            ->when($teacherSearch, function ($query) use ($teacherSearch) {
                $query->where(function ($q) use ($teacherSearch) {
                    $q->where('name', 'like', '%'.$teacherSearch.'%')
                        ->orWhere('employee_code', 'like', '%'.$teacherSearch.'%')
                        ->orWhere('phone', 'like', '%'.$teacherSearch.'%')
                        ->orWhereHas('user', fn ($userQuery) => $userQuery->where('username', 'like', '%'.$teacherSearch.'%'));
                });
            })
            ->latest()
            ->paginate(10, ['*'], 'teachers_page')
            ->withQueryString();

        return view('admin.credentials.index', compact('students', 'teachers', 'studentSearch', 'teacherSearch'));
    }

    public function updateStudent(Request $request, Student $student)
    {
        $user = $student->user;

        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'username')->ignore($user?->id),
                Rule::unique('students', 'username')->ignore($student->id),
            ],
            'password' => ['nullable', 'string', 'min:6'],
            'auto_generate' => ['nullable', 'boolean'],
        ]);

        $plainPassword = $request->boolean('auto_generate')
            ? $this->makePassword()
            : ($validated['password'] ?? null);

        if (! $user && ! $plainPassword) {
            $plainPassword = $this->makePassword();
        }

        DB::transaction(function () use ($student, $user, $validated, $plainPassword) {
            if (! $user) {
                $user = User::create([
                    'name' => $student->full_name ?: $validated['username'],
                    'username' => $validated['username'],
                    'phone' => $student->contact_number,
                    'password' => $plainPassword,
                    'role' => 'student',
                    'status' => $student->status === 'active' ? 1 : 0,
                ]);

                $student->user_id = $user->id;
            } else {
                $userData = [
                    'username' => $validated['username'],
                    'name' => $student->full_name ?: $user->name,
                    'phone' => $student->contact_number ?: $user->phone,
                ];

                if ($plainPassword) {
                    $userData['password'] = $plainPassword;
                }

                $user->update($userData);
            }

            $studentData = [
                'username' => $validated['username'],
            ];

            if ($plainPassword) {
                $studentData['password'] = $user->password;
            }

            $student->fill($studentData);
            $student->save();
        });

        $redirect = back()->with('success', 'Student login updated successfully');

        if ($plainPassword) {
            $redirect->with('generated_credentials', [
                'title' => 'Student password reset',
                'name' => $student->fresh()->full_name,
                'username' => $validated['username'],
                'password' => $plainPassword,
            ]);
        }

        return $redirect;
    }

    public function updateTeacher(Request $request, Teacher $teacher)
    {
        $user = $teacher->user;

        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'username')->ignore($user?->id),
                Rule::unique('students', 'username'),
            ],
            'password' => ['nullable', 'string', 'min:6'],
            'auto_generate' => ['nullable', 'boolean'],
        ]);

        $plainPassword = $request->boolean('auto_generate')
            ? $this->makePassword()
            : ($validated['password'] ?? null);

        if (! $user && ! $plainPassword) {
            $plainPassword = $this->makePassword();
        }

        DB::transaction(function () use ($teacher, $user, $validated, $plainPassword) {
            $data = [
                'username' => $validated['username'],
                'name' => $teacher->name,
                'phone' => $teacher->phone,
                'role' => 'teacher',
                'status' => $teacher->is_active ? 1 : 0,
            ];

            if ($plainPassword) {
                $data['password'] = $plainPassword;
            }

            if ($user) {
                $user->update($data);

                return;
            }

            $data['password'] = $plainPassword;
            $newUser = User::create($data);
            $teacher->update(['user_id' => $newUser->id]);
        });

        $redirect = back()->with('success', 'Teacher login updated successfully');

        if ($plainPassword) {
            $redirect->with('generated_credentials', [
                'title' => 'Teacher password reset',
                'name' => $teacher->name,
                'username' => $validated['username'],
                'password' => $plainPassword,
            ]);
        }

        return $redirect;
    }

    private function makePassword(): string
    {
        return 'YG-'.Str::upper(Str::random(8));
    }
}
