<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentFeePayment extends Model
{
    protected $fillable = [
        'student_fee_id',
        'amount',
        'paid_date',
        'payment_type',
        'payment_reference',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_date' => 'date',
    ];

    public function fee()
    {
        return $this->belongsTo(StudentFee::class, 'student_fee_id');
    }
}
