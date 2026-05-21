<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentProfileUpdateRequest extends Model
{
    protected $fillable = [
        'student_id',
        'user_id',
        'changes',
        'status',
        'reviewed_by',
        'reviewed_at',
        'review_note',
    ];

    protected $casts = [
        'changes' => 'array',
        'reviewed_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
