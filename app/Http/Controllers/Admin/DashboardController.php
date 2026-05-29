<?php

namespace App\Http\Controllers\Admin; // Note the updated namespace

use App\Models\AppNotification;
use App\Models\Attendance;
use App\Models\ClassModel;
use App\Models\Student;
use App\Models\StudentFee;
use App\Models\StudentQuery;
use App\Models\Teacher;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController
{
    public function index()
    {
        $dashboardData = Cache::store('file')->remember('admin_dashboard_data', now()->addSeconds(60), function () {
            $today = now()->toDateString();
            $hasPaidAmount = Schema::hasColumn('student_fees', 'paid_amount');
            $paidAmountSql = $hasPaidAmount
                ? 'COALESCE(paid_amount, 0)'
                : "CASE WHEN status = 'paid' THEN amount - COALESCE(discount, 0) ELSE 0 END";
            $balanceAmountSql = $hasPaidAmount
                ? 'CASE WHEN amount - COALESCE(discount, 0) - COALESCE(paid_amount, 0) > 0 THEN amount - COALESCE(discount, 0) - COALESCE(paid_amount, 0) ELSE 0 END'
                : "CASE WHEN status IN ('unpaid', 'partial') THEN amount - COALESCE(discount, 0) ELSE 0 END";

            $stats = [
                'total_students' => Student::count(),
                'active_students' => Student::where('status', 'active')->count(),
                'coaching_students' => Student::where('program_type', 'coaching')->count(),
                'computer_students' => Student::where('program_type', 'computer')->count(),
                'teachers' => Teacher::count(),
                'active_teachers' => Teacher::where('is_active', true)->count(),
                'fees_collected' => StudentFee::sum(DB::raw($paidAmountSql)),
                'fees_pending' => StudentFee::sum(DB::raw($balanceAmountSql)),
                'attendance_today' => Attendance::whereDate('date', $today)->count(),
                'pending_queries' => StudentQuery::where('query_status', 'pending')->count(),
            ];

            $programPie = [
                'labels' => ['Coaching', 'Computer'],
                'values' => [$stats['coaching_students'], $stats['computer_students']],
            ];

            $feeBars = collect(range(5, 0))->map(function ($monthsAgo) use ($paidAmountSql, $balanceAmountSql) {
                $month = now()->subMonths($monthsAgo);

                return [
                    'label' => $month->format('M'),
                    'paid' => (float) StudentFee::whereIn('status', ['paid', 'partial'])
                        ->whereYear('paid_date', $month->year)
                        ->whereMonth('paid_date', $month->month)
                        ->sum(DB::raw($paidAmountSql)),
                    'pending' => (float) StudentFee::whereIn('status', ['unpaid', 'partial'])
                        ->whereYear('created_at', $month->year)
                        ->whereMonth('created_at', $month->month)
                        ->sum(DB::raw($balanceAmountSql)),
                ];
            })->values();

            $attendanceBars = collect(range(6, 0))->map(function ($daysAgo) {
                $date = Carbon::today()->subDays($daysAgo);

                return [
                    'label' => $date->format('d M'),
                    'present' => Attendance::whereDate('date', $date)->where('status', 'p')->count(),
                    'absent' => Attendance::whereDate('date', $date)->where('status', 'a')->count(),
                    'leave' => Attendance::whereDate('date', $date)->where('status', 'l')->count(),
                ];
            })->values();

            $feeStatusGraph = collect(['paid', 'unpaid', 'partial'])->map(function ($status) use ($paidAmountSql, $balanceAmountSql) {
                $query = StudentFee::where('status', $status);

                return [
                    'status' => $status,
                    'label' => ucfirst($status),
                    'count' => (clone $query)->count(),
                    'amount' => (float) $query->sum(DB::raw($status === 'paid' ? $paidAmountSql : $balanceAmountSql)),
                    'color' => [
                        'paid' => '#16a34a',
                        'unpaid' => '#dc2626',
                        'partial' => '#f59e0b',
                    ][$status],
                ];
            })->values();

            $classDistribution = ClassModel::withCount(['students as students_count' => function ($query) {
                $query->where('program_type', 'coaching');
            }])
                ->orderByDesc('students_count')
                ->orderBy('name')
                ->limit(8)
                ->get(['id', 'name'])
                ->map(fn ($class) => [
                    'label' => $class->name,
                    'count' => $class->students_count,
                ]);

            $unassignedClassCount = Student::where('program_type', 'coaching')
                ->whereNull('class_id')
                ->count();

            if ($unassignedClassCount > 0) {
                $classDistribution->push([
                    'label' => 'Not Assigned',
                    'count' => $unassignedClassCount,
                ]);
            }

            $computerCourseGraph = Student::where('program_type', 'computer')
                ->selectRaw("COALESCE(NULLIF(course_name, ''), 'Not Assigned') as label")
                ->selectRaw('COUNT(*) as count')
                ->groupBy('label')
                ->orderByDesc('count')
                ->limit(8)
                ->get();

            $teacherTypeGraph = Teacher::selectRaw("COALESCE(NULLIF(teacher_type, ''), 'General') as label")
                ->selectRaw('COUNT(*) as count')
                ->groupBy('label')
                ->orderByDesc('count')
                ->get();

            $recentFees = StudentFee::with('student:id,first_name,last_name,admission_number')
                ->latest()
                ->limit(6)
                ->get(['id', 'student_id', 'fees_of_month', 'amount', 'discount', 'status', 'created_at']);

            $recentStudents = Student::with('class:id,name')
                ->latest()
                ->limit(6)
                ->get(['id', 'first_name', 'last_name', 'program_type', 'class_id', 'course_name', 'course_duration', 'created_at']);

            $recentCoachingQueries = StudentQuery::with('class:id,name')
                ->where('program_type', 'coaching')
                ->latest()
                ->limit(4)
                ->get();

            $recentComputerQueries = StudentQuery::where('program_type', 'computer')
                ->latest()
                ->limit(4)
                ->get();

            $pendingAttendanceStudents = Student::where('status', 'active')
                ->whereNotIn('id', Attendance::whereDate('date', $today)->select('student_id'))
                ->count();

            $systemNotifications = collect();
            if ($pendingAttendanceStudents > 0) {
                $systemNotifications->push([
                    'type' => 'warning',
                    'title' => 'Today attendance pending',
                    'message' => $pendingAttendanceStudents.' active students still need today attendance. Please complete it.',
                    'action_url' => route('attendance.create'),
                    'action_label' => 'Mark Attendance',
                    'created_at' => now(),
                ]);
            }

            $notifications = AppNotification::where(function ($query) {
                $query->where('role', 'admin')
                    ->orWhereIn('user_id', User::where('role', 'admin')->select('id'));
            })
                ->latest()
                ->limit(8)
                ->get(['id', 'type', 'title', 'message', 'action_url', 'created_at'])
                ->map(fn ($notification) => [
                    'type' => $notification->type,
                    'title' => $notification->title,
                    'message' => $notification->message,
                    'action_url' => $notification->admin_action_url,
                    'action_label' => $notification->admin_action_label,
                    'created_at' => $notification->created_at,
                ]);

            $notifications = $systemNotifications->merge($notifications)->take(10);

            return compact(
                'stats',
                'programPie',
                'feeBars',
                'attendanceBars',
                'feeStatusGraph',
                'classDistribution',
                'computerCourseGraph',
                'teacherTypeGraph',
                'recentFees',
                'recentStudents',
                'recentCoachingQueries',
                'recentComputerQueries',
                'notifications'
            );
        });

        return view('admin.dashboard', $dashboardData);
    }

    public function analysis()
    {
        $studentBase = Student::query();
        $feeNetAmount = 'amount - COALESCE(discount, 0)';
        $hasPaidAmount = Schema::hasColumn('student_fees', 'paid_amount');
        $paidAmountSql = $hasPaidAmount
            ? 'COALESCE(paid_amount, 0)'
            : "CASE WHEN status = 'paid' THEN {$feeNetAmount} ELSE 0 END";
        $feeBalanceAmount = $hasPaidAmount
            ? 'CASE WHEN amount - COALESCE(discount, 0) - COALESCE(paid_amount, 0) > 0 THEN amount - COALESCE(discount, 0) - COALESCE(paid_amount, 0) ELSE 0 END'
            : "CASE WHEN status IN ('unpaid', 'partial') THEN {$feeNetAmount} ELSE 0 END";

        $summary = [
            'total_students' => (clone $studentBase)->count(),
            'active_students' => (clone $studentBase)->where('status', 'active')->count(),
            'inactive_students' => (clone $studentBase)->where('status', 'inactive')->count(),
            'coaching_students' => (clone $studentBase)->where('program_type', 'coaching')->count(),
            'computer_students' => (clone $studentBase)->where('program_type', 'computer')->count(),
            'total_teachers' => Teacher::count(),
            'active_teachers' => Teacher::where('is_active', true)->count(),
            'inactive_teachers' => Teacher::where('is_active', false)->count(),
            'total_fees' => (float) StudentFee::sum(DB::raw($feeNetAmount)),
            'paid_fees' => (float) StudentFee::sum(DB::raw($paidAmountSql)),
            'pending_fees' => (float) StudentFee::sum(DB::raw($feeBalanceAmount)),
            'paid_fee_records' => StudentFee::where('status', 'paid')->count(),
            'pending_fee_records' => StudentFee::whereIn('status', ['unpaid', 'partial'])->count(),
        ];

        $summary['collection_percent'] = $summary['total_fees'] > 0
            ? round(($summary['paid_fees'] / $summary['total_fees']) * 100, 1)
            : 0;

        $feeByProgram = StudentFee::query()
            ->join('students', 'students.id', '=', 'student_fees.student_id')
            ->selectRaw("COALESCE(students.program_type, 'coaching') as program_type")
            ->selectRaw($hasPaidAmount ? 'SUM(COALESCE(student_fees.paid_amount, 0)) as paid' : "SUM(CASE WHEN student_fees.status = 'paid' THEN student_fees.amount - COALESCE(student_fees.discount, 0) ELSE 0 END) as paid")
            ->selectRaw($hasPaidAmount ? "SUM(CASE WHEN student_fees.amount - COALESCE(student_fees.discount, 0) - COALESCE(student_fees.paid_amount, 0) > 0 THEN student_fees.amount - COALESCE(student_fees.discount, 0) - COALESCE(student_fees.paid_amount, 0) ELSE 0 END) as pending" : "SUM(CASE WHEN student_fees.status IN ('unpaid', 'partial') THEN student_fees.amount - COALESCE(student_fees.discount, 0) ELSE 0 END) as pending")
            ->selectRaw("SUM({$feeNetAmount}) as total")
            ->groupBy('students.program_type')
            ->get()
            ->keyBy('program_type');

        $classBreakdown = ClassModel::with(['students' => function ($query) {
            $query->where('program_type', 'coaching')
                ->orderBy('first_name')
                ->orderBy('last_name')
                ->select('id', 'first_name', 'last_name', 'admission_number', 'class_id', 'status');
        }])
            ->withCount(['students as students_count' => function ($query) {
                $query->where('program_type', 'coaching');
            }])
            ->orderBy('name')
            ->get();

        $unassignedCoachingStudents = Student::where('program_type', 'coaching')
            ->whereNull('class_id')
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get(['id', 'first_name', 'last_name', 'admission_number', 'status']);

        $computerCourseBreakdown = Student::where('program_type', 'computer')
            ->selectRaw("COALESCE(NULLIF(course_name, ''), 'Not Assigned') as course_name")
            ->selectRaw("COALESCE(NULLIF(course_duration, ''), '-') as course_duration")
            ->selectRaw('COUNT(*) as students_count')
            ->groupBy('course_name', 'course_duration')
            ->orderBy('course_name')
            ->get();

        $computerStudents = Student::where('program_type', 'computer')
            ->orderBy('course_name')
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get(['id', 'first_name', 'last_name', 'admission_number', 'course_name', 'course_duration', 'status']);

        $teacherBreakdown = Teacher::selectRaw("COALESCE(NULLIF(teacher_type, ''), 'General') as teacher_type")
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active')
            ->groupBy('teacher_type')
            ->orderBy('teacher_type')
            ->get();

        $teachers = Teacher::orderBy('name')
            ->get(['id', 'name', 'employee_code', 'teacher_type', 'phone', 'specialization', 'is_active']);

        $pendingFees = StudentFee::with('student:id,first_name,last_name,admission_number,program_type,class_id,course_name')
            ->whereIn('status', ['unpaid', 'partial'])
            ->latest()
            ->limit(20)
            ->get(['id', 'student_id', 'fees_of_month', 'amount', 'discount', 'status', 'created_at']);

        $siblingGroups = Student::with([
            'class:id,name',
            'fees' => function ($query) {
                $query->select('id', 'student_id', 'amount', 'discount', 'status');
            },
        ])
            ->whereNotNull('sibling_group_id')
            ->orderBy('sibling_group_id')
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get([
                'id',
                'sibling_group_id',
                'first_name',
                'last_name',
                'admission_number',
                'program_type',
                'class_id',
                'course_name',
                'father_name',
                'father_number',
                'status',
            ])
            ->groupBy('sibling_group_id')
            ->filter(fn ($students) => $students->count() > 1)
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

        $siblingSummary = [
            'families' => $siblingGroups->count(),
            'students' => $siblingGroups->sum('students_count'),
            'active_students' => $siblingGroups->sum('active_students'),
            'fee_total' => $siblingGroups->sum('fee_total'),
            'fee_paid' => $siblingGroups->sum('fee_paid'),
            'fee_pending' => $siblingGroups->sum('fee_pending'),
        ];

        return view('admin.analysis.index', compact(
            'summary',
            'feeByProgram',
            'classBreakdown',
            'unassignedCoachingStudents',
            'computerCourseBreakdown',
            'computerStudents',
            'teacherBreakdown',
            'teachers',
            'pendingFees',
            'siblingGroups',
            'siblingSummary'
        ));
    }
}
