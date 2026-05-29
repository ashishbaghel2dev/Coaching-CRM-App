<?php

namespace App\Http\Controllers\Admin;

use App\Models\ClassModel;
use App\Models\Student;
use App\Models\StudentFee;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StudentController
{
    public function index(Request $request)
    {
        $students = $this->filteredStudentsQuery($request)
            ->select([
                'id',
                'admission_number',
                'student_id',
                'admission_date',
                'status',
                'program_type',
                'first_name',
                'last_name',
                'class_id',
                'contact_number',
                'father_name',
                'father_number',
                'course_name',
                'course_duration',
                'image',
            ])
            ->paginate(8);

        // Dropdown data
        $classes = ClassModel::orderBy('name')->get(['id', 'name']);

        return view('admin.students.index', compact(
            'students',
            'classes'
        ));
    }

    public function siblingReport(Request $request)
    {
        $request->validate([
            'program_type' => 'nullable|in:coaching,computer',
            'class_id' => 'nullable|exists:classes,id',
            'course_name' => 'nullable|string',
            'status' => 'nullable|in:active,inactive',
            'search' => 'nullable|string',
        ]);

        $siblingGroups = Student::with([
            'class:id,name',
            'fees' => function ($query) {
                $query->select('id', 'student_id', 'amount', 'discount', 'status');
            },
        ])
            ->where(function ($q) {
                $q->whereNull('user_id')
                    ->orWhereHas('user', fn ($userQuery) => $userQuery->where('role', 'student'));
            })
            ->whereNotNull('sibling_group_id')
            ->orderBy('sibling_group_id')
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get()
            ->groupBy('sibling_group_id')
            ->filter(fn ($students) => $students->count() > 1)
            ->filter(function ($students) use ($request) {
                return $students->contains(function ($student) use ($request) {
                    if ($request->filled('program_type') && $student->program_type !== $request->program_type) {
                        return false;
                    }

                    if ($request->filled('class_id') && (string) $student->class_id !== (string) $request->class_id) {
                        return false;
                    }

                    if ($request->filled('course_name') && $student->course_name !== $request->course_name) {
                        return false;
                    }

                    if ($request->filled('status') && $student->status !== $request->status) {
                        return false;
                    }

                    if ($request->filled('search')) {
                        $search = strtolower(trim((string) $request->search));
                        $haystack = strtolower(implode(' ', [
                            $student->first_name,
                            $student->last_name,
                            $student->student_id,
                            $student->admission_number,
                            $student->contact_number,
                            $student->father_name,
                            $student->father_number,
                            $student->mother_name,
                            $student->course_name,
                        ]));

                        return str_contains($haystack, $search);
                    }

                    return true;
                });
            })
            ->map(function ($students, $groupId) {
                $fees = $students->flatMap->fees;
                $feeTotal = $fees->sum(fn ($fee) => (float) $fee->amount - (float) ($fee->discount ?? 0));
                $feePaid = $fees
                    ->where('status', 'paid')
                    ->sum(fn ($fee) => (float) $fee->amount - (float) ($fee->discount ?? 0));
                $feePending = $fees
                    ->whereIn('status', ['unpaid', 'partial'])
                    ->sum(fn ($fee) => (float) $fee->amount - (float) ($fee->discount ?? 0));

                return [
                    'group_id' => $groupId,
                    'father_name' => $students->pluck('father_name')->filter()->first() ?? '-',
                    'father_number' => $students->pluck('father_number')->filter()->first() ?? '-',
                    'mother_name' => $students->pluck('mother_name')->filter()->first() ?? '-',
                    'students_count' => $students->count(),
                    'active_students' => $students->where('status', 'active')->count(),
                    'programs' => $students->pluck('program_type')->filter()->unique()->map(fn ($program) => ucfirst($program))->implode(', '),
                    'fee_total' => $feeTotal,
                    'fee_paid' => $feePaid,
                    'fee_pending' => $feePending,
                    'students' => $students,
                ];
            })
            ->values();

        $summary = [
            'families' => $siblingGroups->count(),
            'students' => $siblingGroups->sum('students_count'),
            'active_students' => $siblingGroups->sum('active_students'),
            'fee_total' => $siblingGroups->sum('fee_total'),
            'fee_pending' => $siblingGroups->sum('fee_pending'),
        ];

        $classes = ClassModel::orderBy('name')->get(['id', 'name']);
        $courses = Student::where('program_type', 'computer')
            ->whereNotNull('course_name')
            ->select('course_name')
            ->distinct()
            ->orderBy('course_name')
            ->pluck('course_name');

        return view('admin.students.sibling-report', compact(
            'siblingGroups',
            'summary',
            'classes',
            'courses'
        ));
    }

    public function create()
    {
        $classes = ClassModel::orderBy('name')->get(['id', 'name']);
        $siblingStudents = $this->siblingCandidateStudents();
        $suggestedStudentId = $this->nextSequentialCode('student_id', 'STU001');
        $suggestedAdmissionNumber = $this->nextSequentialCode('admission_number', 'ADM001');

        return view('admin.students.create', compact('classes', 'siblingStudents', 'suggestedStudentId', 'suggestedAdmissionNumber'));
    }

    public function importForm()
    {
        return view('admin.students.import');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'academic_year' => 'required|string',
            'student_id' => 'required|unique:students,student_id',
            'admission_date' => 'required|date',
            'admission_number' => 'required|unique:students,admission_number',
            'program_type' => 'required|in:coaching,computer',
            'first_name' => 'required|string',
            'last_name' => 'nullable|string',
            'class_id' => 'nullable|exists:classes,id',
            'gender' => 'required|in:male,female,other',
            'date_of_birth' => 'nullable|date',
            'religion' => 'nullable|string',
            'category' => 'nullable|string',
            'father_name' => 'required|string',
            'father_number' => 'nullable|string',
            'mother_name' => 'nullable|string',
            'mother_number' => 'nullable|string',
            'address' => 'nullable|string',
            'school_name' => 'nullable|string',
            'course_name' => 'nullable|string',
            'course_duration' => 'nullable|string',
            'notes' => 'nullable|string',
            'contact_number' => 'required|string',
            'email' => 'nullable|email',
            'username' => [
                'required',
                'string',
                Rule::unique('students', 'username'),
                Rule::unique('users', 'username'),
            ],
            'password' => 'required|min:6',
            'status' => 'nullable|in:active,inactive',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'sibling_ids' => 'nullable|array',
            'sibling_ids.*' => 'integer|exists:students,id',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $this->ensureStudentImageDirectory();

            $imageName = 'student_'.time().'_'.Str::random(8).'.'.$image->getClientOriginalExtension();

            $image->move(public_path('students'), $imageName);

            // Save image path in DB
            $validated['image'] = 'students/'.$imageName;
        }

        $validated['status'] = $validated['status'] ?? 'active';
        $validated['program_type'] = $validated['program_type'] ?? 'coaching';
        $validated['class_id'] = $request->boolean('class_not_applicable') ? null : ($validated['class_id'] ?? null);
        $validated['course_name'] = $request->boolean('course_name_not_applicable') ? null : ($validated['course_name'] ?? null);
        $validated['course_duration'] = $request->boolean('course_duration_not_applicable') ? null : ($validated['course_duration'] ?? null);
        if ($validated['program_type'] === 'computer') {
            $validated['class_id'] = null;
        } else {
            $validated['course_name'] = null;
            $validated['course_duration'] = null;
        }

        $siblingIds = $validated['sibling_ids'] ?? [];
        unset($validated['sibling_ids']);

        DB::transaction(function () use (&$validated, $siblingIds) {
            $user = User::create([
                'name' => trim($validated['first_name'].' '.($validated['last_name'] ?? '')),
                'username' => $validated['username'],
                'phone' => $validated['contact_number'],
                'password' => $validated['password'],
                'role' => 'student',
                'status' => $validated['status'] === 'active' ? 1 : 0,
            ]);

            $validated['user_id'] = $user->id;
            $validated['password'] = $user->password;

            $student = Student::create($validated);
            $this->syncSiblingGroup($student, $siblingIds);
        });

        return redirect()->route('students.index', ['program_type' => $validated['program_type']])
            ->with('success', 'Student created successfully');
    }

    public function ShowStudentDetails($id)
    {
        $student = Student::with('class')->findOrFail($id);

        // Pass to the child view
        return view('admin.students.partials.personal-details', compact('student'));
    }

    public function ShowStudentFees(Request $request, $id)
    {
        $student = Student::with('class')->findOrFail($id);

        $sort = $request->get('sort', 'created_at');
        $direction = $request->get('direction', 'desc');

        $allowedSorts = [
            'fees_group',
            'fees_type',
            'fees_of_month',
            'amount',
            'discount',
            'payment_type',
            'payment_reference',
            'status',
            'paid_date',
            'last_paid',
        ];

        if (! in_array($sort, $allowedSorts)) {
            $sort = 'created_at';
        }

        if (! in_array($direction, ['asc', 'desc'])) {
            $direction = 'desc';
        }

        $fees = StudentFee::where('student_id', $id)
            ->orderBy($sort, $direction)
            ->get();

        return view(
            'admin.students.partials.fees',
            compact('student', 'fees', 'sort', 'direction')
        );
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        $classes = ClassModel::orderBy('name')->get(['id', 'name']);
        $siblingStudents = $this->siblingCandidateStudents($student->id);

        return view('admin.students.edit', compact('student', 'classes', 'siblingStudents'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $validated = $request->validate([
            'academic_year' => 'required|string',
            'student_id' => 'required|unique:students,student_id,'.$id,
            'admission_date' => 'required|date',
            'admission_number' => 'required|unique:students,admission_number,'.$id,
            'program_type' => 'required|in:coaching,computer',
            'first_name' => 'required|string',
            'last_name' => 'nullable|string',
            'class_id' => 'nullable|exists:classes,id',
            'gender' => 'required|in:male,female,other',
            'date_of_birth' => 'nullable|date',
            'father_name' => 'required|string',
            'mother_name' => 'nullable|string',
            'school_name' => 'nullable|string',
            'course_name' => 'nullable|string',
            'course_duration' => 'nullable|string',
            'contact_number' => 'required|string',
            'email' => 'nullable|email',
            'status' => 'nullable|in:active,inactive',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'sibling_ids' => 'nullable|array',
            'sibling_ids.*' => [
                'integer',
                Rule::exists('students', 'id')->where(fn ($query) => $query->whereNull('deleted_at')),
                Rule::notIn([$student->id]),
            ],

        ]);

        $siblingIds = $validated['sibling_ids'] ?? [];
        unset($validated['sibling_ids']);

        $validated['class_id'] = $request->boolean('class_not_applicable') ? null : ($validated['class_id'] ?? null);
        $validated['course_name'] = $request->boolean('course_name_not_applicable') ? null : ($validated['course_name'] ?? null);
        $validated['course_duration'] = $request->boolean('course_duration_not_applicable') ? null : ($validated['course_duration'] ?? null);

        if (($validated['program_type'] ?? 'coaching') === 'computer') {
            $validated['class_id'] = null;
        } else {
            $validated['course_name'] = null;
            $validated['course_duration'] = null;
        }

        if ($request->hasFile('image')) {

            // Delete old image
            if ($student->image && file_exists(public_path($student->image))) {
                unlink(public_path($student->image));
            }

            $image = $request->file('image');
            $this->ensureStudentImageDirectory();
            $imageName = 'student_'.time().'_'.Str::random(8).'.'.$image->getClientOriginalExtension();

            $image->move(public_path('students'), $imageName);

            $validated['image'] = 'students/'.$imageName;
        }

        DB::transaction(function () use ($student, $validated, $siblingIds) {
            $student->update($validated);
            $this->syncSiblingGroup($student->fresh(), $siblingIds);
        });

        return redirect()->route('students.index', ['program_type' => $validated['program_type'] ?? 'coaching'])
            ->with('success', 'Student updated successfully');
    }

    public function moveToTrash($id)
    {
        $student = Student::findOrFail($id);

        $student->delete();

        return redirect()->back()
            ->with('success', 'Student moved to trash');
    }

    public function permanentDelete($id)
    {
        $student = Student::onlyTrashed()->findOrFail($id);

        // 🗑️ Delete image also
        if ($student->image && file_exists(public_path($student->image))) {
            unlink(public_path($student->image));
        }

        $student->forceDelete();

        return redirect()->back()
            ->with('success', 'Student permanently deleted');
    }

    public function trashIndex()
    {
        $students = Student::onlyTrashed()
            ->with('class')
            ->latest()
            ->paginate(10);

        return view('admin.students.trash.index', compact('students'));
    }

    public function restore($id)
    {
        Student::onlyTrashed()->findOrFail($id)->restore();

        return redirect()->route('students.trash.index')->with('success', 'Student restored successfully');
    }

    public function export(Request $request)
    {
        $students = $this->filteredStudentsQuery($request)->get();
        $fileName = 'students-'.now()->format('Y-m-d-His').'.csv';

        return response()->streamDownload(function () use ($students) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $this->studentImportHeaders());

            foreach ($students as $student) {
                fputcsv($handle, [
                    $student->program_type,
                    $student->academic_year,
                    $student->student_id,
                    $student->admission_number,
                    optional($student->admission_date)->format('Y-m-d'),
                    $student->status,
                    $student->first_name,
                    $student->last_name,
                    $student->gender,
                    optional($student->date_of_birth)->format('Y-m-d'),
                    $student->class->name ?? '',
                    $student->class->code ?? '',
                    $student->course_name,
                    $student->course_duration,
                    $student->father_name,
                    $student->father_number,
                    $student->mother_name,
                    $student->mother_number,
                    $student->contact_number,
                    $student->email,
                    $student->school_name,
                    $student->religion,
                    $student->category,
                    $student->address,
                    $student->username,
                    '',
                    $student->notes,
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$fileName.'"',
        ]);
    }

    public function downloadTemplate()
    {
        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $this->studentImportHeaders());
            fputcsv($handle, [
                'coaching',
                now()->year.'-'.(now()->year + 1),
                'STU001',
                'ADM001',
                now()->toDateString(),
                'active',
                'Rahul',
                'Sharma',
                'male',
                '',
                'Class 10',
                'C10',
                '',
                '',
                'Ramesh Sharma',
                '9876543210',
                '',
                '',
                '9876543210',
                'rahul@example.com',
                'Youth School',
                '',
                '',
                'Bhopal',
                'rahul001',
                'student123',
                '',
            ]);
            fclose($handle);
        }, 'student-import-template.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="student-import-template.csv"',
        ]);
    }

 public function import(Request $request)
{
    $request->validate([
        'student_file' => 'required|file|mimes:csv,txt,xlsx|max:5120',
    ]);

    try {
        $rows = $this->readStudentImportRows($request->file('student_file'));
    } catch (\Throwable $e) {
        return back()->withErrors([
            'student_file' => $e->getMessage(),
        ]);
    }

    if (count($rows) <= 1) {
        return back()->withErrors([
            'student_file' => 'File me import karne ke liye data nahi mila.',
        ]);
    }

    // Header normalize
    $headers = array_map(
        fn ($header) => Str::snake(trim((string) $header)),
        array_shift($rows)
    );

    $created = 0;
    $updated = 0;
    $skipped = [];

    DB::transaction(function () use (
        $rows,
        $headers,
        &$created,
        &$updated,
        &$skipped
    ) {

        foreach ($rows as $index => $row) {

            $rowNumber = $index + 2;

            // Row normalize
            $data = $this->normalizeStudentImportRow($headers, $row);

            // Empty row skip
            if (! array_filter($data)) {
                continue;
            }

            // Required fields
            foreach (['first_name', 'father_name', 'contact_number'] as $field) {

                if (empty($data[$field])) {

                    $skipped[] = 'Row '.$rowNumber.' : '.$field.' missing';

                    continue 2;
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Program Type Fix
            |--------------------------------------------------------------------------
            */

            
$data = array_combine(
    array_map(function ($key) {
        $key = str_replace("\xEF\xBB\xBF", '', $key); // remove BOM
        return strtolower(trim($key));
    }, array_keys($data)),
    $data
);

$programType = strtolower(trim($data['program_type'] ?? ''));

if (!in_array($programType, ['coaching', 'computer'])) {
    $programType = 'coaching';
}

            /*
            |--------------------------------------------------------------------------
            | IDs
            |--------------------------------------------------------------------------
            */

            $classId = $programType === 'coaching'
                ? $this->resolveClassId($data)
                : null;

            $studentId = ! empty($data['student_id'])
                ? $data['student_id']
                : 'STU'.now()->format('Ymd').Str::upper(Str::random(5));

            $admissionNumber = ! empty($data['admission_number'])
                ? $data['admission_number']
                : 'ADM'.now()->format('Ymd').Str::upper(Str::random(5));

            $username = ! empty($data['username'])
                ? $data['username']
                : Str::slug($data['first_name'].$studentId, '');

            $password = ! empty($data['password'])
                ? $data['password']
                : 'student123';

            /*
            |--------------------------------------------------------------------------
            | Existing Student Check
            |--------------------------------------------------------------------------
            */

            $student = Student::where('username', $username)
                ->orWhere('student_id', $studentId)
                ->orWhere('admission_number', $admissionNumber)
                ->first();

            // Username already used by another role
            if (
                ! $student &&
                User::where('username', $username)
                    ->where('role', '!=', 'student')
                    ->exists()
            ) {

                $skipped[] = 'Row '.$rowNumber.' : username already used';

                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | User Create / Update
            |--------------------------------------------------------------------------
            */

            $user = $student?->user
                ?: User::where('username', $username)->first();

            $userData = [
                'name' => trim(
                    ($data['first_name'] ?? '').' '.($data['last_name'] ?? '')
                ),

                'username' => $username,

                'phone' => $data['contact_number'] ?? null,

                'role' => 'student',

                'status' => (
                    ($data['status'] ?? 'active') === 'active'
                ) ? 1 : 0,
            ];

            if (! $user) {

                $userData['password'] = $password;

                $user = User::create($userData);

            } else {

                if (! empty($data['password'])) {
                    $userData['password'] = $password;
                }

                $user->update($userData);
            }

            /*
            |--------------------------------------------------------------------------
            | Student Data
            |--------------------------------------------------------------------------
            */

            $studentData = [

                'user_id' => $user->id,

                'academic_year' => ! empty($data['academic_year'])
                    ? $data['academic_year']
                    : now()->year.'-'.(now()->year + 1),

                'student_id' => $studentId,

                'admission_number' => $admissionNumber,

                'admission_date' => $this->parseImportDate(
                    $data['admission_date'] ?? null
                ) ?: now()->toDateString(),

                'status' => in_array(
                    ($data['status'] ?? 'active'),
                    ['active', 'inactive']
                ) ? $data['status'] : 'active',

                'program_type' => $programType,

                'first_name' => $data['first_name'] ?? null,

                'last_name' => $data['last_name'] ?? null,

                'class_id' => $classId,

                'gender' => in_array(
                    ($data['gender'] ?? 'other'),
                    ['male', 'female', 'other']
                ) ? $data['gender'] : 'other',

                'date_of_birth' => $this->parseImportDate(
                    $data['date_of_birth'] ?? null
                ),

                'religion' => $data['religion'] ?? null,

                'category' => $data['category'] ?? null,

                'father_name' => $data['father_name'] ?? null,

                'father_number' => $data['father_number'] ?? null,

                'mother_name' => $data['mother_name'] ?? null,

                'mother_number' => $data['mother_number'] ?? null,

                'address' => $data['address'] ?? null,

                'school_name' => $data['school_name'] ?? null,

                'course_name' => $programType === 'computer'
                    ? ($data['course_name'] ?? null)
                    : null,

                'course_duration' => $programType === 'computer'
                    ? ($data['course_duration'] ?? null)
                    : null,

                'contact_number' => $data['contact_number'] ?? null,

                'email' => $data['email'] ?? null,

                'username' => $username,

                'notes' => $data['notes'] ?? null,
            ];

            /*
            |--------------------------------------------------------------------------
            | Create / Update Student
            |--------------------------------------------------------------------------
            */

            if (! $student) {

                $studentData['password'] = $user->password;

                Student::create($studentData);

                $created++;

            } else {

                if (! empty($data['password'])) {
                    $studentData['password'] = $user->password;
                }

                $student->update($studentData);

                $updated++;
            }
        }
    });

    $message = 'Import complete. Created: '.$created.', Updated: '.$updated;

    if ($skipped) {

        $message .= ', Skipped: '.count($skipped);

        $message .= ' ('.implode(
            ' | ',
            array_slice($skipped, 0, 5)
        ).')';
    }

    return redirect()
        ->route('students.index')
        ->with('success', $message);
}

    private function filteredStudentsQuery(Request $request)
    {
        $programType = $request->get('program_type', 'coaching');

        $query = Student::with('class:id,name,code')
            ->where(function ($q) {
                $q->whereNull('user_id')
                    ->orWhereHas('user', fn ($userQuery) => $userQuery->where('role', 'student'));
            });

        if (in_array($programType, ['coaching', 'computer'])) {
            $query->where('program_type', $programType);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $search = trim((string) $request->search);
                $prefixSearch = $search.'%';
                $containsSearch = '%'.$search.'%';

                $q->where('admission_number', $search)
                    ->orWhere('student_id', $search)
                    ->orWhere('contact_number', $search)
                    ->orWhere('first_name', 'like', $prefixSearch)
                    ->orWhere('last_name', 'like', $prefixSearch)
                    ->orWhere('father_name', 'like', $prefixSearch)
                    ->orWhere('course_name', 'like', $prefixSearch)
                    ->orWhere('first_name', 'like', $containsSearch)
                    ->orWhere('last_name', 'like', $containsSearch)
                    ->orWhere('father_name', 'like', $containsSearch)
                    ->orWhere('admission_number', 'like', $containsSearch)
                    ->orWhere('student_id', 'like', $containsSearch);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        $sortBy = $request->get('sort_by', 'created_at');
        $order = $request->get('order', 'desc');

        if (! in_array($sortBy, ['created_at', 'first_name', 'admission_number'])) {
            $sortBy = 'created_at';
        }

        if (! in_array($order, ['asc', 'desc'])) {
            $order = 'desc';
        }

        return $query->orderBy($sortBy, $order);
    }

    private function siblingCandidateStudents(?int $excludeId = null)
    {
        return Student::query()
            ->select(['id', 'first_name', 'last_name', 'student_id', 'admission_number', 'father_name', 'sibling_group_id'])
            ->when($excludeId, fn ($query) => $query->where('id', '!=', $excludeId))
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();
    }

    private function syncSiblingGroup(Student $student, array $siblingIds): void
    {
        $siblingIds = collect($siblingIds)
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->reject(fn ($id) => $id === $student->id)
            ->unique()
            ->values();

        if ($siblingIds->isEmpty()) {
            $student->update(['sibling_group_id' => null]);

            return;
        }

        $existingGroup = Student::whereIn('id', $siblingIds)
            ->whereNotNull('sibling_group_id')
            ->value('sibling_group_id');

        $groupId = $existingGroup ?: ($student->sibling_group_id ?: 'family_'.Str::uuid());

        Student::whereIn('id', $siblingIds->push($student->id)->all())
            ->update(['sibling_group_id' => $groupId]);
    }

    private function nextSequentialCode(string $column, string $fallback): string
    {
        $lastValue = Student::withTrashed()
            ->whereNotNull($column)
            ->latest('id')
            ->value($column);

        if (! $lastValue || ! preg_match('/^(.*?)(\d+)$/', $lastValue, $matches)) {
            return $fallback;
        }

        $prefix = $matches[1];
        $number = $matches[2];
        $nextNumber = (string) ((int) $number + 1);

        return $prefix.str_pad($nextNumber, strlen($number), '0', STR_PAD_LEFT);
    }

    private function ensureStudentImageDirectory(): void
    {
        $directory = public_path('students');

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }
    }

    private function studentImportHeaders(): array
    {
        return [
            'program_type', 'academic_year', 'student_id', 'admission_number', 'admission_date',
            'status', 'first_name', 'last_name', 'gender', 'date_of_birth', 'class_name',
            'class_code', 'course_name', 'course_duration', 'father_name', 'father_number',
            'mother_name', 'mother_number', 'contact_number', 'email', 'school_name',
            'religion', 'category', 'address', 'username', 'password', 'notes',
        ];
    }

    private function normalizeStudentImportRow(array $headers, array $row): array
    {
        $data = [];

        foreach ($headers as $index => $header) {
            $data[$header] = trim((string) ($row[$index] ?? ''));
        }

        foreach (['program_type', 'status', 'gender'] as $field) {
            if (isset($data[$field])) {
                $data[$field] = strtolower($data[$field]);
            }
        }

        return $data;
    }

    private function resolveClassId(array $data): ?int
    {
        if (! empty($data['class_code'])) {
            $class = ClassModel::where('code', $data['class_code'])->first();
            if ($class) {
                return $class->id;
            }
        }

        if (! empty($data['class_name'])) {
            return ClassModel::firstOrCreate(
                ['name' => $data['class_name']],
                [
                    'code' => $data['class_code'] ?: null,
                    'academic_year' => $data['academic_year'] ?: now()->year.'-'.(now()->year + 1),
                    'is_active' => true,
                ]
            )->id;
        }

        return null;
    }

    private function parseImportDate(?string $value): ?string
    {
        if (! $value) {
            return null;
        }

        if (is_numeric($value)) {
            return Carbon::createFromDate(1899, 12, 30)->addDays((int) $value)->toDateString();
        }

        try {
            return Carbon::parse($value)->toDateString();
        } catch (\Throwable) {
            return null;
        }
    }

    private function readStudentImportRows($file): array
    {
        if (strtolower($file->getClientOriginalExtension()) === 'xlsx') {
            return $this->readXlsxRows($file->getRealPath());
        }

        $path = $file->getRealPath();
        $firstLineHandle = fopen($path, 'r');
        $firstLine = (string) fgets($firstLineHandle);
        fclose($firstLineHandle);
        $delimiter = str_contains($firstLine, "\t") ? "\t" : (substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',');
        $rows = [];
        $handle = fopen($path, 'r');

        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            $rows[] = $row;
        }

        fclose($handle);

        return $rows;
    }

    private function readXlsxRows(string $path): array
    {
        if (! class_exists(\ZipArchive::class)) {
            throw new \RuntimeException('XLSX import requires ZipArchive. Please upload CSV.');
        }

        $zip = new \ZipArchive;
        if ($zip->open($path) !== true) {
            throw new \RuntimeException('Unable to read XLSX file. Please upload CSV.');
        }

        $sharedStrings = [];
        $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedXml !== false) {
            $shared = simplexml_load_string($sharedXml);
            foreach ($shared->si as $item) {
                $parts = [];
                if (isset($item->t)) {
                    $parts[] = (string) $item->t;
                }
                foreach ($item->r ?? [] as $run) {
                    $parts[] = (string) $run->t;
                }
                $sharedStrings[] = implode('', $parts);
            }
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        if ($sheetXml === false) {
            throw new \RuntimeException('First worksheet not found in XLSX.');
        }

        $sheet = simplexml_load_string($sheetXml);
        $rows = [];

        foreach ($sheet->sheetData->row as $row) {
            $values = [];
            foreach ($row->c as $cell) {
                $columnIndex = $this->excelColumnIndex(preg_replace('/\d+/', '', (string) $cell['r']));
                while (count($values) < $columnIndex) {
                    $values[] = '';
                }

                $value = (string) $cell->v;
                if ((string) $cell['t'] === 's') {
                    $value = $sharedStrings[(int) $value] ?? '';
                } elseif ((string) $cell['t'] === 'inlineStr') {
                    $value = (string) $cell->is->t;
                }

                $values[] = $value;
            }
            $rows[] = $values;
        }

        return $rows;
    }

    private function excelColumnIndex(string $letters): int
    {
        $index = 0;
        foreach (str_split($letters) as $letter) {
            $index = ($index * 26) + (ord(strtoupper($letter)) - 64);
        }

        return max(1, $index) - 1;
    }
}
