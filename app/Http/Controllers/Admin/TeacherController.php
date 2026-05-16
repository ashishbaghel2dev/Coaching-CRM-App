<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\TeacherSalaryPayment;
use App\Models\User;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $teachers = Teacher::with('user')
            ->withCount(['classes', 'assignedStudents'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('name', 'like', '%'.$request->search.'%')
                        ->orWhere('employee_code', 'like', '%'.$request->search.'%')
                        ->orWhere('phone', 'like', '%'.$request->search.'%')
                        ->orWhere('email', 'like', '%'.$request->search.'%');
                });
            })
            ->when($request->filled('teacher_type'), fn ($query) => $query->where('teacher_type', $request->teacher_type))
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->status === 'active'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('admin.teachers.create', $this->teacherFormData());
    }

    public function store(Request $request)
    {
        $validated = $this->validateTeacher($request);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'phone' => $validated['phone'] ?? null,
            'password' => $validated['password'],
            'role' => 'teacher',
            'status' => $request->boolean('is_active') ? 1 : 0,
        ]);

        $validated['user_id'] = $user->id;
        $validated = $this->normalizeTeacherData($request, $validated);
        unset($validated['username'], $validated['password'], $validated['class_ids'], $validated['student_ids']);

        $teacher = Teacher::create($validated);
        $this->syncTeacherAccess($teacher, $request);

        return redirect()->route('teachers.index')->with('success', 'Teacher created successfully');
    }

    public function show(Teacher $teacher)
    {
        $teacher->load(['user', 'classes', 'assignedStudents.class', 'salaryPayments' => fn ($query) => $query->latest()]);
        $salaryPayments = $teacher->salaryPayments()->latest()->paginate(8);

        return view('admin.teachers.show', compact('teacher', 'salaryPayments'));
    }

    public function edit(Teacher $teacher)
    {
        $teacher->load(['user', 'classes', 'assignedStudents']);

        return view('admin.teachers.edit', array_merge(compact('teacher'), $this->teacherFormData()));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $validated = $this->validateTeacher($request, $teacher);
        $validated = $this->normalizeTeacherData($request, $validated);

        $teacher->user->update([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'phone' => $validated['phone'] ?? null,
            'status' => $request->boolean('is_active') ? 1 : 0,
        ]);

        if (! empty($validated['password'])) {
            $teacher->user->update(['password' => $validated['password']]);
        }

        unset($validated['username'], $validated['password'], $validated['class_ids'], $validated['student_ids']);
        $teacher->update($validated);
        $this->syncTeacherAccess($teacher, $request);

        return redirect()->route('teachers.show', $teacher)->with('success', 'Teacher updated successfully');
    }

    public function salaryStore(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'salary_month' => 'required|string|max:50',
            'amount' => 'required|numeric|min:0',
            'paid_date' => 'nullable|date',
            'payment_mode' => 'nullable|string|max:100',
            'payment_reference' => 'nullable|string|max:255',
            'status' => 'required|in:paid,pending',
            'notes' => 'nullable|string',
        ]);

        $teacher->salaryPayments()->create($validated);

        return back()->with('success', 'Salary payment added successfully');
    }

    private function validateTeacher(Request $request, ?Teacher $teacher = null): array
    {
        $userId = $teacher?->user_id;
        $teacherId = $teacher?->id;

        return $request->validate([
            'employee_code' => 'required|string|max:100|unique:teachers,employee_code,'.$teacherId,
            'teacher_type' => 'required|in:coaching,computer',
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,'.$userId,
            'password' => $teacher ? 'nullable|string|min:6' : 'required|string|min:6',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:30',
            'gender' => 'nullable|in:male,female,other',
            'date_of_birth' => 'nullable|date',
            'address' => 'nullable|string',
            'qualification' => 'nullable|string|max:255',
            'specialization' => 'nullable|string|max:255',
            'experience_years' => 'nullable|integer|min:0|max:80',
            'joining_date' => 'nullable|date',
            'employment_type' => 'nullable|string|max:100',
            'monthly_salary' => 'nullable|numeric|min:0',
            'payment_mode' => 'nullable|string|max:100',
            'class_ids' => 'nullable|array',
            'class_ids.*' => 'exists:classes,id',
            'student_ids' => 'nullable|array',
            'student_ids.*' => 'exists:students,id',
        ]);
    }

    private function normalizeTeacherData(Request $request, array $validated): array
    {
        $validated['experience_years'] = $validated['experience_years'] ?? 0;
        $validated['monthly_salary'] = $validated['monthly_salary'] ?? 0;
        $validated['can_view_attendance'] = $request->boolean('can_view_attendance');
        $validated['can_mark_attendance'] = $request->boolean('can_mark_attendance');
        $validated['can_view_pending_fees'] = $request->boolean('can_view_pending_fees');
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }

    private function syncTeacherAccess(Teacher $teacher, Request $request): void
    {
        if ($teacher->teacher_type === 'computer') {
            $studentIds = Student::where('program_type', 'computer')
                ->whereIn('id', $request->input('student_ids', []))
                ->pluck('id')
                ->all();

            $teacher->classes()->sync([]);
            $teacher->assignedStudents()->sync($studentIds);

            return;
        }

        $teacher->classes()->sync($request->input('class_ids', []));
        $teacher->assignedStudents()->sync([]);
    }

    private function teacherFormData(): array
    {
        return [
            'classes' => ClassModel::orderBy('name')->get(),
            'computerStudents' => Student::where('program_type', 'computer')
                ->orderBy('first_name')
                ->get(),
        ];
    }
}
