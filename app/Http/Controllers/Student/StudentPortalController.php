<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Attendance;
use App\Models\Invoice;
use App\Models\Student;
use App\Models\StudentProfileUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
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
        $hasPaidAmount = Schema::hasColumn('student_fees', 'paid_amount');
        $paidAmountSql = $hasPaidAmount
            ? 'COALESCE(SUM(paid_amount), 0) as paid_fees'
            : "COALESCE(SUM(CASE WHEN status = 'paid' THEN amount - COALESCE(discount, 0) ELSE 0 END), 0) as paid_fees";
        $pendingAmountSql = $hasPaidAmount
            ? 'COALESCE(SUM(CASE WHEN amount - COALESCE(discount, 0) - COALESCE(paid_amount, 0) > 0 THEN amount - COALESCE(discount, 0) - COALESCE(paid_amount, 0) ELSE 0 END), 0) as pending_fees'
            : "COALESCE(SUM(CASE WHEN status IN ('unpaid', 'partial') THEN amount - COALESCE(discount, 0) ELSE 0 END), 0) as pending_fees";
        $feeSummary = $student->fees()
            ->selectRaw("
                COALESCE(SUM(amount), 0) as total_fees,
                {$paidAmountSql},
                {$pendingAmountSql}
            ")
            ->first();
        $recentFees = $student->fees()
            ->latest()
            ->limit(5)
            ->get($hasPaidAmount
                ? ['id', 'student_id', 'fees_of_month', 'amount', 'discount', 'paid_amount', 'status', 'created_at']
                : ['id', 'student_id', 'fees_of_month', 'amount', 'discount', 'status', 'created_at']);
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

    public function profile()
    {
        $student = $this->currentStudent();
        $pendingRequest = StudentProfileUpdateRequest::where('student_id', $student->id)
            ->where('status', 'pending')
            ->latest()
            ->first();

        return view('student.profile.edit', compact('student', 'pendingRequest'));
    }

    public function updateProfile(Request $request)
    {
        $student = $this->currentStudent();
        $user = Auth::user();

        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'nullable|string|max:100',
            'father_name' => 'required|string|max:150',
            'gender' => 'required|in:male,female,other',
            'date_of_birth' => 'nullable|date|before_or_equal:today',
            'religion' => 'nullable|string|max:100',
            'category' => 'nullable|string|max:100',
            'school_name' => 'nullable|string|max:180',
            'address' => 'nullable|string|max:1000',
            'username' => [
                'required',
                'string',
                'max:100',
                Rule::unique('students', 'username')->ignore($student->id),
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $studentData = collect($validated)
            ->only([
                'first_name',
                'last_name',
                'father_name',
                'gender',
                'date_of_birth',
                'religion',
                'category',
                'school_name',
                'address',
                'username',
            ])
            ->all();

        if (! empty($validated['password'])) {
            $studentData['password'] = Hash::make($validated['password']);
            $studentData['password_changed'] = true;
        }

        DB::transaction(function () use ($student, $user, $studentData) {
            StudentProfileUpdateRequest::where('student_id', $student->id)
                ->where('status', 'pending')
                ->update([
                    'status' => 'rejected',
                    'reviewed_at' => now(),
                    'review_note' => 'Replaced by a newer student request.',
                ]);

            StudentProfileUpdateRequest::create([
                'student_id' => $student->id,
                'user_id' => $user?->id,
                'changes' => $studentData,
                'status' => 'pending',
            ]);

            AppNotification::create([
                'role' => 'admin',
                'type' => 'info',
                'title' => 'Student profile update request',
                'message' => $student->full_name.' submitted profile changes for approval.',
                'action_url' => route('admin.profile-requests.index'),
            ]);
        });

        return back()->with('success', 'Profile update request sent to admin for approval.');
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
            ->with(['timeSlot', 'teacher:id,name', 'students:id,first_name,last_name'])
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
