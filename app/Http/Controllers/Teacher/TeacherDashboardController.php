<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\ClassModel;
use App\Models\Student;
use App\Models\StudentFee;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeacherDashboardController extends Controller
{
    private function currentTeacher(): Teacher
    {
        $teacher = Teacher::where('user_id', Auth::user()->id)->first();

        abort_if(! $teacher || ! $teacher->is_active, 403, 'Teacher profile is not active or not linked with this login account.');

        return $teacher;
    }

    public function dashboard()
    {
        $teacher = $this->currentTeacher();
        $totalStudents = Student::count();
        $activeStudents = Student::where('status', 'active')->count();
        $todayAttendance = Attendance::whereDate('date', now()->toDateString())->count();
        $pendingFees = $teacher->can_view_pending_fees ? StudentFee::where('status', 'unpaid')->sum('amount') : 0;
        $pendingFeeStudents = $teacher->can_view_pending_fees
            ? Student::whereHas('fees', fn ($query) => $query->where('status', 'unpaid'))->count()
            : 0;

        $recentStudentsQuery = Student::with(['class', 'section'])->latest()->limit(6);
        if ($teacher->can_view_pending_fees) {
            $recentStudentsQuery->withSum(['fees as pending_fees_sum' => fn ($query) => $query->where('status', 'unpaid')], 'amount');
        }
        $recentStudents = $recentStudentsQuery->get();

        return view('teacher.dashboard.index', compact(
            'teacher',
            'totalStudents',
            'activeStudents',
            'todayAttendance',
            'pendingFees',
            'pendingFeeStudents',
            'recentStudents'
        ));
    }

    public function students(Request $request)
    {
        $teacher = $this->currentTeacher();
        $studentsQuery = Student::with(['class', 'section'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('first_name', 'like', '%'.$request->search.'%')
                        ->orWhere('last_name', 'like', '%'.$request->search.'%')
                        ->orWhere('admission_number', 'like', '%'.$request->search.'%')
                        ->orWhere('student_id', 'like', '%'.$request->search.'%');
                });
            })
            ->when($request->filled('class_id'), fn ($query) => $query->where('class_id', $request->class_id))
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

        $classes = ClassModel::all();

        return view('teacher.students.index', compact('teacher', 'students', 'classes'));
    }

    public function attendance(Request $request)
    {
        $teacher = $this->currentTeacher();
        abort_if(! $teacher->can_view_attendance, 403, 'You do not have attendance access.');

        $students = Student::with(['class', 'section'])
            ->when($request->filled('class_id'), fn ($query) => $query->where('class_id', $request->class_id))
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('first_name', 'like', '%'.$request->search.'%')
                        ->orWhere('last_name', 'like', '%'.$request->search.'%')
                        ->orWhere('admission_number', 'like', '%'.$request->search.'%');
                });
            })
            ->orderBy('first_name')
            ->get();

        $classes = ClassModel::all();

        return view('teacher.attendance.index', compact('teacher', 'students', 'classes'));
    }

    public function storeAttendance(Request $request)
    {
        $teacher = $this->currentTeacher();
        abort_if(! $teacher->can_mark_attendance, 403, 'You do not have permission to mark attendance.');

        $request->validate([
            'date' => 'required|date',
            'attendance' => 'required|array',
            'attendance.*' => 'in:p,a,l',
        ]);

        foreach ($request->attendance as $studentId => $status) {
            Attendance::updateOrCreate(
                ['student_id' => $studentId, 'date' => $request->date],
                ['status' => $status]
            );
        }

        return back()->with('success', 'Attendance saved successfully');
    }
}
