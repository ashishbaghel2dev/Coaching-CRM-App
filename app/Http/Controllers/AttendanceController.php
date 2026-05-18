<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Attendance;
use App\Models\ClassModel;
use App\Models\Student;
use App\Models\TimeSlot;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController
{
    public function index(Request $request)
    {
        $attendances = Attendance::with('student.class')
            ->when($request->filled('date'), fn ($query) => $query->whereDate('date', $request->date))
            ->when($request->filled('month'), function ($query) use ($request) {
                $month = Carbon::parse($request->month.'-01');
                $query->whereYear('date', $month->year)->whereMonth('date', $month->month);
            })
            ->when($request->filled('class_id'), function ($query) use ($request) {
                $query->whereHas('student', fn ($studentQuery) => $studentQuery->where('class_id', $request->class_id));
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->whereHas('student', function ($studentQuery) use ($request) {
                    $studentQuery->where('first_name', 'like', '%'.$request->search.'%')
                        ->orWhere('last_name', 'like', '%'.$request->search.'%')
                        ->orWhere('admission_number', 'like', '%'.$request->search.'%');
                });
            })
            ->latest('date')
            ->paginate(20)
            ->withQueryString();

        $classes = ClassModel::all();

        return view('admin.attendance.index', compact('attendances', 'classes'));
    }

    public function create(Request $request)
    {
        $date = $request->get('date', now()->toDateString());
        $students = collect();
        $attendanceRecords = collect();
        $selectedDay = Carbon::parse($date)->format('l');

        if ($request->filled('class_id') || $request->filled('time_slot_id')) {
            $students = Student::with('class')
                ->where('program_type', 'coaching')
                ->when($request->filled('class_id'), fn ($query) => $query->where('class_id', $request->class_id))
                ->when($request->filled('time_slot_id'), function ($query) use ($request, $selectedDay) {
                    $query->whereHas('timetables', function ($timetableQuery) use ($request, $selectedDay) {
                        $timetableQuery->where('time_slot_id', $request->time_slot_id)
                            ->where('day', $selectedDay);
                    });
                })
                ->when($request->filled('search'), function ($query) use ($request) {
                    $query->where(function ($q) use ($request) {
                        $q->where('first_name', 'like', '%'.$request->search.'%')
                            ->orWhere('last_name', 'like', '%'.$request->search.'%')
                            ->orWhere('admission_number', 'like', '%'.$request->search.'%');
                    });
                })
                ->orderBy('first_name')
                ->get();

            $attendanceRecords = Attendance::whereDate('date', $date)
                ->whereIn('student_id', $students->pluck('id'))
                ->pluck('status', 'student_id');
        }

        $classes = ClassModel::all();
        $timeSlots = TimeSlot::orderBy('start_time')->get();

        return view('admin.attendance.mark', compact('students', 'classes', 'timeSlots', 'date', 'attendanceRecords'));
    }

    public function computerIndex(Request $request)
    {
        $attendances = Attendance::with('student')
            ->whereHas('student', fn ($studentQuery) => $studentQuery->where('program_type', 'computer'))
            ->when($request->filled('date'), fn ($query) => $query->whereDate('date', $request->date))
            ->when($request->filled('month'), function ($query) use ($request) {
                $month = Carbon::parse($request->month.'-01');
                $query->whereYear('date', $month->year)->whereMonth('date', $month->month);
            })
            ->when($request->filled('course_name'), function ($query) use ($request) {
                $query->whereHas('student', fn ($studentQuery) => $studentQuery->where('course_name', $request->course_name));
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->whereHas('student', function ($studentQuery) use ($request) {
                    $studentQuery->where('first_name', 'like', '%'.$request->search.'%')
                        ->orWhere('last_name', 'like', '%'.$request->search.'%')
                        ->orWhere('admission_number', 'like', '%'.$request->search.'%')
                        ->orWhere('course_name', 'like', '%'.$request->search.'%');
                });
            })
            ->latest('date')
            ->paginate(20)
            ->withQueryString();

        $courses = Student::where('program_type', 'computer')
            ->whereNotNull('course_name')
            ->select('course_name')
            ->distinct()
            ->orderBy('course_name')
            ->pluck('course_name');

        return view('admin.attendance.computer-index', compact('attendances', 'courses'));
    }

    public function computerCreate(Request $request)
    {
        $date = $request->get('date', now()->toDateString());
        $students = collect();
        $attendanceRecords = collect();
        $selectedDay = Carbon::parse($date)->format('l');

        if ($request->filled('course_name') || $request->filled('time_slot_id')) {
            $students = Student::query()
                ->where('program_type', 'computer')
                ->when($request->filled('course_name'), fn ($query) => $query->where('course_name', $request->course_name))
                ->when($request->filled('time_slot_id'), function ($query) use ($request, $selectedDay) {
                    $query->whereHas('timetables', function ($timetableQuery) use ($request, $selectedDay) {
                        $timetableQuery->where('time_slot_id', $request->time_slot_id)
                            ->where('day', $selectedDay);
                    });
                })
                ->when($request->filled('search'), function ($query) use ($request) {
                    $query->where(function ($q) use ($request) {
                        $q->where('first_name', 'like', '%'.$request->search.'%')
                            ->orWhere('last_name', 'like', '%'.$request->search.'%')
                            ->orWhere('admission_number', 'like', '%'.$request->search.'%')
                            ->orWhere('course_name', 'like', '%'.$request->search.'%');
                    });
                })
                ->orderBy('first_name')
                ->get();

            $attendanceRecords = Attendance::whereDate('date', $date)
                ->whereIn('student_id', $students->pluck('id'))
                ->pluck('status', 'student_id');
        }

        $courses = Student::where('program_type', 'computer')
            ->whereNotNull('course_name')
            ->select('course_name')
            ->distinct()
            ->orderBy('course_name')
            ->pluck('course_name');
        $timeSlots = TimeSlot::orderBy('start_time')->get();

        return view('admin.attendance.computer-mark', compact('students', 'courses', 'timeSlots', 'date', 'attendanceRecords'));
    }

    public function computerStore(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'course_name' => 'nullable|string',
            'time_slot_id' => 'nullable|exists:time_slots,id',
            'attendance' => 'required|array',
            'attendance.*' => 'in:p,a,l',
        ]);

        abort_if(! $request->filled('course_name') && ! $request->filled('time_slot_id'), 422, 'Please select course or time slot before saving computer attendance.');

        $selectedDay = Carbon::parse($request->date)->format('l');
        $allowedStudentIds = Student::where('program_type', 'computer')
            ->when($request->filled('course_name'), fn ($query) => $query->where('course_name', $request->course_name))
            ->when($request->filled('time_slot_id'), function ($query) use ($request, $selectedDay) {
                $query->whereHas('timetables', function ($timetableQuery) use ($request, $selectedDay) {
                    $timetableQuery->where('time_slot_id', $request->time_slot_id)
                        ->where('day', $selectedDay);
                });
            })
            ->pluck('id')
            ->all();

        $submittedStudentIds = array_map('intval', array_keys($request->attendance));
        abort_if(count(array_diff($submittedStudentIds, $allowedStudentIds)) > 0, 403, 'Computer attendance can be saved only for selected course or time slot students.');

        $this->saveAttendanceRows(
            $request->attendance,
            $request->date,
            'Your attendance for '.Carbon::parse($request->date)->format('d M Y').' has been marked.'
        );

        $adminNotifications = User::where('role', 'admin')->get(['id'])->map(fn ($admin) => [
            'user_id' => $admin->id,
            'role' => 'admin',
            'type' => 'attendance',
            'title' => 'Computer attendance saved',
            'message' => 'Computer attendance saved for '.Carbon::parse($request->date)->format('d M Y').'.',
            'action_url' => route('attendance.computer.index', ['date' => $request->date]),
            'created_at' => now(),
            'updated_at' => now(),
        ])->all();

        if ($adminNotifications) {
            AppNotification::insert($adminNotifications);
        }

        return redirect()
            ->route('attendance.computer.create', [
                'date' => $request->date,
                'course_name' => $request->course_name,
                'time_slot_id' => $request->time_slot_id,
            ])
            ->with('success', 'Computer attendance saved successfully');
    }

    // Store Attendance
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'class_id' => 'nullable|exists:classes,id',
            'time_slot_id' => 'nullable|exists:time_slots,id',
            'attendance' => 'required|array',
            'attendance.*' => 'in:p,a,l',
        ]);

        abort_if(! $request->filled('class_id') && ! $request->filled('time_slot_id'), 422, 'Please select class or time slot before saving attendance.');

        $selectedDay = Carbon::parse($request->date)->format('l');
        $allowedStudentIds = Student::where('program_type', 'coaching')
            ->when($request->filled('class_id'), fn ($query) => $query->where('class_id', $request->class_id))
            ->when($request->filled('time_slot_id'), function ($query) use ($request, $selectedDay) {
                $query->whereHas('timetables', function ($timetableQuery) use ($request, $selectedDay) {
                    $timetableQuery->where('time_slot_id', $request->time_slot_id)
                        ->where('day', $selectedDay);
                });
            })
            ->pluck('id')
            ->all();

        $submittedStudentIds = array_map('intval', array_keys($request->attendance));
        abort_if(count(array_diff($submittedStudentIds, $allowedStudentIds)) > 0, 403, 'Attendance can be saved only for selected class or time slot students.');

        $this->saveAttendanceRows(
            $request->attendance,
            $request->date,
            'Your attendance for '.Carbon::parse($request->date)->format('d M Y').' has been marked.'
        );

        $adminNotifications = User::where('role', 'admin')->get(['id'])->map(fn ($admin) => [
            'user_id' => $admin->id,
            'role' => 'admin',
            'type' => 'attendance',
            'title' => 'Coaching attendance saved',
            'message' => 'Coaching attendance saved for '.Carbon::parse($request->date)->format('d M Y').'.',
            'action_url' => route('attendance.index', ['date' => $request->date]),
            'created_at' => now(),
            'updated_at' => now(),
        ])->all();

        if ($adminNotifications) {
            AppNotification::insert($adminNotifications);
        }

        return redirect()
            ->route('attendance.create', [
                'date' => $request->date,
                'class_id' => $request->class_id,
                'time_slot_id' => $request->time_slot_id,
            ])
            ->with('success', 'Attendance Saved Successfully');
    }

    private function saveAttendanceRows(array $attendance, string $date, string $studentMessage): void
    {
        $now = now();
        $studentIds = array_map('intval', array_keys($attendance));
        $students = Student::whereIn('id', $studentIds)->get(['id', 'user_id'])->keyBy('id');

        $attendanceRows = collect($attendance)->map(fn ($status, $studentId) => [
            'student_id' => (int) $studentId,
            'date' => $date,
            'status' => $status,
            'created_at' => $now,
            'updated_at' => $now,
        ])->values()->all();

        $notificationRows = collect($attendance)->map(function ($status, $studentId) use ($students, $studentMessage, $date, $now) {
            $student = $students->get((int) $studentId);

            if (! $student?->user_id) {
                return null;
            }

            return [
                'user_id' => $student->user_id,
                'role' => 'student',
                'type' => 'attendance',
                'title' => 'Attendance updated',
                'message' => $studentMessage,
                'action_url' => route('student.attendance', ['from' => $date, 'to' => $date]),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        })->filter()->values()->all();

        DB::transaction(function () use ($attendanceRows, $notificationRows) {
            Attendance::upsert(
                $attendanceRows,
                ['student_id', 'date'],
                ['status', 'updated_at']
            );

            if ($notificationRows) {
                AppNotification::insert($notificationRows);
            }
        });
    }
}
