<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentQuery extends Model
{
    protected $fillable = [
        'program_type',
        'query_status',
        'name',
        'date_of_birth',
        'gender',
        'class_id',
        'father_name',
        'school_name',
        'contact_number',
        'email',
        'course_education',
        'past_tuition_notes',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    public function class()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }
}
