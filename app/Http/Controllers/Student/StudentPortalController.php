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
        $fees = $student->fees()->latest()->get();
        $recentFees = $fees->take(5);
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
            'fees',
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
