<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\TimeSlot;
use App\Models\Timetable;

class TimetableController 
{
    // Show Form
    public function create()
    {
        $students = Student::all();
        $timeSlots = TimeSlot::all();

        $days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];

        return view('admin.timetables.create', compact('students','timeSlots','days'));
    }

    // Store Timetable
    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required',
            'day' => 'required',
            'time_slot_id' => 'required',
            'students' => 'required|array'
        ]);

        // Create timetable
        $timetable = Timetable::create([
            'subject' => $request->subject,
            'day' => $request->day,
            'time_slot_id' => $request->time_slot_id
        ]);

        // Attach multiple students
        $timetable->students()->syncWithoutDetaching($request->students);

        return redirect()->back()->with('success', 'Timetable Assigned Successfully');
    }
}
