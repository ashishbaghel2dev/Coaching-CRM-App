<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentFee extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'student_id',
        'fees_group',
        'fees_type',
        'amount',
        'discount',
        'paid_amount',
        'paid_date',
        'fees_of_month',
        'payment_type',
        'payment_reference',
        'notes',
        'status',
        'last_paid',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'discount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'paid_date' => 'date',
    ];

    protected $appends = [
        'net_amount',
        'balance_amount',
    ];

    // Relationships
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function payments()
    {
        return $this->hasMany(StudentFeePayment::class);
    }

    public function getNetAmountAttribute(): float
    {
        return max(0, (float) $this->amount - (float) ($this->discount ?? 0));
    }

    public function getBalanceAmountAttribute(): float
    {
        return max(0, $this->net_amount - (float) ($this->paid_amount ?? 0));
    }
}
