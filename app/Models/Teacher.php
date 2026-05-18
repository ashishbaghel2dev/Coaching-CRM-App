<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Teacher extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'employee_code',
        'teacher_type',
        'name',
        'email',
        'phone',
        'gender',
        'date_of_birth',
        'address',
        'qualification',
        'specialization',
        'experience_years',
        'joining_date',
        'employment_type',
        'monthly_salary',
        'payment_mode',
        'can_view_attendance',
        'can_mark_attendance',
        'can_view_pending_fees',
        'is_active',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'joining_date' => 'date',
        'deleted_at' => 'datetime',
        'monthly_salary' => 'decimal:2',
        'can_view_attendance' => 'boolean',
        'can_mark_attendance' => 'boolean',
        'can_view_pending_fees' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function salaryPayments()
    {
        return $this->hasMany(TeacherSalaryPayment::class);
    }

    public function classes()
    {
        return $this->belongsToMany(ClassModel::class, 'teacher_class_access', 'teacher_id', 'class_id')
            ->withTimestamps();
    }

    public function assignedStudents()
    {
        return $this->belongsToMany(Student::class, 'teacher_student_access', 'teacher_id', 'student_id')
            ->withTimestamps();
    }

    public function timetables()
    {
        return $this->hasMany(Timetable::class);
    }
}
