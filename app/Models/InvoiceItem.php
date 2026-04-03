<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'student_fee_id',
        'item_name',
        'amount',
        'quantity',
        'total',
    ];

    /**
     * علاقة مع Invoice
     */
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    /**
     * علاقة مع StudentFee (optional)
     */
    public function studentFee()
    {
        return $this->belongsTo(StudentFee::class);
    }
}
