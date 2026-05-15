<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentTimetable extends Model
{
    protected $table = 'student_timetable';

    protected $fillable = [
        'student_id',
        'timetable_id'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function timetable()
    {
        return $this->belongsTo(Timetable::class);
    }
}
