<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
   protected $fillable = [
        'invoice_no',
        'student_id',
        'subtotal',
        'discount',
        'tax',
        'total_amount',
        'invoice_date',
        'status'
    ];

   public function items()
{
    return $this->hasMany(InvoiceItem::class);
}

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
