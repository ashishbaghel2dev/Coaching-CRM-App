<?php

namespace App\Http\Controllers\Admin; // Note the updated namespace

use App\Models\AppNotification;
use App\Models\Attendance;
use App\Models\Student;
use App\Models\StudentFee;
use App\Models\Teacher;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController
{
    public function index()
    {
        $dashboardData = Cache::store('file')->remember('admin_dashboard_data', now()->addSeconds(60), function () {
            $today = now()->toDateString();

            $stats = [
                'total_students' => Student::count(),
                'active_students' => Student::where('status', 'active')->count(),
                'coaching_students' => Student::where('program_type', 'coaching')->count(),
                'computer_students' => Student::where('program_type', 'computer')->count(),
                'teachers' => Teacher::count(),
                'active_teachers' => Teacher::where('is_active', true)->count(),
                'fees_collected' => StudentFee::where('status', 'paid')->sum(DB::raw('amount - COALESCE(discount, 0)')),
                'fees_pending' => StudentFee::whereIn('status', ['unpaid', 'partial'])->sum(DB::raw('amount - COALESCE(discount, 0)')),
                'attendance_today' => Attendance::whereDate('date', $today)->count(),
            ];

            $programPie = [
                'labels' => ['Coaching', 'Computer'],
                'values' => [$stats['coaching_students'], $stats['computer_students']],
            ];

            $feeBars = collect(range(5, 0))->map(function ($monthsAgo) {
                $month = now()->subMonths($monthsAgo);

                return [
                    'label' => $month->format('M'),
                    'paid' => (float) StudentFee::where('status', 'paid')
                        ->whereYear('paid_date', $month->year)
                        ->whereMonth('paid_date', $month->month)
                        ->sum(DB::raw('amount - COALESCE(discount, 0)')),
                    'pending' => (float) StudentFee::whereIn('status', ['unpaid', 'partial'])
                        ->whereYear('created_at', $month->year)
                        ->whereMonth('created_at', $month->month)
                        ->sum(DB::raw('amount - COALESCE(discount, 0)')),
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

            $recentFees = StudentFee::with('student:id,first_name,last_name,admission_number')
                ->latest()
                ->limit(6)
                ->get(['id', 'student_id', 'fees_of_month', 'amount', 'discount', 'status', 'created_at']);

            $recentStudents = Student::with('class:id,name')
                ->latest()
                ->limit(6)
                ->get(['id', 'first_name', 'last_name', 'program_type', 'class_id', 'course_name', 'course_duration', 'created_at']);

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
                    'action_url' => $notification->action_url,
                    'created_at' => $notification->created_at,
                ]);

            $notifications = $systemNotifications->merge($notifications)->take(10);

            return compact(
                'stats',
                'programPie',
                'feeBars',
                'attendanceBars',
                'recentFees',
                'recentStudents',
                'notifications'
            );
        });

        return view('admin.dashboard', $dashboardData);
    }
}
