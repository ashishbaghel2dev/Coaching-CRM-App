<?php

namespace App\Http\Controllers\Admin;

use App\Models\TimeSlot;
use Illuminate\Http\Request;

class TimeSlotController
{
    public function create()
    {
        $timeSlots = TimeSlot::withCount('timetables')
            ->orderBy('start_time')
            ->paginate(10);

        return view('admin.time-slots.create', compact('timeSlots'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateSlot($request);

        TimeSlot::create($validated);

        return redirect()->route('time-slots.create')->with('success', 'Time slot created successfully');
    }

    public function edit(TimeSlot $timeSlot)
    {
        $timeSlots = TimeSlot::withCount('timetables')
            ->orderBy('start_time')
            ->paginate(10);

        return view('admin.time-slots.create', compact('timeSlot', 'timeSlots'));
    }

    public function update(Request $request, TimeSlot $timeSlot)
    {
        $timeSlot->update($this->validateSlot($request));

        return redirect()->route('time-slots.create')->with('success', 'Time slot updated successfully');
    }

    public function destroy(TimeSlot $timeSlot)
    {
        if ($timeSlot->timetables()->exists()) {
            return back()->withErrors([
                'time_slot' => 'This time slot is used in timetables. Remove or update those timetables before deleting it.',
            ]);
        }

        $timeSlot->delete();

        return redirect()->route('time-slots.create')->with('success', 'Time slot deleted successfully');
    }

    private function validateSlot(Request $request): array
    {
        return $request->validate([
            'slot_name' => ['required', 'string', 'max:100'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ]);
    }
}
