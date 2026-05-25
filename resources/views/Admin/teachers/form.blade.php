@php
    $isEdit = filled($teacher);
@endphp

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <h5 class="mb-3">Teacher Information</h5>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Employee Code</label>
                <input type="text" name="employee_code" class="form-control" value="{{ old('employee_code', $teacher->employee_code ?? '') }}" required>
                @if(! $isEdit && ! empty($lastEmployeeCode))
                    <small class="text-muted">Last employee ID: {{ $lastEmployeeCode }}</small>
                @endif
            </div>
            <div class="col-md-4">
                <label class="form-label">Teacher Type</label>
                <select name="teacher_type" class="form-select" id="teacher_type" required>
                    <option value="coaching" {{ old('teacher_type', $teacher->teacher_type ?? 'coaching') == 'coaching' ? 'selected' : '' }}>Coaching Teacher</option>
                    <option value="computer" {{ old('teacher_type', $teacher->teacher_type ?? 'coaching') == 'computer' ? 'selected' : '' }}>Computer Teacher</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $teacher->name ?? '') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" value="{{ old('username', $teacher->user->username ?? '') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Password {{ $isEdit ? '(leave blank to keep same)' : '' }}</label>
                <input type="password" name="password" class="form-control" {{ $isEdit ? '' : 'required' }}>
            </div>
            <div class="col-md-4">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $teacher->email ?? '') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $teacher->phone ?? '') }}">
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <h5 class="mb-3">Student Access Scope</h5>
        <div class="row g-3">
            <div class="col-md-6 teacher-access-box" data-access-type="coaching">
                <label class="form-label">Coaching Class Access</label>
                @php($selectedClasses = old('class_ids', $teacher ? $teacher->classes->pluck('id')->all() : []))
                <select name="class_ids[]" class="form-select" multiple size="7">
                    @foreach($classes ?? [] as $class)
                        <option value="{{ $class->id }}" {{ in_array($class->id, $selectedClasses) ? 'selected' : '' }}>
                            {{ $class->name }}
                        </option>
                    @endforeach
                </select>
                <small class="text-muted">Coaching teacher will see only students from selected classes.</small>
            </div>
            <div class="col-md-6 teacher-access-box" data-access-type="computer">
                <label class="form-label">Computer Student Access</label>
                @php($selectedStudents = old('student_ids', $teacher ? $teacher->assignedStudents->pluck('id')->all() : []))
                <select name="student_ids[]" class="form-select" multiple size="7">
                    @foreach($computerStudents ?? [] as $student)
                        <option value="{{ $student->id }}" {{ in_array($student->id, $selectedStudents) ? 'selected' : '' }}>
                            {{ $student->first_name }} {{ $student->last_name }} - {{ $student->course_name ?? 'Computer Course' }}{{ $student->course_duration ? ' | '.$student->course_duration : '' }}
                        </option>
                    @endforeach
                </select>
                <small class="text-muted">Computer teacher will see only individually assigned students.</small>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <h5 class="mb-3">Personal Details & Qualification</h5>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-select">
                    <option value="">Select</option>
                    @foreach(['male', 'female', 'other'] as $gender)
                        <option value="{{ $gender }}" {{ old('gender', $teacher->gender ?? '') == $gender ? 'selected' : '' }}>{{ ucfirst($gender) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Date of Birth</label>
                <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth', optional($teacher?->date_of_birth)->format('Y-m-d')) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Experience Years</label>
                <input type="text" inputmode="numeric" pattern="[0-9]*" name="experience_years" class="form-control" value="{{ old('experience_years', $teacher->experience_years ?? 0) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Qualification</label>
                <input type="text" name="qualification" class="form-control" value="{{ old('qualification', $teacher->qualification ?? '') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Specialization</label>
                <input type="text" name="specialization" class="form-control" value="{{ old('specialization', $teacher->specialization ?? '') }}">
            </div>
            <div class="col-12">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="2">{{ old('address', $teacher->address ?? '') }}</textarea>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <h5 class="mb-3">Join Details & Salary</h5>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Joining Date</label>
                <input type="date" name="joining_date" class="form-control" value="{{ old('joining_date', optional($teacher?->joining_date)->format('Y-m-d')) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Employment Type</label>
                <input type="text" name="employment_type" class="form-control" value="{{ old('employment_type', $teacher->employment_type ?? '') }}" placeholder="Full-time / Part-time">
            </div>
            <div class="col-md-4">
                <label class="form-label">Monthly Salary</label>
                <input type="number" step="0.01" min="0" name="monthly_salary" class="form-control" value="{{ old('monthly_salary', $teacher->monthly_salary ?? 0) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Payment Mode</label>
                <input type="text" name="payment_mode" class="form-control" value="{{ old('payment_mode', $teacher->payment_mode ?? '') }}" placeholder="Cash / UPI / Bank">
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <h5 class="mb-3">Access Permissions</h5>
        <div class="row g-3">
            <div class="col-md-3">
                <div class="form-check form-switch">
                    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" {{ old('is_active', $teacher->is_active ?? true) ? 'checked' : '' }}>
                    <label for="is_active" class="form-check-label">Active Teacher</label>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-check form-switch">
                    <input type="checkbox" name="can_view_attendance" value="1" class="form-check-input" id="can_view_attendance" {{ old('can_view_attendance', $teacher->can_view_attendance ?? true) ? 'checked' : '' }}>
                    <label for="can_view_attendance" class="form-check-label">View Attendance</label>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-check form-switch">
                    <input type="checkbox" name="can_mark_attendance" value="1" class="form-check-input" id="can_mark_attendance" {{ old('can_mark_attendance', $teacher->can_mark_attendance ?? false) ? 'checked' : '' }}>
                    <label for="can_mark_attendance" class="form-check-label">Mark Attendance</label>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-check form-switch">
                    <input type="checkbox" name="can_view_pending_fees" value="1" class="form-check-input" id="can_view_pending_fees" {{ old('can_view_pending_fees', $teacher->can_view_pending_fees ?? false) ? 'checked' : '' }}>
                    <label for="can_view_pending_fees" class="form-check-label">View Pending Fees</label>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="d-flex gap-2 justify-content-end">
    <a href="{{ route('teachers.index') }}" class="btn btn-outline-secondary">Cancel</a>
    <button class="fee-btn">{{ $isEdit ? 'Update Teacher' : 'Create Teacher' }}</button>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const typeSelect = document.getElementById('teacher_type');
    const boxes = document.querySelectorAll('.teacher-access-box');

    function syncAccessBoxes() {
        boxes.forEach(function (box) {
            const isActive = box.dataset.accessType === typeSelect.value;
            box.style.opacity = isActive ? '1' : '0.45';
        });
    }

    typeSelect.addEventListener('change', syncAccessBoxes);
    syncAccessBoxes();
});
</script>
