<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherSalaryPayment extends Model
{
    protected $fillable = [
        'teacher_id',
        'salary_month',
        'amount',
        'paid_date',
        'payment_mode',
        'payment_reference',
        'status',
        'notes',
    ];

    protected $casts = [
        'paid_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
}
