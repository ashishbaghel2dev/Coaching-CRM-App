<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StatusController extends Controller
{
    public function index(Request $request)
    {
        $studentStatus = $request->get('student_status');
        $userRole = $request->get('user_role');

        $students = Student::with(['class', 'section', 'user'])
            ->when($request->filled('student_search'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('first_name', 'like', '%'.$request->student_search.'%')
                        ->orWhere('last_name', 'like', '%'.$request->student_search.'%')
                        ->orWhere('admission_number', 'like', '%'.$request->student_search.'%')
                        ->orWhere('username', 'like', '%'.$request->student_search.'%');
                });
            })
            ->when(in_array($studentStatus, ['active', 'inactive']), fn ($query) => $query->where('status', $studentStatus))
            ->latest()
            ->paginate(8, ['*'], 'students_page')
            ->withQueryString();

        $users = User::whereIn('role', ['admin', 'teacher'])
            ->when($request->filled('user_search'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('name', 'like', '%'.$request->user_search.'%')
                        ->orWhere('username', 'like', '%'.$request->user_search.'%');
                });
            })
            ->when(in_array($userRole, ['admin', 'teacher']), fn ($query) => $query->where('role', $userRole))
            ->orderBy('role')
            ->orderBy('name')
            ->paginate(8, ['*'], 'users_page')
            ->withQueryString();

        return view('admin.status.index', compact('students', 'users'));
    }

    public function updateStudent(Request $request, Student $student)
    {
        $validated = $request->validate([
            'status' => 'required|in:active,inactive',
        ]);

        $student->update(['status' => $validated['status']]);

        $user = $student->user ?: User::where('username', $student->username)->first();
        if ($user) {
            $user->update(['status' => $validated['status'] === 'active' ? 1 : 0]);
        }

        return back()->with('success', 'Student status updated successfully');
    }

    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'status' => 'required|in:0,1',
        ]);

        if ($user->id === Auth::user()->id && (int) $validated['status'] === 0) {
            return back()->with('error', 'You cannot block your own admin account');
        }

        $user->update(['status' => (int) $validated['status']]);

        return back()->with('success', 'User status updated successfully');
    }
}
