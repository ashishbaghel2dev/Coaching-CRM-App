@extends('admin.layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<style>
.overview-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
    gap: 14px;
}
.metric-card {
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    background: #fff;
    padding: 16px;
    box-shadow: 0 8px 22px rgba(15, 23, 42, 0.05);
}
.metric-card h6 {
    margin: 0 0 8px;
    color: #64748b;
    font-size: 13px;
}
.metric-card h3 {
    margin: 0;
    color: #111827;
    font-size: 24px;
}
.metric-card small {
    color: #64748b;
}
.analytics-grid {
    display: grid;
    grid-template-columns: 1.2fr 0.8fr;
    gap: 16px;
}
.analytics-grid.three-col {
    grid-template-columns: repeat(3, 1fr);
}
.dash-panel {
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    background: #fff;
    padding: 16px;
    box-shadow: 0 8px 22px rgba(15, 23, 42, 0.05);
}
.notification-item {
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 12px;
    margin-bottom: 10px;
    background: #fff;
}
.notification-warning { border-left: 4px solid #f59e0b; }
.notification-attendance { border-left: 4px solid #2563eb; }
.notification-info { border-left: 4px solid #64748b; }
.bar-row {
    display: grid;
    grid-template-columns: 48px 1fr 1fr;
    gap: 8px;
    align-items: center;
    margin: 10px 0;
}
.bar-track {
    height: 12px;
    background: #f1f5f9;
    border-radius: 999px;
    overflow: hidden;
}
.bar-fill-paid { height: 100%; background: #16a34a; }
.bar-fill-pending { height: 100%; background: #f59e0b; }
.pie-wrap {
    display: flex;
    gap: 20px;
    align-items: center;
    flex-wrap: wrap;
}
.pie-chart {
    width: 170px;
    height: 170px;
    border-radius: 50%;
    background: conic-gradient(#2563eb 0 var(--coaching), #10b981 var(--coaching) 100%);
    border: 10px solid #f8fafc;
}
.donut-chart {
    width: 170px;
    height: 170px;
    border-radius: 50%;
    background: conic-gradient(#16a34a 0 var(--paid), #f59e0b var(--paid) var(--partial), #dc2626 var(--partial) 100%);
    display: grid;
    place-items: center;
}
.donut-chart::after {
    content: attr(data-label);
    width: 104px;
    height: 104px;
    border-radius: 50%;
    background: #fff;
    display: grid;
    place-items: center;
    color: #111827;
    font-weight: 700;
    text-align: center;
    font-size: 18px;
    box-shadow: inset 0 0 0 1px #e5e7eb;
}
.legend-dot {
    display: inline-block;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    margin-right: 6px;
}
.attendance-bars {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 10px;
    align-items: end;
    min-height: 210px;
}
.attendance-day {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
}
.stack {
    width: 28px;
    height: 150px;
    background: #f1f5f9;
    border-radius: 6px;
    overflow: hidden;
    display: flex;
    flex-direction: column-reverse;
}
.stack span { display: block; width: 100%; }
.stack-p { background: #16a34a; }
.stack-a { background: #dc2626; }
.stack-l { background: #f59e0b; }
.rank-list {
    display: grid;
    gap: 12px;
}
.rank-row {
    display: grid;
    grid-template-columns: minmax(86px, 150px) 1fr 42px;
    gap: 10px;
    align-items: center;
}
.rank-label {
    color: #334155;
    font-weight: 600;
    font-size: 13px;
    overflow-wrap: anywhere;
}
.rank-value {
    color: #475569;
    font-size: 13px;
    text-align: right;
}
.rank-track {
    height: 12px;
    border-radius: 999px;
    background: #f1f5f9;
    overflow: hidden;
}
.rank-fill {
    height: 100%;
    border-radius: 999px;
    background: #2563eb;
}
.rank-fill.green { background: #10b981; }
.rank-fill.orange { background: #f59e0b; }
.mini-table {
    width: 100%;
    border-collapse: collapse;
}
.mini-table th,
.mini-table td {
    padding: 9px 0;
    border-bottom: 1px solid #e5e7eb;
}
.mini-table th {
    color: #64748b;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
}
.mini-table td {
    color: #334155;
}
.graph-note {
    color: #64748b;
    font-size: 13px;
    margin-top: 8px;
}
@media (max-width: 900px) {
    .analytics-grid,
    .analytics-grid.three-col { grid-template-columns: 1fr; }
}
</style>

<section class="dashboard-main">
    <div class="section-heading">
        <h4>Dashboard Overview</h4>
        <div class="filter-btn">
            <a href="{{ route('attendance.index') }}" class="login-detail-btn">Attendance Report</a>
            <a href="{{ route('fees.index') }}" class="fee-btn text-decoration-none">Fees</a>
        </div>
    </div>

    <div class="overview-grid mb-4">
        <div class="metric-card"><h6>Total Students</h6><h3>{{ number_format($stats['total_students']) }}</h3></div>
        <div class="metric-card"><h6>Active Students</h6><h3>{{ number_format($stats['active_students']) }}</h3></div>
        <div class="metric-card"><h6>Computer Students</h6><h3>{{ number_format($stats['computer_students']) }}</h3></div>
        <div class="metric-card"><h6>Active Teachers</h6><h3>{{ number_format($stats['active_teachers']) }}/{{ number_format($stats['teachers']) }}</h3></div>
        <div class="metric-card"><h6>Fees Collected</h6><h3>₹{{ number_format($stats['fees_collected'], 0) }}</h3></div>
        <div class="metric-card"><h6>Pending Fees</h6><h3>₹{{ number_format($stats['fees_pending'], 0) }}</h3></div>
        <div class="metric-card"><h6>Marked Today</h6><h3>{{ number_format($stats['attendance_today']) }}</h3></div>
        <div class="metric-card"><h6>Pending Queries</h6><h3>{{ number_format($stats['pending_queries']) }}</h3><small><a href="{{ route('student-queries.index', ['query_status' => 'pending']) }}">View queries</a></small></div>
    </div>

    <div class="analytics-grid three-col mb-4">
        <div class="dash-panel">
            <h5 class="mb-3">Fee Status Graph</h5>
            @php($totalFeeAmount = max(1, $feeStatusGraph->sum('amount')))
            @php($paidPercent = ($feeStatusGraph->firstWhere('status', 'paid')['amount'] ?? 0) / $totalFeeAmount * 100)
            @php($partialPercent = $paidPercent + (($feeStatusGraph->firstWhere('status', 'partial')['amount'] ?? 0) / $totalFeeAmount * 100))
            <div class="pie-wrap">
                <div class="donut-chart" data-label="{{ round($paidPercent) }}% Paid" style="--paid: {{ $paidPercent }}%; --partial: {{ $partialPercent }}%"></div>
                <div class="w-100">
                    <table class="mini-table">
                        <thead>
                            <tr>
                                <th>Status</th>
                                <th class="text-end">Records</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($feeStatusGraph as $row)
                                <tr>
                                    <td><span class="legend-dot" style="background:{{ $row['color'] }}"></span>{{ $row['label'] }}</td>
                                    <td class="text-end">{{ number_format($row['count']) }}</td>
                                    <td class="text-end">₹{{ number_format($row['amount'], 0) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="dash-panel">
            <h5 class="mb-3">Class-wise Students</h5>
            @php($maxClassStudents = max(1, $classDistribution->max('count') ?? 0))
            <div class="rank-list">
                @forelse($classDistribution as $row)
                    <div class="rank-row">
                        <div class="rank-label">{{ $row['label'] }}</div>
                        <div class="rank-track"><div class="rank-fill" style="width: {{ ($row['count'] / $maxClassStudents) * 100 }}%"></div></div>
                        <div class="rank-value">{{ $row['count'] }}</div>
                    </div>
                @empty
                    <p class="text-muted mb-0">No class data yet.</p>
                @endforelse
            </div>
            <div class="graph-note">Top coaching classes by student count.</div>
        </div>

        <div class="dash-panel">
            <h5 class="mb-3">Computer Course Mix</h5>
            @php($maxCourseStudents = max(1, $computerCourseGraph->max('count') ?? 0))
            <div class="rank-list">
                @forelse($computerCourseGraph as $row)
                    <div class="rank-row">
                        <div class="rank-label">{{ $row->label }}</div>
                        <div class="rank-track"><div class="rank-fill green" style="width: {{ ($row->count / $maxCourseStudents) * 100 }}%"></div></div>
                        <div class="rank-value">{{ $row->count }}</div>
                    </div>
                @empty
                    <p class="text-muted mb-0">No computer course data yet.</p>
                @endforelse
            </div>
            <div class="graph-note">Course-wise computer students.</div>
        </div>
    </div>

    <div class="analytics-grid mb-4">
        <div class="dash-panel">
            <h5 class="mb-3">Fee Analytics</h5>
            @php($maxFee = max(1, $feeBars->max(fn($row) => max($row['paid'], $row['pending']))))
            @foreach($feeBars as $row)
                <div class="bar-row">
                    <strong>{{ $row['label'] }}</strong>
                    <div>
                        <div class="small text-muted">Paid ₹{{ number_format($row['paid'], 0) }}</div>
                        <div class="bar-track"><div class="bar-fill-paid" style="width: {{ ($row['paid'] / $maxFee) * 100 }}%"></div></div>
                    </div>
                    <div>
                        <div class="small text-muted">Pending ₹{{ number_format($row['pending'], 0) }}</div>
                        <div class="bar-track"><div class="bar-fill-pending" style="width: {{ ($row['pending'] / $maxFee) * 100 }}%"></div></div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="dash-panel">
            <h5 class="mb-3">Student Mix</h5>
            @php($totalPrograms = max(1, array_sum($programPie['values'])))
            @php($coachingPercent = ($programPie['values'][0] / $totalPrograms) * 100)
            <div class="pie-wrap">
                <div class="pie-chart" style="--coaching: {{ $coachingPercent }}%"></div>
                <div>
                    <p><span class="legend-dot" style="background:#2563eb"></span>Coaching: {{ $programPie['values'][0] }}</p>
                    <p><span class="legend-dot" style="background:#10b981"></span>Computer: {{ $programPie['values'][1] }}</p>
                </div>
            </div>
            <hr>
            <h6 class="mb-3">Teacher Type</h6>
            @php($maxTeacherType = max(1, $teacherTypeGraph->max('count') ?? 0))
            <div class="rank-list">
                @forelse($teacherTypeGraph as $row)
                    <div class="rank-row">
                        <div class="rank-label">{{ ucfirst($row->label) }}</div>
                        <div class="rank-track"><div class="rank-fill orange" style="width: {{ ($row->count / $maxTeacherType) * 100 }}%"></div></div>
                        <div class="rank-value">{{ $row->count }}</div>
                    </div>
                @empty
                    <p class="text-muted mb-0">No teacher data yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="analytics-grid">
        <div class="dash-panel">
            <h5 class="mb-3">Last 7 Days Attendance</h5>
            @php($maxAttendance = max(1, $attendanceBars->max(fn($row) => $row['present'] + $row['absent'] + $row['leave'])))
            <div class="attendance-bars">
                @foreach($attendanceBars as $row)
                    @php($total = max(1, $row['present'] + $row['absent'] + $row['leave']))
                    <div class="attendance-day">
                        <div class="stack">
                            <span class="stack-p" style="height: {{ ($row['present'] / $maxAttendance) * 150 }}px"></span>
                            <span class="stack-a" style="height: {{ ($row['absent'] / $maxAttendance) * 150 }}px"></span>
                            <span class="stack-l" style="height: {{ ($row['leave'] / $maxAttendance) * 150 }}px"></span>
                        </div>
                        <small>{{ $row['label'] }}</small>
                    </div>
                @endforeach
            </div>
            <div class="mt-2 small text-muted">
                <span class="legend-dot" style="background:#16a34a"></span>Present
                <span class="legend-dot ms-3" style="background:#dc2626"></span>Absent
                <span class="legend-dot ms-3" style="background:#f59e0b"></span>Leave
            </div>
        </div>

        <div class="dash-panel">
            <h5 class="mb-3">Notifications</h5>
            @forelse($notifications as $notification)
                <div class="notification-item notification-{{ $notification['type'] ?? 'info' }}">
                    <strong>{{ $notification['title'] }}</strong>
                    <div class="text-muted small">{{ $notification['message'] }}</div>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <small class="text-muted">{{ \Carbon\Carbon::parse($notification['created_at'])->diffForHumans() }}</small>
                        @if(!empty($notification['action_url']))
                            <a href="{{ $notification['action_url'] }}" class="btn btn-sm btn-outline-primary">{{ $notification['action_label'] ?? 'Open' }}</a>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-muted">No notifications right now.</p>
            @endforelse
        </div>
    </div>

    <div class="analytics-grid mt-4">
        <div class="dash-panel">
            <h5 class="mb-3">Recent Activity</h5>
            <div class="mb-3">
                <h6>Recent Students</h6>
                @forelse($recentStudents as $student)
                    <div class="border-bottom py-2">
                        <strong>{{ $student->first_name }} {{ $student->last_name }}</strong>
                        <div class="text-muted small">{{ ucfirst($student->program_type ?? 'coaching') }} | {{ $student->class->name ?? $student->course_name ?? '-' }}</div>
                    </div>
                @empty
                    <p class="text-muted">No students yet.</p>
                @endforelse
            </div>
            <div>
                <h6>Recent Fees</h6>
                @forelse($recentFees as $fee)
                    <div class="border-bottom py-2">
                        <strong>{{ $fee->student->first_name ?? 'Student' }} {{ $fee->student->last_name ?? '' }}</strong>
                        <div class="text-muted small">₹{{ number_format($fee->amount, 0) }} | {{ ucfirst($fee->status) }}</div>
                    </div>
                @empty
                    <p class="text-muted">No fee records yet.</p>
                @endforelse
            </div>
        </div>

        <div class="dash-panel">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Recent Student Queries</h5>
                <a href="{{ route('student-queries.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>

            <div class="mb-3">
                <h6>Coaching</h6>
                @forelse($recentCoachingQueries as $query)
                    <div class="notification-item notification-info">
                        <strong>{{ $query->name }}</strong>
                        <div class="text-muted small">{{ $query->class->name ?? '-' }} | {{ $query->contact_number }} | {{ ucfirst(str_replace('_', ' ', $query->query_status)) }}</div>
                        <small class="text-muted">{{ $query->created_at->format('d M Y, h:i A') }}</small>
                    </div>
                @empty
                    <p class="text-muted">No coaching queries yet.</p>
                @endforelse
            </div>

            <div>
                <h6>Computer</h6>
                @forelse($recentComputerQueries as $query)
                    <div class="notification-item notification-attendance">
                        <strong>{{ $query->name }}</strong>
                        <div class="text-muted small">{{ $query->course_education ?? '-' }} | {{ $query->contact_number }} | {{ ucfirst(str_replace('_', ' ', $query->query_status)) }}</div>
                        <small class="text-muted">{{ $query->created_at->format('d M Y, h:i A') }}</small>
                    </div>
                @empty
                    <p class="text-muted">No computer queries yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</section>
@endsection
