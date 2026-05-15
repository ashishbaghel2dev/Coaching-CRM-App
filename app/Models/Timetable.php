<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Timetable extends Model
{
    protected $fillable = [
        'subject',
        'day',
        'time_slot_id'
    ];

    // Many-to-Many with Students
    public function students()
    {
        return $this->belongsToMany(Student::class, 'student_timetable');
    }

    // Belongs to TimeSlot
    public function timeSlot()
    {
        return $this->belongsTo(TimeSlot::class);
    }
}
