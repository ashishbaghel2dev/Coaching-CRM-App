<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimeSlot extends Model
{
    protected $fillable = [
        'slot_name',
        'start_time',
        'end_time'
    ];

    // One TimeSlot has many Timetables
    public function timetables()
    {
        return $this->hasMany(Timetable::class);
    }
}
