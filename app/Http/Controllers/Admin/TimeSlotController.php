<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TimeSlot;

class TimeSlotController 
{
    // Show Form
    public function create()
    {
        return view('admin.time-slots.create');
    }

    // Store Time Slot
    public function store(Request $request)
    {
        $request->validate([
            'slot_name' => 'required',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time'
        ]);

        TimeSlot::create([
            'slot_name' => $request->slot_name,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time
        ]);

        return redirect()->back()->with('success', 'Time Slot Created Successfully');
    }
}
