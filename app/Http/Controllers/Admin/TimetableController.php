<?php

namespace App\Http\Controllers\Admin;

use App\Models\ClassModel;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\TimeSlot;
use App\Models\Timetable;
use Illuminate\Http\Request;

class TimetableController
{
    public function index(Request $request)
    {
        $programType = $request->get('program_type');

        $timetables = Timetable::with(['teacher:id,name', 'timeSlot:id,slot_name,start_time,end_time'])
            ->withCount('students')
            ->when($request->filled('teacher_id'), fn ($query) => $query->where('teacher_id', $request->teacher_id))
            ->when($request->filled('day'), fn ($query) => $query->where('day', $request->day))
            ->when($request->filled('time_slot_id'), fn ($query) => $query->where('time_slot_id', $request->time_slot_id))
            ->when($request->filled('search') || in_array($programType, ['coaching', 'computer']) || $request->filled('class_id') || $request->filled('course_name'), function ($query) use ($request, $programType) {
                $query->whereHas('students', function ($studentQuery) use ($request, $programType) {
                    if (in_array($programType, ['coaching', 'computer'])) {
                        $studentQuery->where('program_type', $programType);
                    }

                    if ($programType === 'coaching' && $request->filled('class_id')) {
                        $studentQuery->where('class_id', $request->class_id);
                    }

                    if ($programType === 'computer' && $request->filled('course_name')) {
                        $studentQuery->where('course_name', $request->course_name);
                    }

                    if ($request->filled('search')) {
                        $search = trim((string) $request->search);
                        $studentQuery->where(function ($q) use ($search) {
                            $q->where('first_name', 'like', $search.'%')
                                ->orWhere('last_name', 'like', $search.'%')
                                ->orWhere('admission_number', 'like', $search.'%')
                                ->orWhere('student_id', 'like', $search.'%');
                        });
                    }
                });
            })
            ->orderBy('day')
            ->orderBy(TimeSlot::select('start_time')->whereColumn('time_slots.id', 'timetables.time_slot_id')->limit(1))
            ->paginate(15)
            ->withQueryString();

        $teachers = Teacher::orderBy('name')->get(['id', 'name', 'teacher_type']);
        $timeSlots = TimeSlot::orderBy('start_time')->get(['id', 'slot_name', 'start_time', 'end_time']);
        $classes = ClassModel::orderBy('name')->get(['id', 'name']);
        $courses = Student::where('program_type', 'computer')
            ->whereNotNull('course_name')
            ->where('course_name', '!=', '')
            ->distinct()
            ->orderBy('course_name')
            ->pluck('course_name');
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

        return view('admin.timetables.index', compact('timetables', 'teachers', 'timeSlots', 'classes', 'courses', 'days', 'programType'));
    }

    public function create(Request $request)
    {
        $programType = $request->get('program_type', 'coaching');
        $selectedTeacher = null;

        if ($request->filled('teacher_id')) {
            $selectedTeacher = Teacher::with(['classes:id', 'assignedStudents:id'])->find($request->teacher_id);
            if ($selectedTeacher) {
                $programType = $selectedTeacher->teacher_type ?? $programType;
            }
        }

        $studentsQuery = Student::query()
            ->with('class:id,name')
            ->where('program_type', $programType)
            ->when($selectedTeacher && $selectedTeacher->teacher_type === 'coaching', function ($query) use ($selectedTeacher) {
                $classIds = $selectedTeacher->classes->pluck('id')->all();
                $query->whereIn('class_id', $classIds ?: [0]);
            })
            ->when($selectedTeacher && $selectedTeacher->teacher_type === 'computer', function ($query) use ($selectedTeacher) {
                $studentIds = $selectedTeacher->assignedStudents->pluck('id')->all();
                $query->whereIn('id', $studentIds ?: [0]);
            })
            ->when($programType === 'coaching' && $request->filled('class_id'), fn ($query) => $query->where('class_id', $request->class_id))
            ->when($programType === 'computer' && $request->filled('course_name'), fn ($query) => $query->where('course_name', $request->course_name))
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim((string) $request->search);
                $query->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', $search.'%')
                        ->orWhere('last_name', 'like', $search.'%')
                        ->orWhere('admission_number', 'like', $search.'%')
                        ->orWhere('student_id', 'like', $search.'%')
                        ->orWhere('contact_number', 'like', $search.'%');
                });
            });

        $students = $studentsQuery
            ->orderBy('first_name')
            ->paginate(20)
            ->withQueryString();
        $classes = ClassModel::orderBy('name')->get(['id', 'name']);
        $courses = Student::where('program_type', 'computer')
            ->whereNotNull('course_name')
            ->where('course_name', '!=', '')
            ->distinct()
            ->orderBy('course_name')
            ->pluck('course_name');
        $timeSlots = TimeSlot::orderBy('start_time')->get(['id', 'slot_name', 'start_time', 'end_time']);
        $teachers = Teacher::where('is_active', true)->orderBy('name')->get(['id', 'name', 'teacher_type']);

        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

        return view('admin.timetables.create', compact('students', 'timeSlots', 'teachers', 'days', 'classes', 'courses', 'programType', 'selectedTeacher'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'teacher_id' => ['required', 'exists:teachers,id'],
            'day' => ['required', 'in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday'],
            'time_slot_id' => ['required', 'exists:time_slots,id'],
            'students' => ['required', 'array'],
            'students.*' => ['exists:students,id'],
        ]);

        $teacher = Teacher::with(['classes:id', 'assignedStudents:id'])->findOrFail($validated['teacher_id']);
        $allowedStudentIds = $teacher->teacher_type === 'computer'
            ? $teacher->assignedStudents->pluck('id')->all()
            : Student::where('program_type', 'coaching')
                ->whereIn('class_id', $teacher->classes->pluck('id')->all() ?: [0])
                ->pluck('id')
                ->all();

        abort_if(count(array_diff(array_map('intval', $validated['students']), $allowedStudentIds)) > 0, 422, 'Selected students must belong to the selected teacher access scope.');

        $timetable = Timetable::create([
            'subject' => $validated['subject'],
            'teacher_id' => $validated['teacher_id'] ?? null,
            'day' => $validated['day'],
            'time_slot_id' => $validated['time_slot_id'],
        ]);

        $timetable->students()->syncWithoutDetaching($validated['students']);

        return redirect()->route('timetables.create')->with('success', 'Timetable assigned successfully');
    }
}
