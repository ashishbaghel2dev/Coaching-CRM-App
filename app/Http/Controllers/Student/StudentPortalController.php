<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Attendance;
use App\Models\Invoice;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpKernel\Exception\HttpException;

class StudentPortalController extends Controller
{
    private function currentStudent(): Student
    {
        $student = Student::with('class')
            ->where('user_id', Auth::user()->id)
            ->orWhere('username', Auth::user()->username)
            ->first();

        if (! $student) {
            throw new HttpException(403, 'Student profile is not linked with this login account. Please ask admin to link this user with the student profile.');
        }

        return $student;
    }

    public function dashboard()
    {
        $student = $this->currentStudent();
        $feeSummary = $student->fees()
            ->selectRaw("
                COALESCE(SUM(amount), 0) as total_fees,
                COALESCE(SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END), 0) as paid_fees,
                COALESCE(SUM(CASE WHEN status = 'unpaid' THEN amount ELSE 0 END), 0) as pending_fees
            ")
            ->first();
        $recentFees = $student->fees()
            ->latest()
            ->limit(5)
            ->get(['id', 'student_id', 'fees_of_month', 'amount', 'status', 'created_at']);
        $attendanceSummary = Attendance::where('student_id', $student->id)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $upcomingTimetables = $student->timetables()
            ->with('timeSlot')
            ->orderBy('day')
            ->limit(5)
            ->get();

        $recentAttendance = Attendance::where('student_id', $student->id)
            ->latest('date')
            ->limit(5)
            ->get();

        $notifications = AppNotification::where(function ($query) {
            $query->where('user_id', Auth::user()->id)
                ->orWhere(function ($roleQuery) {
                    $roleQuery->whereNull('user_id')->where('role', 'student');
                });
        })
            ->latest()
            ->limit(6)
            ->get();

        return view('student.dashboard.index', compact(
            'student',
            'feeSummary',
            'recentFees',
            'attendanceSummary',
            'upcomingTimetables',
            'recentAttendance',
            'notifications'
        ));
    }

    public function fees(Request $request)
    {
        $student = $this->currentStudent();
        $query = $student->fees()->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $fees = $query->paginate(10)->withQueryString();

        return view('student.fees.index', compact('student', 'fees'));
    }

    public function attendance(Request $request)
    {
        $student = $this->currentStudent();
        $attendances = Attendance::where('student_id', $student->id)
            ->when($request->filled('from'), fn ($query) => $query->whereDate('date', '>=', $request->from))
            ->when($request->filled('to'), fn ($query) => $query->whereDate('date', '<=', $request->to))
            ->orderByDesc('date')
            ->paginate(20)
            ->withQueryString();

        return view('student.attendance.index', compact('student', 'attendances'));
    }

    public function timetable()
    {
        $student = $this->currentStudent();
        $timetables = $student->timetables()
            ->with('timeSlot')
            ->orderBy('day')
            ->get()
            ->groupBy('day');

        return view('student.timetable.index', compact('student', 'timetables'));
    }

    public function invoices()
    {
        $student = $this->currentStudent();
        $invoices = Invoice::with('items')
            ->where('student_id', $student->id)
            ->latest()
            ->paginate(10);

        return view('student.invoices.index', compact('student', 'invoices'));
    }
}
