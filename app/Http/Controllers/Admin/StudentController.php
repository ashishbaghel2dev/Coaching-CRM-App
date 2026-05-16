<?php

namespace App\Http\Controllers\Admin;

use App\Models\ClassModel;
use App\Models\Student;
use App\Models\StudentFee;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\User;
use Illuminate\Support\Facades\Auth;




class StudentController
{
    public function index(Request $request)
    {
        $programType = $request->get('program_type', 'coaching');

        $query = Student::with('class')
            ->where(function ($q) {
                $q->whereNull('user_id')
                    ->orWhereHas('user', fn ($userQuery) => $userQuery->where('role', 'student'));
            });

        if (in_array($programType, ['coaching', 'computer'])) {
            $query->where('program_type', $programType);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('first_name', 'like', '%'.$request->search.'%')
                    ->orWhere('last_name', 'like', '%'.$request->search.'%')
                    ->orWhere('father_name', 'like', '%'.$request->search.'%')
                    ->orWhere('admission_number', 'like', '%'.$request->search.'%');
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

        if (! in_array($sortBy, [
            'created_at',
            'first_name',
            'admission_number',
        ])) {
            $sortBy = 'created_at';
        }

        if (! in_array($order, ['asc', 'desc'])) {
            $order = 'desc';
        }

        $students = $query
            ->orderBy($sortBy, $order)
            ->paginate(8);

        // Dropdown data
        $classes = ClassModel::all();
        return view('admin.students.index', compact(
            'students',
            'classes'
        ));
    }

    public function create()
    {
        $classes = ClassModel::all();

        return view('admin.students.create', compact('classes'));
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
            'class_id' => 'nullable|required_if:program_type,coaching|exists:classes,id',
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
            'course_name' => 'nullable|required_if:program_type,computer|string',
            'course_duration' => 'nullable|required_if:program_type,computer|string',
            'notes' => 'nullable|string',
            'contact_number' => 'required|string',
            'email' => 'nullable|email',
            'username' => 'required|unique:students,username',
            'password' => 'required|min:6',
            'status' => 'nullable|in:active,inactive',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // 📸 Image Upload (public folder)
        if ($request->hasFile('image')) {
            $image = $request->file('image');

            $imageName = 'student_'.time().'_'.Str::random(8).'.'.$image->getClientOriginalExtension();

            $image->move(public_path('students'), $imageName);

            // Save image path in DB
            $validated['image'] = 'students/'.$imageName;
        }

        $validated['status'] = $validated['status'] ?? 'active';
        $validated['program_type'] = $validated['program_type'] ?? 'coaching';
        if ($validated['program_type'] === 'computer') {
            $validated['class_id'] = null;
        }

      $user = User::create([
    'name' => $validated['first_name'] . ' ' . $validated['last_name'],
    'username' => $validated['username'],
    'phone' => $validated['contact_number'],
    'password' => $validated['password'],
    'role' => 'student',
    'status' => $validated['status'] === 'active' ? 1 : 0,
]);

        $validated['user_id'] = $user->id;

        Student::create($validated);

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
        $classes = ClassModel::all();

        return view('admin.students.edit', compact('student', 'classes'));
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
            'class_id' => 'nullable|required_if:program_type,coaching|exists:classes,id',
            'gender' => 'required|in:male,female,other',
            'date_of_birth' => 'nullable|date',
            'father_name' => 'required|string',
            'mother_name' => 'nullable|string',
            'school_name' => 'nullable|string',
            'course_name' => 'nullable|required_if:program_type,computer|string',
            'course_duration' => 'nullable|required_if:program_type,computer|string',
            'contact_number' => 'required|string',
            'email' => 'nullable|email',
            'status' => 'nullable|in:active,inactive',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

        ]);

        if (($validated['program_type'] ?? 'coaching') === 'computer') {
            $validated['class_id'] = null;
        }

        if ($request->hasFile('image')) {

            // Delete old image
            if ($student->image && file_exists(public_path($student->image))) {
                unlink(public_path($student->image));
            }

            $image = $request->file('image');
            $imageName = 'student_'.time().'_'.Str::random(8).'.'.$image->getClientOriginalExtension();

            $image->move(public_path('students'), $imageName);

            $validated['image'] = 'students/'.$imageName;
        }

        $student->update($validated);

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
}
