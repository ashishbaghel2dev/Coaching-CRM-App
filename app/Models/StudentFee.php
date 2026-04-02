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
    'paid_date',
    'fees_of_month',
    'payment_type',
    'payment_reference',
    'notes',
    'status',
    'last_paid',
];
    // Relationships
   public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

}
