<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Attendance;
use App\Models\Student;
use App\Models\StudentFee;
use App\Models\Teacher;
use App\Models\Timetable;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TeacherDashboardController extends Controller
{
    private function currentTeacher(): Teacher
    {
        $teacher = Teacher::with(['classes', 'assignedStudents'])->where('user_id', Auth::user()->id)->first();

        abort_if(! $teacher || ! $teacher->is_active, 403, 'Teacher profile is not active or not linked with this login account.');

        return $teacher;
    }

    private function accessibleStudentsQuery(Teacher $teacher)
    {
        $query = Student::query();

        if ($teacher->teacher_type === 'computer') {
            return $query
                ->where('program_type', 'computer')
                ->whereHas('assignedTeachers', fn ($teacherQuery) => $teacherQuery->where('teachers.id', $teacher->id));
        }

        $classIds = $teacher->classes->pluck('id')->all();

        return $query
            ->where('program_type', 'coaching')
            ->whereIn('class_id', $classIds ?: [0]);
    }

    public function dashboard()
    {
        $teacher = $this->currentTeacher();
        $totalStudents = (clone $this->accessibleStudentsQuery($teacher))->count();
        $activeStudents = (clone $this->accessibleStudentsQuery($teacher))->where('status', 'active')->count();
        $todayAttendance = Attendance::where('date', now()->toDateString())
            ->whereIn('student_id', (clone $this->accessibleStudentsQuery($teacher))->select('id'))
            ->count();
        $pendingFees = $teacher->can_view_pending_fees
            ? StudentFee::where('status', 'unpaid')
                ->whereIn('student_id', (clone $this->accessibleStudentsQuery($teacher))->select('id'))
                ->sum('amount')
            : 0;
        $pendingFeeStudents = $teacher->can_view_pending_fees
            ? (clone $this->accessibleStudentsQuery($teacher))->whereHas('fees', fn ($query) => $query->where('status', 'unpaid'))->count()
            : 0;

        $recentStudentsQuery = $this->accessibleStudentsQuery($teacher)->with('class')->latest()->limit(6);
        if ($teacher->can_view_pending_fees) {
            $recentStudentsQuery->withSum(['fees as pending_fees_sum' => fn ($query) => $query->where('status', 'unpaid')], 'amount');
        }
        $recentStudents = $recentStudentsQuery->get();
        $pendingAttendanceToday = max(0, $totalStudents - $todayAttendance);
        $notifications = collect();

        if ($pendingAttendanceToday > 0 && $teacher->can_mark_attendance) {
            $notifications->push([
                'type' => 'warning',
                'title' => 'Today attendance pending',
                'message' => 'You have '.$pendingAttendanceToday.' assigned students pending for today attendance. Please complete it.',
                'action_url' => route('teacher.attendance.mark'),
                'created_at' => now(),
            ]);
        }

        $notifications = $notifications->merge(
            AppNotification::where(function ($query) use ($teacher) {
                $query->where('user_id', $teacher->user_id)
                    ->orWhere('role', 'teacher');
            })
                ->latest()
                ->limit(6)
                ->get()
                ->map(fn ($notification) => [
                    'type' => $notification->type,
                    'title' => $notification->title,
                    'message' => $notification->message,
                    'action_url' => $notification->action_url,
                    'created_at' => $notification->created_at,
                ])
        )->take(8);

        $attendanceCompletionPercent = $totalStudents > 0
            ? round(($todayAttendance / $totalStudents) * 100)
            : 0;

        return view('teacher.dashboard.index', compact(
            'teacher',
            'totalStudents',
            'activeStudents',
            'todayAttendance',
            'pendingAttendanceToday',
            'attendanceCompletionPercent',
            'pendingFees',
            'pendingFeeStudents',
            'recentStudents',
            'notifications'
        ));
    }

    public function students(Request $request)
    {
        $teacher = $this->currentTeacher();
        $studentsQuery = $this->accessibleStudentsQuery($teacher)
            ->with('class')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('first_name', 'like', '%'.$request->search.'%')
                        ->orWhere('last_name', 'like', '%'.$request->search.'%')
                        ->orWhere('admission_number', 'like', '%'.$request->search.'%')
                        ->orWhere('student_id', 'like', '%'.$request->search.'%');
                });
            })
            ->when($teacher->teacher_type === 'coaching' && $request->filled('class_id'), fn ($query) => $query->where('class_id', $request->class_id))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status));

        if ($teacher->can_view_pending_fees) {
            $studentsQuery
                ->withSum(['fees as pending_fees_sum' => fn ($query) => $query->where('status', 'unpaid')], 'amount')
                ->when($request->filled('fee_status') && $request->fee_status === 'pending', function ($query) {
                    $query->whereHas('fees', fn ($feeQuery) => $feeQuery->where('status', 'unpaid'));
                });
        }

        $students = $studentsQuery
            ->orderBy('first_name')
            ->paginate(12)
            ->withQueryString();

        $classes = $teacher->teacher_type === 'coaching' ? $teacher->classes : collect();

        return view('teacher.students.index', compact('teacher', 'students', 'classes'));
    }

    public function timetable(Request $request)
    {
        $teacher = $this->currentTeacher();
        $selectedDate = $request->filled('date') ? Carbon::parse($request->date) : now();
        $selectedDay = $request->boolean('show_all') ? null : $selectedDate->format('l');

        $timetables = Timetable::with(['timeSlot', 'students.class'])
            ->where('teacher_id', $teacher->id)
            ->when($selectedDay, fn ($query) => $query->where('day', $selectedDay))
            ->when($request->filled('time_slot_id'), fn ($query) => $query->where('time_slot_id', $request->time_slot_id))
            ->orderBy('day')
            ->orderBy(
                \App\Models\TimeSlot::select('start_time')
                    ->whereColumn('time_slots.id', 'timetables.time_slot_id')
                    ->limit(1)
            )
            ->get();

        $timeSlots = \App\Models\TimeSlot::orderBy('start_time')->get();
        $showAll = $request->boolean('show_all');

        return view('teacher.timetable.index', compact('teacher', 'timetables', 'timeSlots', 'selectedDate', 'selectedDay', 'showAll'));
    }

    public function attendance(Request $request)
    {
        $teacher = $this->currentTeacher();
        abort_if(! $teacher->can_view_attendance, 403, 'You do not have attendance access.');

        $accessibleStudentIds = (clone $this->accessibleStudentsQuery($teacher))->pluck('id');

        $attendances = Attendance::with('student.class')
            ->whereIn('student_id', $accessibleStudentIds)
            ->when($request->filled('date'), fn ($query) => $query->where('date', $request->date))
            ->when($request->filled('month'), function ($query) use ($request) {
                $month = Carbon::parse($request->month.'-01');
                $query->whereYear('date', $month->year)->whereMonth('date', $month->month);
            })
            ->when($teacher->teacher_type === 'coaching' && $request->filled('class_id'), function ($query) use ($request) {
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

        $classes = $teacher->teacher_type === 'coaching' ? $teacher->classes : collect();

        return view('teacher.attendance.index', compact('teacher', 'attendances', 'classes'));
    }

    public function markAttendance(Request $request)
    {
        $teacher = $this->currentTeacher();
        abort_if(! $teacher->can_view_attendance, 403, 'You do not have attendance access.');

        $date = now()->toDateString();
        $selectedDate = Carbon::parse($date);
        $today = now()->toDateString();
        $isToday = $date === $today;
        $selectedDay = $selectedDate->format('l');
        $students = collect();
        $attendanceRecords = collect();

        $students = $this->accessibleStudentsQuery($teacher)
            ->with('class')
            ->when($teacher->teacher_type === 'coaching' && $request->filled('class_id'), function ($query) use ($request) {
                $query->where('class_id', $request->class_id);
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

        $attendanceRecords = Attendance::where('date', $date)
            ->whereIn('student_id', $students->pluck('id'))
            ->pluck('status', 'student_id');

        $attendanceSummary = [
            'total' => $students->count(),
            'marked' => $attendanceRecords->count(),
            'pending' => max(0, $students->count() - $attendanceRecords->count()),
            'present' => $attendanceRecords->filter(fn ($status) => $status === 'p')->count(),
            'absent' => $attendanceRecords->filter(fn ($status) => $status === 'a')->count(),
            'leave' => $attendanceRecords->filter(fn ($status) => $status === 'l')->count(),
        ];
        $classes = $teacher->teacher_type === 'coaching' ? $teacher->classes : collect();

        return view('teacher.attendance.mark', compact(
            'teacher',
            'students',
            'classes',
            'date',
            'today',
            'isToday',
            'selectedDay',
            'attendanceRecords',
            'attendanceSummary'
        ));
    }

    public function storeAttendance(Request $request)
    {
        $teacher = $this->currentTeacher();
        abort_if(! $teacher->can_mark_attendance, 403, 'You do not have permission to mark attendance.');

        $request->validate([
            'date' => 'required|date',
            'class_id' => 'nullable|exists:classes,id',
            'attendance' => 'required|array',
            'attendance.*' => 'in:p,a,l',
        ]);

        abort_if($request->date !== now()->toDateString(), 403, 'Teachers can update attendance only for the current day.');

        $allowedStudentIds = (clone $this->accessibleStudentsQuery($teacher))
            ->when($teacher->teacher_type === 'coaching' && $request->filled('class_id'), function ($query) use ($request) {
                $query->where('class_id', $request->class_id);
            })
            ->pluck('id')
            ->all();
        $submittedStudentIds = array_map('intval', array_keys($request->attendance));
        abort_if(count(array_diff($submittedStudentIds, $allowedStudentIds)) > 0, 403, 'You can mark attendance only for assigned students.');

        $this->saveAttendanceRows(
            $request->attendance,
            $request->date,
            $teacher->name.' marked your attendance for '.Carbon::parse($request->date)->format('d M Y').'.'
        );

        $adminNotifications = User::where('role', 'admin')->get(['id'])->map(fn ($admin) => [
            'user_id' => $admin->id,
            'role' => 'admin',
            'type' => 'attendance',
            'title' => 'Teacher attendance updated',
            'message' => $teacher->name.' saved attendance for '.Carbon::parse($request->date)->format('d M Y').'.',
            'action_url' => route('attendance.index', ['date' => $request->date]),
            'created_at' => now(),
            'updated_at' => now(),
        ])->all();

        if ($adminNotifications) {
            AppNotification::insert($adminNotifications);
        }

        return redirect()
            ->route('teacher.attendance.mark', [
                'date' => $request->date,
                'class_id' => $request->class_id,
            ])
            ->with('success', 'Attendance saved successfully');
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
