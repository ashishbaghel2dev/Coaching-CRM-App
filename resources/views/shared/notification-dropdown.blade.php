@php
    use App\Models\AppNotification;
    use App\Models\Attendance;
    use App\Models\Student;
    use App\Models\StudentFee;
    use Illuminate\Support\Facades\Cache;

    $notificationUser = auth()->user();
    $navbarNotifications = collect();
    $navbarUnreadCount = 0;

    if ($notificationUser) {
        $navbarCacheKey = 'navbar_notifications_'.$notificationUser->id.'_'.($notificationUser->role ?? 'user');
        $navbarData = Cache::store('file')->remember($navbarCacheKey, now()->addSeconds(45), function () use ($notificationUser) {
        $systemNavbarNotifications = collect();

        if ($notificationUser->role === 'admin') {
            $totalStudentsToday = Student::where('status', 'active')->count();
            $markedToday = Attendance::whereDate('date', now()->toDateString())->distinct('student_id')->count('student_id');
            $pendingToday = max(0, $totalStudentsToday - $markedToday);

            if ($pendingToday > 0) {
                $systemNavbarNotifications->push((object) [
                    'type' => 'attendance',
                    'title' => 'Today attendance pending',
                    'message' => $pendingToday.' students have pending attendance. Please complete it.',
                    'action_url' => route('attendance.create'),
                    'read_at' => null,
                    'created_at' => now(),
                ]);
            }
        }

        if ($notificationUser->role === 'teacher' && $notificationUser->teacher) {
            $teacher = $notificationUser->teacher()->with(['classes', 'assignedStudents'])->first();

            if ($teacher?->can_mark_attendance) {
                $studentQuery = Student::query();

                if ($teacher->teacher_type === 'computer') {
                    $studentQuery->where('program_type', 'computer')
                        ->whereHas('assignedTeachers', fn ($teacherQuery) => $teacherQuery->where('teachers.id', $teacher->id));
                } else {
                    $studentQuery->where('program_type', 'coaching')
                        ->whereIn('class_id', $teacher->classes->pluck('id')->all() ?: [0]);
                }

                $assignedCount = (clone $studentQuery)->count();
                $markedCount = Attendance::whereDate('date', now()->toDateString())
                    ->whereIn('student_id', (clone $studentQuery)->select('id'))
                    ->count();
                $teacherPending = max(0, $assignedCount - $markedCount);

                if ($teacherPending > 0) {
                    $systemNavbarNotifications->push((object) [
                        'type' => 'attendance',
                        'title' => 'Today attendance pending',
                        'message' => $teacherPending.' assigned students have pending attendance.',
                        'action_url' => route('teacher.attendance.mark'),
                        'read_at' => null,
                        'created_at' => now(),
                    ]);
                }
            }
        }

        if ($notificationUser->role === 'student') {
            $student = Student::where('user_id', $notificationUser->id)
                ->orWhere('username', $notificationUser->username)
                ->first();
            $pendingFeeAmount = $student
                ? StudentFee::where('student_id', $student->id)->where('status', 'unpaid')->sum('amount')
                : 0;

            if ($pendingFeeAmount > 0) {
                $systemNavbarNotifications->push((object) [
                    'type' => 'fee',
                    'title' => 'Fees pending',
                    'message' => 'Your pending fee amount is ₹'.number_format((float) $pendingFeeAmount, 0).'.',
                    'action_url' => route('student.fees', ['status' => 'unpaid']),
                    'read_at' => null,
                    'created_at' => now(),
                ]);
            }
        }

        $navbarQuery = AppNotification::query()
            ->where(function ($query) use ($notificationUser) {
                $query->where('user_id', $notificationUser->id);

                if (! empty($notificationUser->role)) {
                    $query->orWhere(function ($roleQuery) use ($notificationUser) {
                        $roleQuery->whereNull('user_id')->where('role', $notificationUser->role);
                    });
                }
            });

        return [
            'unread_count' => (clone $navbarQuery)->whereNull('read_at')->count(),
            'notifications' => $systemNavbarNotifications
                ->merge($navbarQuery
                    ->latest()
                    ->limit(12)
                    ->get(['id', 'type', 'title', 'message', 'action_url', 'read_at', 'created_at']))
                ->take(12),
        ];
        });

        $navbarUnreadCount = $navbarData['unread_count'];
        $navbarNotifications = $navbarData['notifications'];
    }
@endphp

<li class="nav-item dropdown notification-nav">
    <a class="nav-link notification-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" title="Notifications">
        <i class="fa-solid fa-bell"></i>
        @if($navbarUnreadCount > 0)
            <span class="notification-dot">{{ $navbarUnreadCount > 9 ? '9+' : $navbarUnreadCount }}</span>
        @endif
    </a>
    <div class="dropdown-menu dropdown-menu-end notification-menu">
        <div class="notification-head">
            <div>
                <strong>Notifications</strong>
                <small>{{ $navbarNotifications->count() }} recent</small>
            </div>
            @if(($notificationUser?->role ?? null) === 'admin')
                <a href="{{ route('notifications.index') }}">View all</a>
            @endif
        </div>

        <div class="notification-list">
            @forelse($navbarNotifications as $item)
                @php($notificationActionUrl = ($notificationUser?->role ?? null) === 'admin' ? (data_get($item, 'admin_action_url') ?: data_get($item, 'action_url')) : data_get($item, 'action_url'))
                <a class="notification-item {{ $item->read_at ? '' : 'is-unread' }}" href="{{ $notificationActionUrl ?: route('notifications.index') }}">
                    <span class="notification-icon notification-{{ $item->type }}">
                        @if($item->type === 'attendance')
                            <i class="fa-solid fa-calendar-check"></i>
                        @elseif($item->type === 'fee')
                            <i class="fa-solid fa-indian-rupee-sign"></i>
                        @else
                            <i class="fa-solid fa-circle-info"></i>
                        @endif
                    </span>
                    <span class="notification-copy">
                        <strong>{{ $item->title }}</strong>
                        <small>{{ $item->message }}</small>
                        <em>{{ $item->created_at?->diffForHumans() }}</em>
                    </span>
                </a>
            @empty
                <div class="notification-empty">No notifications yet.</div>
            @endforelse
        </div>
    </div>
</li>
