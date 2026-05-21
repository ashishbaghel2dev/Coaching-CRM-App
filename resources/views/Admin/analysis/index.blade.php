@extends('admin.layouts.app')

@section('title', 'Detailed Analysis')

@section('content')
<style>
.analysis-header {
    display: flex;
    justify-content: space-between;
    gap: 16px;
    align-items: flex-start;
    margin-bottom: 18px;
}
.analysis-header h4 {
    margin: 0;
    color: #111827;
}
.analysis-header p {
    margin: 4px 0 0;
    color: #64748b;
}
.analysis-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(185px, 1fr));
    gap: 14px;
    margin-bottom: 18px;
}
.analysis-card,
.analysis-panel {
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    background: #fff;
    box-shadow: 0 8px 22px rgba(15, 23, 42, 0.05);
}
.analysis-card {
    padding: 16px;
}
.analysis-card h6 {
    margin: 0 0 8px;
    color: #64748b;
    font-size: 13px;
}
.analysis-card h3 {
    margin: 0;
    color: #111827;
    font-size: 24px;
}
.analysis-card small {
    color: #64748b;
}
.analysis-panels {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin-bottom: 18px;
}
.analysis-panel {
    padding: 16px;
    overflow: hidden;
}
.analysis-panel h5 {
    margin: 0 0 14px;
    color: #111827;
}
.progress-track {
    height: 10px;
    background: #f1f5f9;
    border-radius: 999px;
    overflow: hidden;
}
.progress-fill {
    height: 100%;
    background: #16a34a;
}
.analysis-table {
    width: 100%;
    border-collapse: collapse;
}
.analysis-table th,
.analysis-table td {
    padding: 10px 12px;
    border-bottom: 1px solid #e5e7eb;
    vertical-align: top;
}
.analysis-table th {
    color: #475569;
    font-size: 12px;
    text-transform: uppercase;
    background: #f8fafc;
}
.student-list {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}
.student-chip {
    border: 1px solid #e5e7eb;
    border-radius: 999px;
    padding: 5px 9px;
    background: #f8fafc;
    color: #334155;
    font-size: 12px;
}
.status-pill {
    display: inline-flex;
    align-items: center;
    border-radius: 999px;
    padding: 4px 9px;
    font-size: 12px;
    font-weight: 600;
}
.status-active,
.status-paid {
    background: #dcfce7;
    color: #166534;
}
.status-inactive,
.status-unpaid {
    background: #fee2e2;
    color: #991b1b;
}
.status-partial {
    background: #fef3c7;
    color: #92400e;
}
.muted-empty {
    color: #94a3b8;
    font-size: 13px;
}
.table-wrap {
    overflow-x: auto;
}
.family-card {
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 14px;
    background: #fff;
    margin-bottom: 12px;
}
.family-head {
    display: flex;
    justify-content: space-between;
    gap: 14px;
    align-items: flex-start;
    margin-bottom: 12px;
}
.family-head strong {
    color: #111827;
}
.family-meta {
    color: #64748b;
    font-size: 13px;
}
.family-fees {
    display: grid;
    grid-template-columns: repeat(3, minmax(120px, 1fr));
    gap: 10px;
    margin-top: 12px;
}
.family-fee-box {
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 10px;
    background: #f8fafc;
}
.family-fee-box span {
    display: block;
    color: #64748b;
    font-size: 12px;
}
.family-fee-box strong {
    color: #111827;
}
@media (max-width: 900px) {
    .analysis-header,
    .analysis-panels {
        grid-template-columns: 1fr;
        display: grid;
    }
    .family-head,
    .family-fees {
        grid-template-columns: 1fr;
        display: grid;
    }
}
</style>

<section class="dashboard-main">
    <div class="analysis-header">
        <div>
            <h4>Detailed Analysis</h4>
            <p>Students, classes, computer courses, teachers, and fees overview.</p>
        </div>
        <div class="filter-btn">
            <a href="{{ route('students.index') }}" class="login-detail-btn">Students</a>
            <a href="{{ route('fees.index') }}" class="fee-btn text-decoration-none">Fees</a>
        </div>
    </div>

    <div class="analysis-grid">
        <div class="analysis-card">
            <h6>Total Students</h6>
            <h3>{{ number_format($summary['total_students']) }}</h3>
            <small>Active {{ number_format($summary['active_students']) }} | Inactive {{ number_format($summary['inactive_students']) }}</small>
        </div>
        <div class="analysis-card">
            <h6>Coaching Students</h6>
            <h3>{{ number_format($summary['coaching_students']) }}</h3>
            <small>Class-wise details below</small>
        </div>
        <div class="analysis-card">
            <h6>Computer Students</h6>
            <h3>{{ number_format($summary['computer_students']) }}</h3>
            <small>Course-wise details below</small>
        </div>
        <div class="analysis-card">
            <h6>Total Teachers</h6>
            <h3>{{ number_format($summary['total_teachers']) }}</h3>
            <small>Active {{ number_format($summary['active_teachers']) }} | Inactive {{ number_format($summary['inactive_teachers']) }}</small>
        </div>
        <div class="analysis-card">
            <h6>Total Fees</h6>
            <h3>₹{{ number_format($summary['total_fees'], 0) }}</h3>
            <small>After discount</small>
        </div>
        <div class="analysis-card">
            <h6>Paid Fees</h6>
            <h3>₹{{ number_format($summary['paid_fees'], 0) }}</h3>
            <small>{{ number_format($summary['paid_fee_records']) }} paid records</small>
        </div>
        <div class="analysis-card">
            <h6>Pending Fees</h6>
            <h3>₹{{ number_format($summary['pending_fees'], 0) }}</h3>
            <small>{{ number_format($summary['pending_fee_records']) }} pending/partial records</small>
        </div>
        <div class="analysis-card">
            <h6>Collection Rate</h6>
            <h3>{{ $summary['collection_percent'] }}%</h3>
            <div class="progress-track mt-2">
                <div class="progress-fill" style="width: {{ min(100, $summary['collection_percent']) }}%"></div>
            </div>
        </div>
        <div class="analysis-card">
            <h6>Sibling Families</h6>
            <h3>{{ number_format($siblingSummary['families']) }}</h3>
            <small>{{ number_format($siblingSummary['students']) }} linked students</small>
        </div>
    </div>

    <div class="analysis-panels">
        <div class="analysis-panel">
            <h5>Program Fee Analysis</h5>
            <div class="table-wrap">
                <table class="analysis-table">
                    <thead>
                        <tr>
                            <th>Program</th>
                            <th>Total</th>
                            <th>Paid</th>
                            <th>Pending</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(['coaching' => 'Coaching', 'computer' => 'Computer'] as $key => $label)
                            @php($row = $feeByProgram->get($key))
                            <tr>
                                <td>{{ $label }}</td>
                                <td>₹{{ number_format((float) ($row->total ?? 0), 0) }}</td>
                                <td>₹{{ number_format((float) ($row->paid ?? 0), 0) }}</td>
                                <td>₹{{ number_format((float) ($row->pending ?? 0), 0) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="analysis-panel">
            <h5>Teacher Analysis</h5>
            <div class="table-wrap">
                <table class="analysis-table">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Total</th>
                            <th>Active</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($teacherBreakdown as $type)
                            <tr>
                                <td>{{ ucfirst($type->teacher_type) }}</td>
                                <td>{{ number_format($type->total) }}</td>
                                <td>{{ number_format($type->active) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="muted-empty">No teachers found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="analysis-panel mb-3">
        <h5>Sibling / Family Analysis</h5>
        <div class="analysis-grid">
            <div class="analysis-card">
                <h6>Linked Families</h6>
                <h3>{{ number_format($siblingSummary['families']) }}</h3>
                <small>Only groups with 2 or more students</small>
            </div>
            <div class="analysis-card">
                <h6>Sibling Students</h6>
                <h3>{{ number_format($siblingSummary['students']) }}</h3>
                <small>Active {{ number_format($siblingSummary['active_students']) }}</small>
            </div>
            <div class="analysis-card">
                <h6>Family Total Fees</h6>
                <h3>₹{{ number_format($siblingSummary['fee_total'], 0) }}</h3>
                <small>Combined sibling fee total</small>
            </div>
            <div class="analysis-card">
                <h6>Family Pending Fees</h6>
                <h3>₹{{ number_format($siblingSummary['fee_pending'], 0) }}</h3>
                <small>Paid ₹{{ number_format($siblingSummary['fee_paid'], 0) }}</small>
            </div>
        </div>

        @forelse($siblingGroups as $family)
            <div class="family-card">
                <div class="family-head">
                    <div>
                        <strong>{{ $family['father_name'] }}</strong>
                        <div class="family-meta">
                            {{ $family['students_count'] }} students | {{ $family['programs'] ?: 'Program not assigned' }} | Phone: {{ $family['father_number'] }}
                        </div>
                    </div>
                    <span class="status-pill status-active">{{ $family['active_students'] }} Active</span>
                </div>

                <div class="table-wrap">
                    <table class="analysis-table">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Program</th>
                                <th>Class / Course</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($family['students'] as $student)
                                <tr>
                                    <td>{{ $student->first_name }} {{ $student->last_name }}<br><small class="text-muted">{{ $student->admission_number }}</small></td>
                                    <td>{{ ucfirst($student->program_type ?? '-') }}</td>
                                    <td>
                                        @if($student->program_type === 'computer')
                                            {{ $student->course_name ?? '-' }}
                                        @else
                                            {{ $student->class->name ?? 'Not Assigned' }}
                                        @endif
                                    </td>
                                    <td><span class="status-pill status-{{ $student->status }}">{{ ucfirst($student->status) }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="family-fees">
                    <div class="family-fee-box">
                        <span>Total Fees</span>
                        <strong>₹{{ number_format($family['fee_total'], 0) }}</strong>
                    </div>
                    <div class="family-fee-box">
                        <span>Paid Fees</span>
                        <strong>₹{{ number_format($family['fee_paid'], 0) }}</strong>
                    </div>
                    <div class="family-fee-box">
                        <span>Pending Fees</span>
                        <strong>₹{{ number_format($family['fee_pending'], 0) }}</strong>
                    </div>
                </div>
            </div>
        @empty
            <p class="muted-empty mb-0">No sibling groups found.</p>
        @endforelse
    </div>

    <div class="analysis-panel mb-3">
        <h5>Class-wise Coaching Students</h5>
        <div class="table-wrap">
            <table class="analysis-table">
                <thead>
                    <tr>
                        <th>Class</th>
                        <th>Total Students</th>
                        <th>Students</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($classBreakdown as $class)
                        <tr>
                            <td><strong>{{ $class->name }}</strong></td>
                            <td>{{ number_format($class->students_count) }}</td>
                            <td>
                                @if($class->students->isNotEmpty())
                                    <div class="student-list">
                                        @foreach($class->students as $student)
                                            <span class="student-chip">{{ $student->first_name }} {{ $student->last_name }} ({{ $student->admission_number }})</span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="muted-empty">No students in this class.</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="muted-empty">No classes found.</td></tr>
                    @endforelse

                    @if($unassignedCoachingStudents->isNotEmpty())
                        <tr>
                            <td><strong>Not Assigned</strong></td>
                            <td>{{ number_format($unassignedCoachingStudents->count()) }}</td>
                            <td>
                                <div class="student-list">
                                    @foreach($unassignedCoachingStudents as $student)
                                        <span class="student-chip">{{ $student->first_name }} {{ $student->last_name }} ({{ $student->admission_number }})</span>
                                    @endforeach
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <div class="analysis-panels">
        <div class="analysis-panel">
            <h5>Computer Course Analysis</h5>
            <div class="table-wrap">
                <table class="analysis-table">
                    <thead>
                        <tr>
                            <th>Course</th>
                            <th>Duration</th>
                            <th>Students</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($computerCourseBreakdown as $course)
                            <tr>
                                <td>{{ $course->course_name }}</td>
                                <td>{{ $course->course_duration }}</td>
                                <td>{{ number_format($course->students_count) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="muted-empty">No computer students found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="analysis-panel">
            <h5>Computer Students</h5>
            <div class="table-wrap">
                <table class="analysis-table">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Course</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($computerStudents as $student)
                            <tr>
                                <td>{{ $student->first_name }} {{ $student->last_name }}<br><small class="text-muted">{{ $student->admission_number }}</small></td>
                                <td>{{ $student->course_name ?? '-' }}<br><small class="text-muted">{{ $student->course_duration ?? '-' }}</small></td>
                                <td><span class="status-pill status-{{ $student->status }}">{{ ucfirst($student->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="muted-empty">No computer students found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="analysis-panels">
        <div class="analysis-panel">
            <h5>Teachers List</h5>
            <div class="table-wrap">
                <table class="analysis-table">
                    <thead>
                        <tr>
                            <th>Teacher</th>
                            <th>Type</th>
                            <th>Specialization</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($teachers as $teacher)
                            <tr>
                                <td>{{ $teacher->name }}<br><small class="text-muted">{{ $teacher->employee_code ?? $teacher->phone ?? '-' }}</small></td>
                                <td>{{ ucfirst($teacher->teacher_type ?? 'General') }}</td>
                                <td>{{ $teacher->specialization ?? '-' }}</td>
                                <td><span class="status-pill {{ $teacher->is_active ? 'status-active' : 'status-inactive' }}">{{ $teacher->is_active ? 'Active' : 'Inactive' }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="muted-empty">No teachers found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="analysis-panel">
            <h5>Recent Pending Fees</h5>
            <div class="table-wrap">
                <table class="analysis-table">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Month</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingFees as $fee)
                            @php($netAmount = (float) $fee->amount - (float) ($fee->discount ?? 0))
                            <tr>
                                <td>{{ $fee->student->first_name ?? 'Student' }} {{ $fee->student->last_name ?? '' }}<br><small class="text-muted">{{ ucfirst($fee->student->program_type ?? '-') }}</small></td>
                                <td>{{ $fee->fees_of_month ?? '-' }}</td>
                                <td>₹{{ number_format($netAmount, 0) }}</td>
                                <td><span class="status-pill status-{{ $fee->status }}">{{ ucfirst($fee->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="muted-empty">No pending fees found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection
