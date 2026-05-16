<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\TimeSlot;
use App\Models\Timetable;

class TimetableController 
{
    // Show Form
    public function create()
    {
        $students = Student::all();
        $timeSlots = TimeSlot::all();
        $teachers = Teacher::where('is_active', true)->orderBy('name')->get();

        $days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];

        return view('admin.timetables.create', compact('students','timeSlots','teachers','days'));
    }

    // Store Timetable
    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required',
            'teacher_id' => 'nullable|exists:teachers,id',
            'day' => 'required',
            'time_slot_id' => 'required',
            'students' => 'required|array'
        ]);

        // Create timetable
        $timetable = Timetable::create([
            'subject' => $request->subject,
            'teacher_id' => $request->teacher_id,
            'day' => $request->day,
            'time_slot_id' => $request->time_slot_id
        ]);

        // Attach multiple students
        $timetable->students()->syncWithoutDetaching($request->students);

        return redirect()->back()->with('success', 'Timetable Assigned Successfully');
    }
}
