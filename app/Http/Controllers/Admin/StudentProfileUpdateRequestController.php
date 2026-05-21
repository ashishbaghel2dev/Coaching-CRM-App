<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\StudentProfileUpdateRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StudentProfileUpdateRequestController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'pending');

        $requests = StudentProfileUpdateRequest::with(['student.class', 'user', 'reviewer'])
            ->when(in_array($status, ['pending', 'approved', 'rejected'], true), fn ($query) => $query->where('status', $status))
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->whereHas('student', function ($studentQuery) use ($request) {
                    $studentQuery->where('first_name', 'like', '%'.$request->search.'%')
                        ->orWhere('last_name', 'like', '%'.$request->search.'%')
                        ->orWhere('admission_number', 'like', '%'.$request->search.'%')
                        ->orWhere('username', 'like', '%'.$request->search.'%');
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.profile-requests.index', compact('requests', 'status'));
    }

    public function approve(StudentProfileUpdateRequest $profileRequest)
    {
        if ($profileRequest->status !== 'pending') {
            return back()->with('error', 'This request is already reviewed.');
        }

        $student = $profileRequest->student;
        $changes = $profileRequest->changes ?? [];

        validator($changes, [
            'username' => [
                'required',
                'string',
                'max:100',
                Rule::unique('students', 'username')->ignore($student->id),
                Rule::unique('users', 'username')->ignore($student->user_id),
            ],
        ])->validate();

        DB::transaction(function () use ($profileRequest, $student, $changes) {
            $password = $changes['password'] ?? null;
            $oldUsername = $student->username;
            unset($changes['password_changed']);

            $studentChanges = collect($changes)
                ->only([
                    'first_name',
                    'last_name',
                    'father_name',
                    'email',
                    'gender',
                    'date_of_birth',
                    'religion',
                    'category',
                    'school_name',
                    'address',
                    'username',
                    'password',
                ])
                ->all();

            $student->update($studentChanges);

            $user = $student->user ?: User::where('username', $oldUsername)->first();
            if ($user) {
                $userChanges = [
                    'name' => trim(($changes['first_name'] ?? $student->first_name).' '.($changes['last_name'] ?? $student->last_name)),
                    'username' => $changes['username'] ?? $student->username,
                ];

                if ($password) {
                    $userChanges['password'] = $password;
                }

                $user->update($userChanges);
            }

            $profileRequest->update([
                'status' => 'approved',
                'reviewed_by' => Auth::user()?->id,
                'reviewed_at' => now(),
            ]);

            if ($student->user_id) {
                AppNotification::create([
                    'user_id' => $student->user_id,
                    'role' => 'student',
                    'type' => 'info',
                    'title' => 'Profile update approved',
                    'message' => 'Your profile changes were approved by admin.',
                    'action_url' => route('student.profile'),
                ]);
            }
        });

        return back()->with('success', 'Student profile update approved.');
    }

    public function reject(Request $request, StudentProfileUpdateRequest $profileRequest)
    {
        if ($profileRequest->status !== 'pending') {
            return back()->with('error', 'This request is already reviewed.');
        }

        $validated = $request->validate([
            'review_note' => 'nullable|string|max:1000',
        ]);

        $profileRequest->update([
            'status' => 'rejected',
            'reviewed_by' => Auth::user()?->id,
            'reviewed_at' => now(),
            'review_note' => $validated['review_note'] ?? null,
        ]);

        if ($profileRequest->student?->user_id) {
            AppNotification::create([
                'user_id' => $profileRequest->student->user_id,
                'role' => 'student',
                'type' => 'warning',
                'title' => 'Profile update rejected',
                'message' => $validated['review_note'] ?? 'Your profile update request was rejected by admin.',
                'action_url' => route('student.profile'),
            ]);
        }

        return back()->with('success', 'Student profile update rejected.');
    }
}
