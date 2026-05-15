<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = [
        'user_id',
        'employee_code',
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
}
