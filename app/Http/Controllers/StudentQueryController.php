<?php

namespace App\Http\Controllers;

use App\Models\ClassModel;
use App\Models\StudentQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class StudentQueryController
{
    public function coachingCreate()
    {
        $classes = ClassModel::orderBy('name')->get(['id', 'name']);

        return view('Frontend.queries.coaching', compact('classes'));
    }

    public function coachingStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'class_id' => 'required|exists:classes,id',
            'father_name' => 'required|string|max:255',
            'school_name' => 'nullable|string|max:255',
            'contact_number' => 'required|string|max:30',
            'email' => 'nullable|email|max:255',
            'past_tuition_notes' => 'nullable|string',
        ]);

        StudentQuery::create($validated + [
            'program_type' => 'coaching',
            'query_status' => 'pending',
        ]);

        Cache::store('file')->forget('admin_dashboard_data');

        return redirect()->route('queries.coaching.create')->with('success', 'Your coaching query has been submitted successfully.');
    }

    public function computerCreate()
    {
        return view('Frontend.queries.computer');
    }

    public function computerStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date_of_birth' => 'nullable|date',
            'gender' => 'required|in:male,female,other',
            'father_name' => 'required|string|max:255',
            'contact_number' => 'required|string|max:30',
            'email' => 'nullable|email|max:255',
            'course_education' => 'required|string|max:255',
        ]);

        StudentQuery::create($validated + [
            'program_type' => 'computer',
            'query_status' => 'pending',
        ]);

        Cache::store('file')->forget('admin_dashboard_data');

        return redirect()->route('queries.computer.create')->with('success', 'Your computer course query has been submitted successfully.');
    }

    public function index(Request $request)
    {
        $request->validate([
            'program_type' => 'nullable|in:coaching,computer',
            'query_status' => 'nullable|in:pending,done,not_sure',
            'class_id' => 'nullable|exists:classes,id',
            'search' => 'nullable|string',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
        ]);

        $queries = StudentQuery::with('class:id,name')
            ->when($request->filled('program_type'), fn ($query) => $query->where('program_type', $request->program_type))
            ->when($request->filled('query_status'), fn ($query) => $query->where('query_status', $request->query_status))
            ->when($request->filled('class_id'), fn ($query) => $query->where('class_id', $request->class_id))
            ->when($request->filled('date_from'), fn ($query) => $query->whereDate('created_at', '>=', $request->date_from))
            ->when($request->filled('date_to'), fn ($query) => $query->whereDate('created_at', '<=', $request->date_to))
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = '%'.trim((string) $request->search).'%';

                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', $search)
                        ->orWhere('father_name', 'like', $search)
                        ->orWhere('school_name', 'like', $search)
                        ->orWhere('contact_number', 'like', $search)
                        ->orWhere('email', 'like', $search)
                        ->orWhere('course_education', 'like', $search);
                });
            })
            ->latest()
            ->get();

        $coachingQueries = $queries->where('program_type', 'coaching')->values();
        $computerQueries = $queries->where('program_type', 'computer')->values();
        $classes = ClassModel::orderBy('name')->get(['id', 'name']);

        return view('admin.student-queries.index', compact('coachingQueries', 'computerQueries', 'classes'));
    }

    public function updateStatus(Request $request, StudentQuery $studentQuery)
    {
        $validated = $request->validate([
            'query_status' => 'required|in:pending,done,not_sure',
        ]);

        $studentQuery->update($validated);
        Cache::store('file')->forget('admin_dashboard_data');

        return back()->with('success', 'Query tag updated successfully.');
    }
}
